@extends('layouts.app')

@section('title', 'Dashboard | SembakoKu')
@section('eyebrow', 'Ringkasan Bisnis')
@section('heading', 'Dashboard Toko')

@section('topbar_actions')
    <a href="{{ route('pos.index') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>
        </svg>
        Buka Kasir (POS)
    </a>
    <a href="{{ route('products.create') }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/><path d="M12 5v14"/>
        </svg>
        Tambah Produk
    </a>
@endsection

@push('styles')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .kpi-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform .22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .22s ease, border-color .22s ease;
    }
    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: #cde0d5;
    }
    .kpi-card:hover .kpi-icon {
        transform: scale(1.1) rotate(-4deg);
    }

    .kpi-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .kpi-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        transition: transform .25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .kpi-value {
        margin-top: 14px;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text-primary);
    }

    .kpi-foot {
        margin-top: 8px;
        font-size: 12px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .dash-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
        margin-bottom: 22px;
    }

    .chart-bars {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 12px;
        align-items: end;
        height: 210px;
        padding: 16px 8px 6px;
    }

    .chart-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
        gap: 8px;
    }

    .chart-bar-wrap {
        flex: 1;
        width: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        position: relative;
    }

    .chart-bar {
        width: 100%;
        max-width: 42px;
        min-height: 6px;
        border-radius: 8px 8px 4px 4px;
        background: linear-gradient(180deg, #10b981 0%, #059669 100%);
        transition: opacity .15s, transform .18s cubic-bezier(0.16, 1, 0.3, 1), filter .18s;
        position: relative;
        transform-origin: bottom;
        animation: growBar .65s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes growBar {
        from { transform: scaleY(0); opacity: 0.4; }
        to { transform: scaleY(1); opacity: 1; }
    }
    .chart-bar.empty {
        background: #e5ebe7;
    }
    .chart-bar:hover { opacity: 0.92; transform: translateY(-3px) scaleX(1.06); filter: brightness(1.06); }

    .chart-amount {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--text-secondary);
        white-space: nowrap;
        transition: color .15s;
    }
    .chart-col:hover .chart-amount { color: var(--brand-dark); }
    .chart-label {
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 600;
    }

    .list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
        transition: transform .18s ease, background .18s ease;
    }
    .list-item:hover { transform: translateX(3px); }
    .list-item:first-child { padding-top: 0; }
    .list-item:last-child { border-bottom: 0; padding-bottom: 0; }

    .progress-track {
        width: 100%;
        height: 6px;
        border-radius: 999px;
        background: #ebf1ed;
        overflow: hidden;
        margin-top: 6px;
    }
    .progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #10b981, #047857);
        transform-origin: left;
        animation: fillProgress .8s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes fillProgress {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    @media (max-width: 1200px) {
        .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dash-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .kpi-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    @if ($produkHabis->isNotEmpty())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <path d="M12 9v4"/><path d="M12 17h.01"/>
            </svg>
            <div style="flex:1;">
                <strong>{{ $produkHabis->count() }} Produk Stok Habis:</strong>
                {{ $produkHabis->pluck('nama_produk')->take(4)->implode(', ') }}{{ $produkHabis->count() > 4 ? ' dan lainnya' : '' }}.
                <a href="{{ route('products.index', ['status' => 'habis']) }}" style="color:inherit;font-weight:700;margin-left:6px;">Lihat &amp; Restok &rarr;</a>
            </div>
        </div>
    @endif

    <section class="kpi-grid animate-stagger">
        <div class="kpi-card">
            <div class="kpi-head">
                <span>Pendapatan Hari Ini</span>
                <span class="kpi-icon" style="background:#ecfdf5;color:#059669;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div class="kpi-value tabular">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
            <div class="kpi-foot">
                <span>{{ $transaksiHariIni }} transaksi</span>
                <span style="color:#047857;font-weight:700;">Laba Rp {{ number_format($labaHariIni, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-head">
                <span>Omzet Bulan Ini</span>
                <span class="kpi-icon" style="background:#eff6ff;color:#2563eb;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                </span>
            </div>
            <div class="kpi-value tabular">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
            <div class="kpi-foot">
                <span>{{ now()->translatedFormat('F Y') }}</span>
                <span style="color:#1d4ed8;font-weight:700;">Laba Rp {{ number_format($labaBulanIni, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-head">
                <span>Nilai Modal Gudang</span>
                <span class="kpi-icon" style="background:#fffbeb;color:#d97706;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </span>
            </div>
            <div class="kpi-value tabular">Rp {{ number_format($nilaiModal, 0, ',', '.') }}</div>
            <div class="kpi-foot">
                <span>Potensi jual: Rp {{ number_format($potensiOmzet, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-head">
                <span>Kesehatan Persediaan</span>
                <span class="kpi-icon" style="background:#f3f4f6;color:#374151;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/></svg>
                </span>
            </div>
            <div class="kpi-value tabular">{{ number_format($totalSku, 0, ',', '.') }} <span style="font-size:14px;font-weight:600;color:var(--text-muted);">SKU</span></div>
            <div class="kpi-foot">
                <span>{{ number_format($totalStokUnit, 0, ',', '.') }} total unit</span>
                @if ($produkHabis->count() + $produkMenipis->count() > 0)
                    <span class="badge badge-warning">{{ $produkHabis->count() + $produkMenipis->count() }} perlu restok</span>
                @else
                    <span class="badge badge-success">Semua aman</span>
                @endif
            </div>
        </div>
    </section>

    <section class="dash-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Tren Penjualan 7 Hari Terakhir</h2>
                    <p class="card-subtitle">Total omzet harian dari semua transaksi yang tercatat.</p>
                </div>
                <a href="{{ route('sales.index', ['periode' => '7_hari']) }}" class="btn btn-secondary btn-sm">Laporan Lengkap</a>
            </div>
            <div class="card-body">
                <div class="chart-bars">
                    @foreach ($chartDays as $day)
                        @php
                            $pct = $day['omzet'] > 0 ? max(8, round(($day['omzet'] / $maxOmzet) * 100)) : 4;
                        @endphp
                        <div class="chart-col" title="{{ $day['label'] }}: Rp {{ number_format($day['omzet'], 0, ',', '.') }}">
                            <div class="chart-amount tabular">
                                {{ $day['omzet'] > 0 ? 'Rp ' . number_format($day['omzet'] / 1000, 0) . 'rb' : '-' }}
                            </div>
                            <div class="chart-bar-wrap">
                                <div class="chart-bar {{ $day['omzet'] <= 0 ? 'empty' : '' }}" style="height: {{ $pct }}%; animation-delay: {{ $loop->index * 0.06 }}s;"></div>
                            </div>
                            <div class="chart-label">{{ $day['short'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Perlu Segera Restok</h2>
                    <p class="card-subtitle">Produk dengan stok habis atau di bawah batas minimum.</p>
                </div>
                <a href="{{ route('products.index', ['status' => 'menipis']) }}" class="btn btn-secondary btn-sm">Semua</a>
            </div>
            <div class="card-body">
                @php
                    $perluRestok = $produkHabis->concat($produkMenipis)->take(5);
                @endphp

                @forelse ($perluRestok as $item)
                    <div class="list-item">
                        <div style="min-width:0;">
                            <div style="font-weight:700;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <a href="{{ route('products.show', $item) }}" style="color:inherit;text-decoration:none;">
                                    {{ $item->nama_produk }}
                                </a>
                            </div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                                Sisa: <strong style="color:{{ $item->stok == 0 ? 'var(--danger)' : 'var(--warning)' }};">{{ $item->stok }} {{ $item->satuan }}</strong>
                                &middot; Min {{ $item->stok_minimum }}
                            </div>
                        </div>
                        <button type="button"
                                class="btn btn-soft-primary btn-sm"
                                onclick="openRestockModal('{{ route('products.restock', $item) }}', '{{ addslashes($item->nama_produk) }}', {{ $item->stok }}, '{{ addslashes($item->satuan) }}')">
                            + Restok
                        </button>
                    </div>
                @empty
                    <div style="text-align:center;padding:28px 10px;color:var(--text-muted);font-size:13.5px;">
                        Semua stok produk saat ini dalam kondisi aman.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="dash-grid" style="margin-bottom:0;">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Transaksi Penjualan Terbaru</h2>
                    <p class="card-subtitle">Aktivitas penjualan terkini dari kasir &amp; inventaris.</p>
                </div>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu &amp; Invoice</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentSales as $sale)
                            <tr>
                                <td>
                                    <div class="mono" style="font-size:12px;font-weight:600;">
                                        {{ $sale->kode_transaksi ?? ('TRX-' . $sale->id) }}
                                    </div>
                                    <div style="font-size:11.5px;color:var(--text-muted);">
                                        {{ $sale->created_at?->format('d M, H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;">{{ $sale->nama_produk }}</div>
                                    <span class="badge badge-neutral" style="margin-top:3px;">{{ $sale->metode_pembayaran ?? 'Tunai' }}</span>
                                </td>
                                <td class="tabular">{{ $sale->jumlah }}</td>
                                <td class="tabular" style="font-weight:700;">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('sales.receipt', $sale->kode_transaksi ?? $sale->id) }}" class="btn btn-secondary btn-sm">Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:28px;color:var(--text-muted);">
                                    Belum ada transaksi penjualan tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Produk Terlaris</h2>
                    <p class="card-subtitle">Peringkat berdasarkan jumlah unit terjual.</p>
                </div>
            </div>
            <div class="card-body">
                @php
                    $maxSold = max(1, (int) $topProducts->max('jumlah_terjual'));
                @endphp
                @forelse ($topProducts as $prod)
                    @php
                        $barPct = $prod->jumlah_terjual > 0 ? round(($prod->jumlah_terjual / $maxSold) * 100) : 0;
                    @endphp
                    <div class="list-item" style="display:block;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <div style="font-weight:700;font-size:13.5px;">{{ $prod->nama_produk }}</div>
                            <div class="tabular" style="font-size:12.5px;font-weight:700;color:var(--brand-dark);">
                                {{ number_format($prod->jumlah_terjual, 0, ',', '.') }} {{ $prod->satuan }}
                            </div>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width:{{ $barPct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:13.5px;">
                        Belum ada data produk.
                    </div>
                @endforelse

                @if ($recentMovements->isNotEmpty())
                    <div style="margin-top:22px;padding-top:16px;border-top:1px solid var(--border);">
                        <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:10px;">
                            Mutasi Stok Terbaru
                        </div>
                        @foreach ($recentMovements->take(4) as $move)
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:12.5px;padding:6px 0;">
                                <span style="color:var(--text-secondary);">
                                    <strong>{{ $move->product?->nama_produk ?? '-' }}</strong> &middot; {{ $move->keterangan }}
                                </span>
                                <span class="mono" style="font-weight:700;color:{{ $move->perubahan >= 0 ? 'var(--brand-dark)' : 'var(--danger)' }};">
                                    {{ $move->perubahan >= 0 ? '+' . $move->perubahan : $move->perubahan }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
