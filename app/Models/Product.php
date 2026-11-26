<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'kategori',
        'stok',
        'stok_minimum',
        'jumlah_terjual',
        'satuan',
        'harga_beli',
        'harga_jual',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'jumlah_terjual' => 'integer',
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
        ];
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest();
    }

    public function marginPerUnit(): float
    {
        return (float) $this->harga_jual - (float) $this->harga_beli;
    }

    public function marginPersen(): float
    {
        if ((float) $this->harga_beli <= 0) {
            return 0;
        }

        return round(($this->marginPerUnit() / (float) $this->harga_beli) * 100, 1);
    }

    public function statusStok(): string
    {
        if ($this->stok <= 0) {
            return 'habis';
        }

        if ($this->stok <= $this->stok_minimum) {
            return 'menipis';
        }

        return 'tersedia';
    }
}
