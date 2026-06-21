<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Negotiation;
use App\Models\OrderItem;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    // ==========================================
    // HALAMAN PESANAN
    // ==========================================

    // Terjual (sebagai penjual)
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Order::whereHas('items.product', function ($q) {
            $q->where('user_id', auth()->id());
        });

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('v_orders.history', [
            'orders' => $query->with('items.product')->latest()->paginate(10),
            'type'   => 'sales',
        ]);
    }

    // Dibeli (sebagai pembeli)
    public function purchases(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = Order::where('user_id', auth()->id());

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('v_orders.history', [
            'orders' => $query->with('items.product')->latest()->paginate(10),
            'type'   => 'purchases',
        ]);
    }

    // ==========================================
    // CHECKOUT
    // ==========================================

    public function showCheckout(Request $request)
{
    $seller_id = $request->query('seller_id');

    $carts = Cart::with('product')
        ->where('user_id', auth()->id())
        ->whereHas('product', function ($q) use ($seller_id) {
            $q->where('user_id', $seller_id);
        })
        ->get();

    if ($carts->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
    }

    $subtotal     = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);
    $seller       = \App\Models\User::find($seller_id);

    // ✅ Kirim keduanya ke view
    $sellerCityId    = $seller?->rajaongkir_city_id    ?? null;
    $sellerCityLabel = $seller?->rajaongkir_city_label ?? null;

    return view('v_checkout.index', compact(
        'carts',
        'subtotal',
        'seller_id',
        'sellerCityId',
        'sellerCityLabel'  
    ));
}

        

    public function processCheckout(Request $request)
{
    $request->validate([
        'shipping_address' => 'required',
        'courier'          => 'required',
        'payment_method'   => 'required',
        'seller_id'        => 'required',
        'shipping_cost'    => 'required|numeric|min:0',
    ]);

    $seller_id     = $request->input('seller_id');
    $negotiationId = $request->input('negotiation_id');
    $shippingCost  = (int) $request->input('shipping_cost', 0);

    if ($negotiationId) {
        // ===== Checkout dari hasil NEGO =====
        $nego = Negotiation::with('product')->findOrFail($negotiationId);

        if ($nego->buyer_id != auth()->id()) {
            abort(403);
        }

        if ($nego->status != 'accepted' || $nego->is_checked_out) {
            return redirect()->back()->with('error', 'Nego ini tidak bisa di-checkout.');
        }

        $totalAmount = $nego->offer_price + $shippingCost;

        $order = Order::create([
            'user_id'          => auth()->id(),
            'order_number'     => 'ORD-' . time(),
            'total_amount'     => $totalAmount,
            'shipping_address' => $request->shipping_address,
            'courier'          => $request->courier,
            'shipping_cost'    => $shippingCost,
            'payment_method'   => $request->payment_method,
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
        ]);

        $order->items()->create([
            'product_id' => $nego->product_id,
            'quantity'   => 1,
            'price'      => $nego->offer_price,
        ]);

        $nego->update(['is_checked_out' => true]);
        $nego->product->update(['status' => 'sold']);

    } else {
        // ===== Checkout normal dari Cart (kode lama, tidak berubah) =====
        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->whereHas('product', function ($q) use ($seller_id) {
                $q->where('user_id', $seller_id);
            })
            ->get();

        if ($carts->isEmpty()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang kosong!',
                ], 422);
            }
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        $subtotal    = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);
        $totalAmount = $subtotal + $shippingCost;

        $order = Order::create([
            'user_id'          => auth()->id(),
            'order_number'     => 'ORD-' . time(),
            'total_amount'     => $totalAmount,
            'shipping_address' => $request->shipping_address,
            'courier'          => $request->courier,
            'shipping_cost'    => $shippingCost,
            'payment_method'   => $request->payment_method,
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
        ]);

        foreach ($carts as $cart) {
            $order->items()->create([
                'product_id' => $cart->product_id,
                'quantity'   => $cart->quantity,
                'price'      => $cart->product->price,
            ]);
            $cart->product->update(['status' => 'sold']);
        }

        Cart::where('user_id', auth()->id())
            ->whereHas('product', fn($q) => $q->where('user_id', $seller_id))
            ->delete();
    }

    \Log::info('Order dibuat, mulai request Snap token', ['order_id' => $order->id, 'order_number' => $order->order_number]);

    // ── Setup Midtrans (sama untuk cart & nego) ─────────────────────
    Config::$serverKey    = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');
    Config::$isSanitized  = config('midtrans.is_sanitized');
    Config::$is3ds        = config('midtrans.is_3ds');

    $user = auth()->user();

    $itemDetails = [];
    foreach ($order->items as $item) {
        $itemDetails[] = [
            'id'       => 'PROD-' . $item->product_id,
            'price'    => (int) $item->price,
            'quantity' => $item->quantity,
            'name'     => substr($item->product->name, 0, 50),
        ];
    }

    if ($shippingCost > 0) {
        $itemDetails[] = [
            'id'       => 'SHIPPING',
            'price'    => $shippingCost,
            'quantity' => 1,
            'name'     => 'Ongkos Kirim (' . $order->courier . ')',
        ];
    }

    $params = [
        'transaction_details' => [
            'order_id'     => $order->order_number,
            'gross_amount' => (int) $order->total_amount,
        ],
        'customer_details' => [
            'first_name' => $user->name,
            'email'      => $user->email,
            'phone'      => $user->phone ?? '-',
        ],
        'item_details' => $itemDetails,
    ];

    try {
        $snapToken = Snap::getSnapToken($params);
        $order->update(['snap_token' => $snapToken]);

        \Log::info('Snap token berhasil dibuat', ['order_id' => $order->id, 'snap_token' => $snapToken]);

    } catch (\Exception $e) {
        \Log::error('Midtrans error: ' . $e->getMessage(), ['order_id' => $order->id]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage(),
            ], 500);
        }

        session()->flash('midtrans_error', $e->getMessage());
        return redirect()->route('orders.payment', $order->id);
    }

    if ($request->wantsJson()) {
        return response()->json([
            'success'      => true,
            'snap_token'   => $snapToken,
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
        ]);
    }

    return redirect()->route('orders.payment', $order->id);
}

