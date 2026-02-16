<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Jika kategori dihapus, produk ikut terhapus (cascade)
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); 
            $table->string('barcode')->unique(); // Wajib unik untuk scan
            $table->string('name');
            $table->decimal('buy_price', 12, 2); // Harga modal
            $table->decimal('sell_price', 12, 2); // Harga jual
            $table->integer('stock')->default(0);
            $table->string('image')->nullable(); // Foto opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};