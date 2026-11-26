<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('kode_transaksi', 40)->nullable()->index()->after('id');
            $table->foreignId('user_id')->nullable()->after('product_id')->constrained('users')->nullOnDelete();
            $table->decimal('harga_beli', 12, 2)->default(0)->after('jumlah');
            $table->decimal('laba', 14, 2)->default(0)->after('total');
            $table->string('metode_pembayaran', 30)->default('Tunai')->after('laba');
            $table->string('pelanggan', 100)->nullable()->after('metode_pembayaran');
            $table->string('catatan', 255)->nullable()->after('pelanggan');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'kode_transaksi',
                'harga_beli',
                'laba',
                'metode_pembayaran',
                'pelanggan',
                'catatan',
            ]);
        });
    }
};
