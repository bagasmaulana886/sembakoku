<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerDebt extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'nama_key',
        'telepon',
        'total_utang',
        'total_dibayar',
        'sisa_utang',
        'catatan',
        'last_transaction_at',
    ];

    protected function casts(): array
    {
        return [
            'total_utang' => 'decimal:2',
            'total_dibayar' => 'decimal:2',
            'sisa_utang' => 'decimal:2',
            'last_transaction_at' => 'datetime',
        ];
    }

    public static function normalizeNameKey(string $name): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $name) ?? $name));
    }

    public function items(): HasMany
    {
        return $this->hasMany(DebtItem::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class)->latest();
    }
}
