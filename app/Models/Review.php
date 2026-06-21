<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_item_id',
        'product_id',
        'user_id',
        'seller_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Pembeli yang menulis ulasan
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Penjual yang menerima ulasan
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}