/**
 * Halaman pembayaran — menampilkan tombol Bayar dengan Snap Midtrans
 */
public function showPayment(Order $order)
{
    // Pastikan order milik user ini
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }

    return view('v_orders.payment', [
        'order'      => $order,
        'clientKey'  => config('midtrans.client_key'),
    ]);
}

/**
 * Webhook dari Midtrans — dipanggil server Midtrans setelah transaksi
 */
public function handleMidtransCallback(Request $request)
{
    Config::$serverKey    = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');

    $notification = new \Midtrans\Notification();

    $transactionStatus = $notification->transaction_status;
    $fraudStatus       = $notification->fraud_status;
    $orderId           = $notification->order_id; // ini adalah order_number kita

    $order = Order::where('order_number', $orderId)->firstOrFail();

    if ($transactionStatus === 'capture') {
        if ($fraudStatus === 'challenge') {
            $order->update(['payment_status' => 'challenge']);
        } elseif ($fraudStatus === 'accept') {
            $order->update(['payment_status' => 'paid', 'status' => 'processing']);
        }
    } elseif ($transactionStatus === 'settlement') {
        $order->update(['payment_status' => 'paid', 'status' => 'processing']);
    } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
        $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
        // Kembalikan status produk ke active
        foreach ($order->items as $item) {
            $item->product->update(['status' => 'active']);
        }
    } elseif ($transactionStatus === 'pending') {
        $order->update(['payment_status' => 'unpaid']);
    }

    return response()->json(['status' => 'ok']);
}

    // ==========================================
    // AKSI PENJUAL
    // ==========================================

    // Penjual konfirmasi pesanan: pending → processing
    public function confirm(Order $order)
    {
        $isSeller = $order->items->contains(
            fn($item) => $item->product->user_id === auth()->id()
        );

        if (!$isSeller) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dalam status pending.');
        }

        $order->update(['status' => 'processing']);

        return back()->with('success', 'Pesanan berhasil dikonfirmasi!');
    }

    // Penjual kirim barang: processing → shipped (tanpa input resi)
    public function ship(Order $order)
    {
        $isSeller = $order->items->contains(
            fn($item) => $item->product->user_id === auth()->id()
        );

        if (!$isSeller) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'processing') {
            return back()->with('error', 'Pesanan tidak dalam status diproses.');
        }

        $order->update([
            'status' => 'shipped',
        ]);

        return back()->with('success', 'Pesanan telah dikirim!');
    }

    // Batalkan pesanan (hanya saat pending)
    public function cancel(Order $order)
    {
        $isBuyer  = $order->user_id === auth()->id();
        $isSeller = $order->items->contains(
            fn($item) => $item->product->user_id === auth()->id()
        );

        if (!$isBuyer && !$isSeller) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan.');
        }

        $order->update(['status' => 'cancelled']);

        // Kembalikan status produk ke active
        foreach ($order->items as $item) {
            $item->product->update(['status' => 'available']);
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // ==========================================
    // AKSI PEMBELI
    // ==========================================

    // Pembeli konfirmasi terima: shipped → completed + uang ke wallet penjual
    public function complete(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Pesanan belum dikirim.');
        }

        $order->update(['status' => 'completed']);

        // Kirim uang ke wallet penjual
        foreach ($order->items as $item) {
            $seller = $item->product->user;
            $amount = $item->price * $item->quantity;

            $wallet = Wallet::firstOrCreate(
                ['user_id' => $seller->id],
                ['balance' => 0]
            );

            $wallet->increment('balance', $amount);

            WalletTransaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $order->id,
                'type'        => 'credit',
                'amount'      => $amount,
                'description' => 'Pembayaran order ' . $order->order_number,
            ]);
        }

        return back()->with('success', 'Pesanan selesai! Terima kasih sudah berbelanja.');
    }

    // ==========================================
    // LEGACY (tetap disimpan agar tidak break)
    // ==========================================

    public function history()
    {
        $orders = Order::with('items.product')
                       ->where('user_id', Auth::id())
                       ->latest()
                       ->paginate(10);

        return view('v_orders.history', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        $request->validate([
            'shipping_address' => 'required|string'
        ]);

        $totalAmount = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $order = Order::create([
            'user_id'          => Auth::id(),
            'order_number'     => 'ORD-' . Str::random(8),
            'total_amount'     => $totalAmount,
            'shipping_address' => $request->shipping_address,
            'status'           => 'pending'
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price
            ]);

            $item->product->update(['status' => 'sold']);
        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.history')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function sellerOrders()
    {
        $orders = Order::whereHas('items.product', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->with(['user', 'items.product'])
        ->latest()
        ->get();

        return view('v_orders.seller_orders', compact('orders'));
    }
}