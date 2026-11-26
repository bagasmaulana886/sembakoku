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

        $salesToday = Sale::whereDate('created_at', $today)->get();
        $pendapatanHariIni = (float) $salesToday->sum('total');
        $labaHariIni = (float) $salesToday->sum('laba');
        $transaksiHariIni = (int) $salesToday
            ->map(fn (Sale $s) => $s->kode_transaksi ?: ('id-' . $s->id))
            ->unique()
            ->count();

        // Grafik Pendapatan Hari Ini (6 blok waktu @ 4 jam)
        $todaySlots = collect([
            ['label' => '00-04', 'title' => 'Dini Hari (00:00–03:59)', 'start' => 0, 'end' => 3],
            ['label' => '04-08', 'title' => 'Pagi Awal (04:00–07:59)', 'start' => 4, 'end' => 7],
            ['label' => '08-12', 'title' => 'Pagi–Siang (08:00–11:59)', 'start' => 8, 'end' => 11],
            ['label' => '12-16', 'title' => 'Siang–Sore (12:00–15:59)', 'start' => 12, 'end' => 15],
            ['label' => '16-20', 'title' => 'Sore–Malam (16:00–19:59)', 'start' => 16, 'end' => 19],
            ['label' => '20-24', 'title' => 'Malam (20:00–23:59)', 'start' => 20, 'end' => 23],
        ])->map(function (array $slot) use ($salesToday) {
            $filtered = $salesToday->filter(function (Sale $sale) use ($slot) {
                $hour = (int) $sale->created_at?->format('G');
                return $hour >= $slot['start'] && $hour <= $slot['end'];
            });

            return [
                'label' => $slot['label'],
                'title' => $slot['title'],
                'omzet' => (float) $filtered->sum('total'),
                'laba' => (float) $filtered->sum('laba'),
                'trx' => (int) $filtered->map(fn (Sale $s) => $s->kode_transaksi ?: ('id-' . $s->id))->unique()->count(),
            ];
        });
        $maxTodaySlot = max(1, (float) $todaySlots->max('omzet'));

        $pendapatanBulanIni = (float) Sale::where('created_at', '>=', $startOfMonth)->sum('total');
        $labaBulanIni = (float) Sale::where('created_at', '>=', $startOfMonth)->sum('laba');

        // Grafik Omset Bulanan (6 bulan terakhir)
        $monthlyStart = now()->startOfMonth()->subMonths(5);
        $salesSixMonths = Sale::where('created_at', '>=', $monthlyStart)->get();

        $monthlyChart = collect(range(5, 0))->map(function (int $monthsAgo) use ($salesSixMonths) {
            $monthDate = now()->startOfMonth()->subMonths($monthsAgo);
            $ym = $monthDate->format('Y-m');
            $items = $salesSixMonths->filter(fn (Sale $s) => $s->created_at?->format('Y-m') === $ym);

            return [
                'ym' => $ym,
                'short' => $monthDate->translatedFormat('M'),
                'label' => $monthDate->translatedFormat('F Y'),
                'omzet' => (float) $items->sum('total'),
                'laba' => (float) $items->sum('laba'),
                'trx' => (int) $items->map(fn (Sale $s) => $s->kode_transaksi ?: ('id-' . $s->id))->unique()->count(),
            ];
        });
        $maxMonthlyOmzet = max(1, (float) $monthlyChart->max('omzet'));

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
            'todaySlots',
            'maxTodaySlot',
            'pendapatanBulanIni',
            'labaBulanIni',
            'monthlyChart',
            'maxMonthlyOmzet',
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
