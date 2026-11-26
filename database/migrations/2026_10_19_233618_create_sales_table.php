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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')
            ->nullable()
            ->constrained('products')
            ->nullOnDelete();

        $table->string('nama_produk');
        $table->unsignedInteger('jumlah');
        $table->decimal('harga_jual', 12, 2);
        $table->decimal('total', 14, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('sales');
}
};
