<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $startOfMonth = now()->startOfMonth();

        $salesTodayQuery = Sale::whereDate('created_at', $today);
        $pendapatanHariIni = (float) $salesTodayQuery->sum('total');
        $labaHariIni = (float) $salesTodayQuery->sum('laba');
        $transaksiHariIni = (int) Sale::whereDate('created_at', $today)
            ->selectRaw('COUNT(DISTINCT COALESCE(kode_transaksi, CAST(id AS CHAR))) as total_trx')
            ->value('total_trx');

        $pendapatanBulanIni = (float) Sale::where('created_at', '>=', $startOfMonth)->sum('total');
        $labaBulanIni = (float) Sale::where('created_at', '>=', $startOfMonth)->sum('laba');

        $products = Product::all();
        $totalSku = $products->count();
        $totalStokUnit = $products->sum('stok');
        $nilaiModal = $products->sum(fn (Product $p) => $p->stok * (float) $p->harga_beli);
        $potensiOmzet = $products->sum(fn (Product $p) => $p->stok * (float) $p->harga_jual);

        $produkHabis = $products->where('stok', '<=', 0)->values();
        $produkMenipis = $products->filter(fn (Product $p) => $p->stok > 0 && $p->stok <= $p->stok_minimum)->sortBy('stok')->values();

        $topProducts = Product::orderByDesc('jumlah_terjual')
            ->take(5)
            ->get();

        // 7-day sales trend
        $startDate = now()->subDays(6)->startOfDay();
        $rawTrend = Sale::where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total) as omzet'),
                DB::raw('SUM(laba) as laba'),
                DB::raw('SUM(jumlah) as qty')
            )
            ->groupBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $chartDays = collect(range(6, 0))->map(function (int $daysAgo) use ($rawTrend) {
            $date = Carbon::today()->subDays($daysAgo);
            $key = $date->toDateString();
            $row = $rawTrend->get($key);

            return [
                'tanggal' => $key,
                'label' => $date->translatedFormat('D, d M'),
                'short' => $date->format('d/m'),
                'omzet' => $row ? (float) $row->omzet : 0.0,
                'laba' => $row ? (float) $row->laba : 0.0,
                'qty' => $row ? (int) $row->qty : 0,
            ];
        });

        $maxOmzet = max(1, (float) $chartDays->max('omzet'));

        $recentSales = Sale::with('product')
            ->latest()
            ->take(7)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.index', compact(
            'pendapatanHariIni',
            'labaHariIni',
            'transaksiHariIni',
            'pendapatanBulanIni',
            'labaBulanIni',
            'totalSku',
            'totalStokUnit',
            'nilaiModal',
            'potensiOmzet',
            'produkHabis',
            'produkMenipis',
            'topProducts',
            'chartDays',
            'maxOmzet',
            'recentSales',
            'recentMovements'
        ));
    }
}
