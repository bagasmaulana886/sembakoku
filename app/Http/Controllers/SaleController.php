<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->filteredQuery($request);

        $summaryQuery = clone $query;
        $totalOmzet = (float) $summaryQuery->sum('total');
        $totalLaba = (float) (clone $query)->sum('laba');
        $totalItem = (int) (clone $query)->sum('jumlah');
        $idCast = match (DB::connection()->getDriverName()) {
            'pgsql' => 'CAST(id AS VARCHAR)',
            'sqlite' => 'CAST(id AS TEXT)',
            default => 'CAST(id AS CHAR)',
        };
        $totalTransaksi = (int) (clone $query)
            ->selectRaw("COUNT(DISTINCT COALESCE(kode_transaksi, {$idCast})) as total_trx")
            ->value('total_trx');

        $sales = $query->with(['product', 'user'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact(
            'sales',
            'totalOmzet',
            'totalLaba',
            'totalItem',
            'totalTransaksi'
        ));
    }

    public function receipt(Request $request, string $kode)
    {
        $items = Sale::with(['product', 'user'])
            ->where('kode_transaksi', $kode)
            ->get();

        if ($items->isEmpty() && ctype_digit($kode)) {
            $items = Sale::with(['product', 'user'])
                ->whereKey((int) $kode)
                ->get();
        }

        abort_if($items->isEmpty(), 404);

        $first = $items->first();
        $grandTotal = (float) $items->sum('total');
        $uangBayar = $request->filled('bayar') ? (float) $request->input('bayar') : $grandTotal;
        $kembalian = max(0, $uangBayar - $grandTotal);

        return view('sales.receipt', [
            'kodeTransaksi' => $first->kode_transaksi ?? ('TRX-' . str_pad((string) $first->id, 5, '0', STR_PAD_LEFT)),
            'items' => $items,
            'first' => $first,
            'grandTotal' => $grandTotal,
            'uangBayar' => $uangBayar,
            'kembalian' => $kembalian,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $sales = $this->filteredQuery($request)->with('user')->latest()->get();
        $filename = 'laporan-penjualan-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($sales) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Tanggal',
                'Kode Transaksi',
                'Produk',
                'Jumlah',
                'Harga Beli',
                'Harga Jual',
                'Total Omzet',
                'Estimasi Laba',
                'Metode Pembayaran',
                'Pelanggan',
                'Kasir',
            ]);

            foreach ($sales as $sale) {
                fputcsv($out, [
                    $sale->created_at?->format('Y-m-d H:i:s'),
                    $sale->kode_transaksi ?? ('TRX-' . $sale->id),
                    $sale->nama_produk,
                    $sale->jumlah,
                    $sale->harga_beli,
                    $sale->harga_jual,
                    $sale->total,
                    $sale->laba,
                    $sale->metode_pembayaran ?? 'Tunai',
                    $sale->pelanggan ?? '-',
                    $sale->user?->name ?? '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function filteredQuery(Request $request): Builder
    {
        $query = Sale::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_transaksi', 'like', "%{$search}%")
                    ->orWhere('pelanggan', 'like', "%{$search}%");
            });
        }

        if ($metode = $request->input('metode')) {
            $query->where('metode_pembayaran', $metode);
        }

        $periode = $request->input('periode', 'semua');
        if ($periode === 'hari_ini') {
            $query->whereDate('created_at', today());
        } elseif ($periode === '7_hari') {
            $query->where('created_at', '>=', now()->subDays(6)->startOfDay());
        } elseif ($periode === 'bulan_ini') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        if ($dari = $request->input('dari')) {
            $query->whereDate('created_at', '>=', $dari);
        }

        if ($sampai = $request->input('sampai')) {
            $query->whereDate('created_at', '<=', $sampai);
        }

        return $query;
    }
}
