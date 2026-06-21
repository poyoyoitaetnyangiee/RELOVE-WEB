<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Pesanan & item produk yang diulas
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // Pembeli yang memberi ulasan
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Penjual yang menerima ulasan (pemilik produk)
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');

            $table->unsignedTinyInteger('rating'); // 1 - 5
            $table->text('comment')->nullable();

            $table->timestamps();

            // Satu item pesanan hanya boleh diulas sekali
            $table->unique('order_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};