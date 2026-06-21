<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Pembeli mengirim ulasan untuk satu item pesanan yang sudah selesai
    public function store(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'rating'        => 'required|integer|min:1|max:5',
            'comment'       => 'nullable|string|max:1000',
        ]);

        $item = OrderItem::with(['order', 'product'])
            ->findOrFail($request->order_item_id);

        // Hanya pembeli order ini yang boleh memberi ulasan
        if ($item->order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Hanya pesanan yang sudah selesai yang bisa diulas
        if ($item->order->status !== 'completed') {
            return back()->with('error', 'Pesanan belum selesai, belum bisa diulas.');
        }

        // Cegah ulasan ganda untuk item yang sama
        if ($item->review()->exists()) {
            return back()->with('error', 'Kamu sudah memberi ulasan untuk produk ini.');
        }

        Review::create([
            'order_id'      => $item->order_id,
            'order_item_id' => $item->id,
            'product_id'    => $item->product_id,
            'user_id'       => auth()->id(),
            'seller_id'     => $item->product->user_id,
            'rating'        => $request->rating,
            'comment'       => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih atas ulasanmu!');
    }
}