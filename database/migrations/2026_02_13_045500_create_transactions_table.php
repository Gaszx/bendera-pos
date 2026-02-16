<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // Siapa kasirnya
            $table->string('transaction_code')->unique(); // No Resi / No Nota
            $table->string('platform'); // Shopee/Tokopedia/Offline
            $table->string('customer_name')->nullable(); // Nama pembeli (opsional)
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamps(); // Mencatat tanggal transaksi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};