<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('nama_produk')->get();
        $categories = $products->pluck('kategori')->unique()->sort()->values();

        return view('pos.index', compact('products', 'categories'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'QRIS', 'Transfer Bank'])],
            'pelanggan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'uang_bayar' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Aggregate duplicate product_id entries safely
        $groupedItems = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($rows, $productId) => [
                'product_id' => (int) $productId,
                'jumlah' => $rows->sum(fn ($r) => (int) $r['jumlah']),
            ])
            ->values();

        $kodeTransaksi = 'INV-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));

        $grandTotal = 0.0;

        DB::transaction(function () use ($groupedItems, $data, $kodeTransaksi, &$grandTotal) {
            foreach ($groupedItems as $item) {
                $lockedProduct = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $item['jumlah'];

                if ($jumlah > $lockedProduct->stok) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$lockedProduct->nama_produk} tidak mencukupi (tersisa {$lockedProduct->stok} {$lockedProduct->satuan}).",
                    ]);
                }

                $hargaJual = (float) $lockedProduct->harga_jual;
                $hargaBeli = (float) $lockedProduct->harga_beli;
                $subtotal = $jumlah * $hargaJual;
                $laba = $jumlah * ($hargaJual - $hargaBeli);
                $stokSebelum = (int) $lockedProduct->stok;
                $grandTotal += $subtotal;

                Sale::create([
                    'kode_transaksi' => $kodeTransaksi,
                    'product_id' => $lockedProduct->id,
                    'user_id' => Auth::id(),
                    'nama_produk' => $lockedProduct->nama_produk,
                    'jumlah' => $jumlah,
                    'harga_beli' => $hargaBeli,
                    'harga_jual' => $hargaJual,
                    'total' => $subtotal,
                    'laba' => $laba,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'pelanggan' => $data['pelanggan'] ?? null,
                    'catatan' => $data['catatan'] ?? null,
                ]);

                $lockedProduct->decrement('stok', $jumlah);
                $lockedProduct->increment('jumlah_terjual', $jumlah);

                StockMovement::create([
                    'product_id' => $lockedProduct->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'keluar',
                    'perubahan' => -$jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSebelum - $jumlah,
                    'keterangan' => "Kasir POS ({$kodeTransaksi})",
                ]);
            }

            if ($data['metode_pembayaran'] === 'Tunai' && isset($data['uang_bayar']) && $data['uang_bayar'] !== null) {
                if ((float) $data['uang_bayar'] < $grandTotal) {
                    throw ValidationException::withMessages([
                        'uang_bayar' => 'Uang tunai yang dibayarkan kurang dari total belanja (Rp ' . number_format($grandTotal, 0, ',', '.') . ').',
                    ]);
                }
            }
        });

        $uangBayar = isset($data['uang_bayar']) && $data['uang_bayar'] !== '' ? (float) $data['uang_bayar'] : $grandTotal;

        return redirect()
            ->route('sales.receipt', ['kode' => $kodeTransaksi, 'bayar' => $uangBayar])
            ->with('success', "Transaksi {$kodeTransaksi} berhasil disimpan!");
    }
}
