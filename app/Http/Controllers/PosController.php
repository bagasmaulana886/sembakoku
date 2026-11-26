<?php

namespace App\Http\Controllers;

use App\Models\CustomerDebt;
use App\Models\DebtItem;
use App\Models\DebtPayment;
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
        $debtCustomers = CustomerDebt::orderBy('nama_pelanggan')
            ->get(['id', 'nama_pelanggan', 'sisa_utang']);

        return view('pos.index', compact('products', 'categories', 'debtCustomers'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'QRIS', 'Transfer Bank', 'Utang'])],
            'pelanggan' => [
                Rule::requiredIf(fn () => $request->input('metode_pembayaran') === 'Utang'),
                'nullable',
                'string',
                'max:100',
            ],
            'telepon' => ['nullable', 'string', 'max:30'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'uang_bayar' => ['nullable', 'numeric', 'min:0'],
        ], [
            'pelanggan.required' => 'Nama pelanggan wajib diisi jika metode pembayaran adalah Utang.',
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
        $purchasedSnapshots = [];

        DB::transaction(function () use ($groupedItems, $data, $kodeTransaksi, &$grandTotal, &$purchasedSnapshots) {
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

                $purchasedSnapshots[] = [
                    'product_id' => $lockedProduct->id,
                    'nama_produk' => $lockedProduct->nama_produk,
                    'satuan' => $lockedProduct->satuan,
                    'jumlah' => $jumlah,
                    'harga_jual' => $hargaJual,
                    'subtotal' => $subtotal,
                ];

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
                    'pelanggan' => isset($data['pelanggan']) ? trim((string) $data['pelanggan']) : null,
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

            if ($data['metode_pembayaran'] === 'Utang') {
                $dp = isset($data['uang_bayar']) && $data['uang_bayar'] !== '' ? (float) $data['uang_bayar'] : 0.0;

                if ($dp >= $grandTotal) {
                    throw ValidationException::withMessages([
                        'uang_bayar' => 'Uang muka sudah menutupi seluruh total belanja. Gunakan metode Tunai/QRIS/Transfer jika langsung lunas.',
                    ]);
                }

                $rawName = trim(preg_replace('/\s+/', ' ', (string) $data['pelanggan']) ?? (string) $data['pelanggan']);
                if ($rawName === '') {
                    throw ValidationException::withMessages([
                        'pelanggan' => 'Nama pelanggan wajib diisi untuk transaksi Utang.',
                    ]);
                }

                $namaKey = CustomerDebt::normalizeNameKey($rawName);
                $debt = CustomerDebt::where('nama_key', $namaKey)->lockForUpdate()->first();

                if ($debt) {
                    $debt->update([
                        'total_utang' => (float) $debt->total_utang + $grandTotal,
                        'total_dibayar' => (float) $debt->total_dibayar + $dp,
                        'sisa_utang' => (float) $debt->sisa_utang + ($grandTotal - $dp),
                        'telepon' => ($data['telepon'] ?? null) ?: $debt->telepon,
                        'catatan' => ($data['catatan'] ?? null) ?: $debt->catatan,
                        'last_transaction_at' => now(),
                    ]);
                } else {
                    $debt = CustomerDebt::create([
                        'nama_pelanggan' => $rawName,
                        'nama_key' => $namaKey,
                        'telepon' => $data['telepon'] ?? null,
                        'total_utang' => $grandTotal,
                        'total_dibayar' => $dp,
                        'sisa_utang' => $grandTotal - $dp,
                        'catatan' => $data['catatan'] ?? null,
                        'last_transaction_at' => now(),
                    ]);
                }

                foreach ($purchasedSnapshots as $snap) {
                    DebtItem::create([
                        'customer_debt_id' => $debt->id,
                        'product_id' => $snap['product_id'],
                        'kode_transaksi' => $kodeTransaksi,
                        'nama_produk' => $snap['nama_produk'],
                        'satuan' => $snap['satuan'],
                        'jumlah' => $snap['jumlah'],
                        'harga_jual' => $snap['harga_jual'],
                        'subtotal' => $snap['subtotal'],
                    ]);
                }

                if ($dp > 0) {
                    DebtPayment::create([
                        'customer_debt_id' => $debt->id,
                        'user_id' => Auth::id(),
                        'jumlah_bayar' => $dp,
                        'sisa_setelah_bayar' => $debt->sisa_utang,
                        'metode_pembayaran' => 'Tunai',
                        'catatan' => "Uang muka (DP) saat belanja ({$kodeTransaksi})",
                    ]);
                }
            }
        });

        $uangBayar = isset($data['uang_bayar']) && $data['uang_bayar'] !== ''
            ? (float) $data['uang_bayar']
            : ($data['metode_pembayaran'] === 'Utang' ? 0.0 : $grandTotal);

        $message = $data['metode_pembayaran'] === 'Utang'
            ? "Transaksi {$kodeTransaksi} dicatat ke Daftar Utang atas nama " . trim((string) $data['pelanggan']) . '!'
            : "Transaksi {$kodeTransaksi} berhasil disimpan!";

        return redirect()
            ->route('sales.receipt', ['kode' => $kodeTransaksi, 'bayar' => $uangBayar])
            ->with('success', $message);
    }
}
