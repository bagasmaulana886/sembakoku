@extends('layouts.app')

@section('title', 'Struk ' . $kodeTransaksi . ' | SembakoKu')
@section('eyebrow', 'Nota Penjualan')
@section('heading', 'Struk Transaksi')

@section('topbar_actions')
    <a href="{{ route('pos.index') }}" class="btn btn-secondary">Transaksi Baru</a>
    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Riwayat Penjualan</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
@endsection

@push('styles')
<style>
    .receipt-sheet {
        max-width: 440px;
        margin: 8px auto 0;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 28px 26px;
        box-shadow: var(--shadow-md);
        animation: receiptSlide .45s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes receiptSlide {
        from { opacity: 0; transform: translateY(18px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .receipt-head {
        text-align: center;
        padding-bottom: 16px;
        border-bottom: 1px dashed var(--border-strong);
    }

    .receipt-meta {
        padding: 14px 0;
        border-bottom: 1px dashed var(--border-strong);
        font-size: 12.5px;
        display: grid;
        gap: 6px;
    }
    .receipt-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .receipt-items {
        padding: 14px 0;
        border-bottom: 1px dashed var(--border-strong);
        display: grid;
        gap: 10px;
    }

    .receipt-totals {
        padding-top: 14px;
        display: grid;
        gap: 7px;
        font-size: 13.5px;
    }

    @media print {
        .receipt-sheet {
            box-shadow: none;
            border: 0;
            max-width: 80mm;
            margin: 0 auto;
            padding: 8px;
        }
    }
</style>
@endpush

@section('content')
    <article class="receipt-sheet">
        <div class="receipt-head">
            <div style="font-size:20px;font-weight:800;letter-spacing:-0.02em;color:var(--text-primary);">SembakoKu</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">Toko Kebutuhan Pokok &amp; Grosir Harian</div>
        </div>

        <div class="receipt-meta">
            <div class="receipt-row">
                <span style="color:var(--text-muted);">No. Invoice</span>
                <span class="mono" style="font-weight:700;">{{ $kodeTransaksi }}</span>
            </div>
            <div class="receipt-row">
                <span style="color:var(--text-muted);">Tanggal</span>
                <span>{{ $first->created_at?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="receipt-row">
                <span style="color:var(--text-muted);">Kasir</span>
                <span>{{ $first->user?->name ?? (auth()->user()->name ?? 'Admin') }}</span>
            </div>
            <div class="receipt-row">
                <span style="color:var(--text-muted);">Pelanggan</span>
                <span>{{ $first->pelanggan ?: 'Umum' }}</span>
            </div>
            <div class="receipt-row">
                <span style="color:var(--text-muted);">Pembayaran</span>
                <span>{{ $first->metode_pembayaran ?? 'Tunai' }}</span>
            </div>
        </div>

        <div class="receipt-items">
            @foreach ($items as $item)
                <div>
                    <div style="font-weight:700;font-size:13.5px;">{{ $item->nama_produk }}</div>
                    <div class="receipt-row tabular" style="font-size:12.5px;color:var(--text-secondary);margin-top:2px;">
                        <span>{{ $item->jumlah }} &times; Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                        <span style="font-weight:700;color:var(--text-primary);">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="receipt-totals">
            <div class="receipt-row" style="font-size:16px;font-weight:800;">
                <span>TOTAL</span>
                <span class="tabular">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>
            @if (($first->metode_pembayaran ?? 'Tunai') === 'Utang')
                <div class="receipt-row tabular" style="color:var(--text-secondary);">
                    <span>Uang Muka (DP)</span>
                    <span>Rp {{ number_format($uangBayar, 0, ',', '.') }}</span>
                </div>
                <div class="receipt-row tabular" style="color:var(--warning);font-weight:700;">
                    <span>Dicatat ke Utang</span>
                    <span>Rp {{ number_format(max(0, $grandTotal - $uangBayar), 0, ',', '.') }}</span>
                </div>
            @else
                <div class="receipt-row tabular" style="color:var(--text-secondary);">
                    <span>Dibayar</span>
                    <span>Rp {{ number_format($uangBayar, 0, ',', '.') }}</span>
                </div>
                <div class="receipt-row tabular" style="color:var(--brand-dark);font-weight:700;">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
            @if ($first->catatan)
                <div style="margin-top:6px;padding:8px 10px;border-radius:8px;background:var(--bg-subtle);font-size:12px;color:var(--text-secondary);">
                    Catatan: {{ $first->catatan }}
                </div>
            @endif
        </div>

        <div style="text-align:center;margin-top:20px;padding-top:14px;border-top:1px dashed var(--border-strong);font-size:12px;color:var(--text-muted);">
            Terima kasih telah berbelanja di SembakoKu.
        </div>

        <div class="no-print" style="display:flex;gap:10px;margin-top:20px;">
            <button type="button" class="btn btn-primary" style="flex:1;" onclick="window.print()">Cetak Nota</button>
            @if (($first->metode_pembayaran ?? 'Tunai') === 'Utang')
                <a href="{{ route('debts.index') }}" class="btn btn-soft-warning" style="flex:1;">Catatan Utang</a>
            @endif
            <a href="{{ route('pos.index') }}" class="btn btn-secondary" style="flex:1;">Ke Kasir</a>
        </div>
    </article>
@endsection
