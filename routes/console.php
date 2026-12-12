<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('sembakoku:check-database', function () {
    $this->line('Driver: '.config('database.default'));

    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
    } catch (\Exception $exception) {
        $this->error('Database connection failed (code: '.$exception->getCode().'). Check production environment variables.');
        return 1;
    }

    $required = [
        'users' => ['id', 'email', 'password', 'remember_token'],
        'products' => ['id', 'stok', 'jumlah_terjual', 'stok_minimum', 'harga_beli', 'harga_jual'],
        'sales' => ['id', 'created_at', 'total', 'laba', 'jumlah', 'kode_transaksi', 'product_id'],
        'stock_movements' => ['id', 'product_id', 'user_id', 'created_at'],
    ];

    $ready = true;
    foreach ($required as $table => $columns) {
        if (! \Illuminate\Support\Facades\Schema::hasTable($table)) {
            $this->error('Missing table: '.$table);
            $ready = false;
            continue;
        }
        foreach ($columns as $column) {
            if (! \Illuminate\Support\Facades\Schema::hasColumn($table, $column)) {
                $this->error('Missing column: '.$table.'.'.$column);
                $ready = false;
            }
        }
    }

    if (! $ready) {
        $this->warn('Review php artisan migrate:status and back up the database before applying pending migrations.');
        return 1;
    }

    $this->info('Database connection and required login/dashboard schema are ready.');
    return 0;
})->purpose('Check database connectivity and login/dashboard schema without changing data');
