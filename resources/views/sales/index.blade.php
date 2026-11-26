@extends('layouts.app')

@section('title', 'Riwayat Penjualan | SembakoKu')
@section('eyebrow', 'Laporan Transaksi')
@section('heading', 'Riwayat Penjualan')

@section('topbar_actions')
    <a href="{{ route('sales.export', request()->query()) }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
        </svg>
        Ekspor CSV
    </a>
    <a href="{{ route('pos.index') }}" class="btn btn-primary">Buka Kasir</a>
@endsection

@push('styles')
<style>
    .sales-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    .sales-stat {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px 18px;
        transition: transform .22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .22s ease, border-color .22s ease;
    }
    .sales-stat:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: #cde0d5;
    }
    .sales-stat-label { font-size: 12px; color: var(--text-muted); font-weight: 600; }
    .sales-stat-val { font-size: 21px; font-weight: 800; margin-top: 6px; }

    .sales-filter {
        padding: 16px 20px;
        background: var(--bg-subtle);
        border-bottom: 1px solid var(--border);
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr auto;
        gap: 10px;
        align-items: end;
    }

    @media (max-width: 1150px) {
        .sales-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sales-filter { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
        .sales-stats { grid-template-columns: 1fr; }
        .sales-filter { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="sales-stats animate-stagger">
        <div class="sales-stat">
            <div class="sales-stat-label">Jumlah Transaksi</div>
            <div class="sales-stat-val tabular">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
        </div>
        <div class="sales-stat">
            <div class="sales-stat-label">Total Item Terjual</div>
            <div class="sales-stat-val tabular">{{ number_format($totalItem, 0, ',', '.') }}</div>
        </div>
        <div class="sales-stat">
            <div class="sales-stat-label">Total Omzet</div>
            <div class="sales-stat-val tabular">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
        <div class="sales-stat">
            <div class="sales-stat-label">Estimasi Laba Kotor</div>
            <div class="sales-stat-val tabular" style="color:var(--brand-dark);">Rp {{ number_format($totalLaba, 0, ',', '.') }}</div>
        </div>
    </section>

    <section class="card">
        <form method="GET" action="{{ route('sales.index') }}" class="sales-filter">
            <div>
                <label class="form-label" for="q">Cari Invoice / Produk / Pelanggan</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="INV-... atau nama barang">
            </div>

            <div>
                <label class="form-label" for="periode">Periode Cepat</label>
                <select id="periode" name="periode" class="form-control">
                    <option value="semua" @selected(request('periode', 'semua') === 'semua')>Semua Waktu</option>
                    <option value="hari_ini" @selected(request('periode') === 'hari_ini')>Hari Ini</option>
                    <option value="7_hari" @selected(request('periode') === '7_hari')>7 Hari Terakhir</option>
                    <option value="bulan_ini" @selected(request('periode') === 'bulan_ini')>Bulan Ini</option>
                </select>
            </div>

            <div>
                <label class="form-label" for="metode">Metode Bayar</label>
                <select id="metode" name="metode" class="form-control">
                    <option value="">Semua Metode</option>
                    @foreach (['Tunai', 'QRIS', 'Transfer Bank', 'Utang'] as $m)
                        <option value="{{ $m }}" @selected(request('metode') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label" for="dari">Dari Tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>

            <div>
                <label class="form-label" for="sampai">Sampai Tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>

            <div style="display:flex;gap:6px;">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if (request()->hasAny(['q', 'periode', 'metode', 'dari', 'sampai']))
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal &amp; Invoice</th>
                        <th>Produk</th>
                        <th>Pelanggan &amp; Metode</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Total &amp; Laba</th>
                        <th>Struk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>
                                <div class="mono" style="font-size:12px;font-weight:700;">
                                    {{ $sale->kode_transaksi ?? ('TRX-' . $sale->id) }}
                                </div>
                                <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">
                                    {{ $sale->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td>
                                @if ($sale->product)
                                    <a href="{{ route('products.show', $sale->product) }}" style="font-weight:700;color:var(--text-primary);text-decoration:none;">
                                        {{ $sale->nama_produk }}
                                    </a>
                                @else
                                    <span style="font-weight:700;">{{ $sale->nama_produk }}</span>
                                @endif
                                @if ($sale->catatan)
                                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">{{ $sale->catatan }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $sale->metode_pembayaran ?? 'Tunai' }}</span>
                                <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">
                                    {{ $sale->pelanggan ?: 'Pelanggan Umum' }}
                                </div>
                            </td>
                            <td class="tabular" style="font-weight:700;">{{ number_format($sale->jumlah, 0, ',', '.') }}</td>
                            <td class="tabular">Rp {{ number_format($sale->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                <div class="tabular" style="font-weight:800;">Rp {{ number_format($sale->total, 0, ',', '.') }}</div>
                                <div class="tabular" style="font-size:11.5px;color:var(--brand-dark);font-weight:600;">
                                    Laba Rp {{ number_format($sale->laba ?? 0, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('sales.receipt', $sale->kode_transaksi ?? $sale->id) }}" class="btn btn-secondary btn-sm">
                                    Lihat Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:44px 20px;color:var(--text-muted);">
                                Belum ada transaksi yang cocok dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sales->hasPages())
            <div class="pagination-wrap">
                <div>
                    Menampilkan {{ $sales->firstItem() }}&ndash;{{ $sales->lastItem() }} dari {{ $sales->total() }} item penjualan
                </div>
                <div class="pagination-links">
                    <a href="{{ $sales->previousPageUrl() ?? '#' }}" class="page-link {{ $sales->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
                    @foreach ($sales->getUrlRange(max(1, $sales->currentPage() - 2), min($sales->lastPage(), $sales->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="page-link {{ $page === $sales->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach
                    <a href="{{ $sales->nextPageUrl() ?? '#' }}" class="page-link {{ !$sales->hasMorePages() ? 'disabled' : '' }}">&rsaquo;</a>
                </div>
            </div>
        @endif
    </section>
@endsection
