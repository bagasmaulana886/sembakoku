<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('kode_produk')->unique();
        $table->string('nama_produk');
        $table->string('kategori');
        $table->integer('stok')->default(0);
        $table->string('satuan')->default('pcs');
        $table->decimal('harga_beli', 12, 2)->default(0);
        $table->decimal('harga_jual', 12, 2)->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
