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

class ProductController extends Controller
{
    public const KATEGORI_LIST = [
        'Beras',
        'Minyak',
        'Gula',
        'Mie Instan',
        'Telur',
        'Tepung & Bumbu',
        'Minuman',
        'Sabun & Kebersihan',
        'Lainnya',
    ];

    public const SATUAN_LIST = [
        'pcs',
        'kg',
        'liter',
        'bungkus',
        'dus',
        'pack',
        'butir',
        'karung',
        'botol',
    ];

    public function index(Request $request)
    {
        $query = Product::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($kategori = $request->input('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($status = $request->input('status')) {
            if ($status === 'habis') {
                $query->where('stok', '<=', 0);
            } elseif ($status === 'menipis') {
                $query->where('stok', '>', 0)
                    ->whereColumn('stok', '<=', 'stok_minimum');
            } elseif ($status === 'tersedia') {
                $query->whereColumn('stok', '>', 'stok_minimum');
            }
        }

        match ($request->input('sort')) {
            'stok_asc' => $query->orderBy('stok')->orderBy('nama_produk'),
            'terlaris' => $query->orderByDesc('jumlah_terjual')->orderBy('nama_produk'),
            'nama' => $query->orderBy('nama_produk'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $allProducts = Product::all();
        $summary = [
            'total_sku' => $allProducts->count(),
            'total_stok' => $allProducts->sum('stok'),
            'nilai_modal' => $allProducts->sum(fn (Product $p) => $p->stok * (float) $p->harga_beli),
            'habis' => $allProducts->where('stok', '<=', 0)->count(),
            'menipis' => $allProducts->filter(fn (Product $p) => $p->stok > 0 && $p->stok <= $p->stok_minimum)->count(),
        ];

        $categories = Product::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('products.index', compact('products', 'summary', 'categories'));
    }

    public function create()
    {
        return view('products.create', [
            'kategoriList' => self::KATEGORI_LIST,
            'satuanList' => self::SATUAN_LIST,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        DB::transaction(function () use ($data) {
            $product = Product::create($data);

            if ($product->stok > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'masuk',
                    'perubahan' => $product->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $product->stok,
                    'keterangan' => 'Stok awal produk baru',
                ]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan ke inventaris!');
    }

    public function show(Product $product)
    {
        $movements = $product->stockMovements()->with('user')->paginate(15, ['*'], 'mutasi_page');
        $sales = $product->sales()->with('user')->latest()->paginate(10, ['*'], 'sales_page');

        $totalOmzet = (float) $product->sales()->sum('total');
        $totalLaba = (float) $product->sales()->sum('laba');

        return view('products.show', compact('product', 'movements', 'sales', 'totalOmzet', 'totalLaba'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'kategoriList' => self::KATEGORI_LIST,
            'satuanList' => self::SATUAN_LIST,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);

        DB::transaction(function () use ($product, $data) {
            $oldStock = (int) $product->stok;
            $product->update($data);
            $newStock = (int) $product->stok;

            if ($newStock !== $oldStock) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'tipe' => 'penyesuaian',
                    'perubahan' => $newStock - $oldStock,
                    'stok_sebelum' => $oldStock,
                    'stok_sesudah' => $newStock,
                    'keterangan' => 'Perubahan stok via edit produk',
                ]);
            }
        });

        return redirect()->route('products.index')
            ->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $nama = $product->nama_produk;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Produk \"{$nama}\" berhasil dihapus.");
    }

    public function sell(Request $request, Product $product)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['nullable', 'string', 'max:30'],
            'pelanggan' => ['nullable', 'string', 'max:100'],
        ]);

        $jumlah = (int) $data['jumlah'];
        $kodeTransaksi = $this->generateInvoiceCode();

        DB::transaction(function () use ($product, $jumlah, $data, $kodeTransaksi) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($jumlah > $lockedProduct->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi. Sisa stok: ' . $lockedProduct->stok,
                ]);
            }

            $hargaJual = (float) $lockedProduct->harga_jual;
            $hargaBeli = (float) $lockedProduct->harga_beli;
            $total = $jumlah * $hargaJual;
            $laba = $jumlah * ($hargaJual - $hargaBeli);
            $stokSebelum = (int) $lockedProduct->stok;

            Sale::create([
                'kode_transaksi' => $kodeTransaksi,
                'product_id' => $lockedProduct->id,
                'user_id' => Auth::id(),
                'nama_produk' => $lockedProduct->nama_produk,
                'jumlah' => $jumlah,
                'harga_beli' => $hargaBeli,
                'harga_jual' => $hargaJual,
                'total' => $total,
                'laba' => $laba,
                'metode_pembayaran' => $data['metode_pembayaran'] ?? 'Tunai',
                'pelanggan' => $data['pelanggan'] ?? null,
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
                'keterangan' => "Penjualan langsung ({$kodeTransaksi})",
            ]);
        });

        return back()->with('success', "Penjualan dicatat ({$kodeTransaksi}) dan stok diperbarui!");
    }

    public function restock(Request $request, Product $product)
    {
        $data = $request->validate([
            'tipe' => ['required', Rule::in(['masuk', 'penyesuaian'])],
            'jumlah' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($product, $data) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $stokSebelum = (int) $locked->stok;
            $jumlah = (int) $data['jumlah'];

            if ($data['tipe'] === 'masuk') {
                if ($jumlah < 1) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah restok masuk minimal 1.',
                    ]);
                }
                $stokSesudah = $stokSebelum + $jumlah;
                $perubahan = $jumlah;
                $defaultNote = 'Restok barang masuk';
            } else {
                $stokSesudah = $jumlah;
                $perubahan = $stokSesudah - $stokSebelum;
                $defaultNote = 'Penyesuaian / stok opname';
            }

            $locked->update(['stok' => $stokSesudah]);

            StockMovement::create([
                'product_id' => $locked->id,
                'user_id' => Auth::id(),
                'tipe' => $data['tipe'],
                'perubahan' => $perubahan,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $data['keterangan'] ?: $defaultNote,
            ]);
        });

        return back()->with('success', "Stok produk \"{$product->nama_produk}\" berhasil diperbarui.");
    }

    public function exportCsv()
    {
        $products = Product::orderBy('nama_produk')->get();
        $filename = 'inventaris-sembakoku-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode Produk',
                'Nama Produk',
                'Kategori',
                'Stok',
                'Stok Minimum',
                'Satuan',
                'Harga Beli',
                'Harga Jual',
                'Margin/Unit',
                'Terjual',
                'Nilai Modal',
                'Status',
            ]);

            foreach ($products as $p) {
                fputcsv($out, [
                    $p->kode_produk,
                    $p->nama_produk,
                    $p->kategori,
                    $p->stok,
                    $p->stok_minimum,
                    $p->satuan,
                    $p->harga_beli,
                    $p->harga_jual,
                    $p->marginPerUnit(),
                    $p->jumlah_terjual,
                    $p->stok * (float) $p->harga_beli,
                    strtoupper($p->statusStok()),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'kode_produk' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'kode_produk')->ignore($product?->id),
            ],
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    protected function generateInvoiceCode(): string
    {
        return 'INV-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4));
    }
}
