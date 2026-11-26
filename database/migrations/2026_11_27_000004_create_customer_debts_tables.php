<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_debts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan', 100);
            $table->string('nama_key', 100)->unique();
            $table->string('telepon', 30)->nullable();
            $table->decimal('total_utang', 14, 2)->default(0);
            $table->decimal('total_dibayar', 14, 2)->default(0);
            $table->decimal('sisa_utang', 14, 2)->default(0);
            $table->string('catatan', 255)->nullable();
            $table->timestamp('last_transaction_at')->nullable();
            $table->timestamps();
        });

        Schema::create('debt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_debt_id')->constrained('customer_debts')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('kode_transaksi', 40)->nullable();
            $table->string('nama_produk');
            $table->string('satuan', 30)->default('pcs');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });

        Schema::create('debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_debt_id')->constrained('customer_debts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('jumlah_bayar', 14, 2);
            $table->decimal('sisa_setelah_bayar', 14, 2);
            $table->string('metode_pembayaran', 30)->default('Tunai');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
        Schema::dropIfExists('debt_items');
        Schema::dropIfExists('customer_debts');
    }
};
