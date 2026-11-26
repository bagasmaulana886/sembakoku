@extends('layouts.app')

@section('title', $product->nama_produk . ' | Detail Produk')
@section('eyebrow', 'Detail Produk & Mutasi')
@section('heading', $product->nama_produk)

@section('topbar_actions')
    <button type="button" class="btn btn-primary"
            onclick="openRestockModal('{{ route('products.restock', $product) }}', '{{ addslashes($product->nama_produk) }}', {{ $product->stok }}, '{{ addslashes($product->satuan) }}')">
        + Restok / Opname
    </button>
    <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit Produk</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@push('styles')
<style>
    .detail-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-bottom:20px; }
    .detail-grids { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    @media (max-width: 1050px) { .detail-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .detail-grids { grid-template-columns:1fr; } }
    @media (max-width: 520px) { .detail-stats { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
    <div class="detail-stats animate-stagger">
        <div class="card" style="padding:18px;">
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Sisa Stok</div>
            <div class="tabular" style="font-size:24px;font-weight:800;margin-top:8px;">
                {{ number_format($product->stok, 0, ',', '.') }} {{ $product->satuan }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Batas minimum: {{ $product->stok_minimum }}</div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Harga Jual &amp; Margin</div>
            <div class="tabular" style="font-size:22px;font-weight:800;margin-top:8px;">
                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
            </div>
            <div class="tabular" style="font-size:12px;color:var(--brand-dark);font-weight:700;margin-top:4px;">
                Margin +Rp {{ number_format($product->marginPerUnit(), 0, ',', '.') }} ({{ $product->marginPersen() }}%)
            </div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Total Terjual</div>
            <div class="tabular" style="font-size:24px;font-weight:800;margin-top:8px;">
                {{ number_format($product->jumlah_terjual, 0, ',', '.') }} {{ $product->satuan }}
            </div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Kategori: {{ $product->kategori }}</div>
        </div>

        <div class="card" style="padding:18px;">
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;">Akumulasi Omzet</div>
            <div class="tabular" style="font-size:22px;font-weight:800;margin-top:8px;">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </div>
            <div class="tabular" style="font-size:12px;color:var(--brand-dark);font-weight:700;margin-top:4px;">
                Laba: Rp {{ number_format($totalLaba, 0, ',', '.') }}
            </div>
        </div>
    </div>

    @if ($product->deskripsi)
        <div class="card" style="padding:16px 20px;margin-bottom:20px;">
            <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">Catatan Produk</div>
            <div style="font-size:13.5px;color:var(--text-secondary);">{{ $product->deskripsi }}</div>
        </div>
    @endif

    <div class="detail-grids">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Riwayat Mutasi Stok</h2>
                    <p class="card-subtitle">Catatan barang masuk, keluar, dan stok opname.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tipe</th>
                            <th>Perubahan</th>
                            <th>Stok Akhir</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $m)
                            <tr>
                                <td style="font-size:12px;color:var(--text-muted);">{{ $m->created_at?->format('d M Y, H:i') }}</td>
                                <td>
                                    @if ($m->tipe === 'masuk')
                                        <span class="badge badge-success">Masuk</span>
                                    @elseif ($m->tipe === 'keluar')
                                        <span class="badge badge-danger">Keluar</span>
                                    @else
                                        <span class="badge badge-warning">Opname</span>
                                    @endif
                                </td>
                                <td class="mono" style="font-weight:700;color:{{ $m->perubahan >= 0 ? 'var(--brand-dark)' : 'var(--danger)' }};">
                                    {{ $m->perubahan >= 0 ? '+' . $m->perubahan : $m->perubahan }}
                                </td>
                                <td class="tabular" style="font-weight:700;">{{ $m->stok_sesudah }}</td>
                                <td style="font-size:12.5px;color:var(--text-secondary);">{{ $m->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:28px;color:var(--text-muted);">Belum ada catatan mutasi stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Riwayat Penjualan Produk</h2>
                    <p class="card-subtitle">Transaksi penjualan yang melibatkan produk ini.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Invoice</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr>
                                <td style="font-size:12px;color:var(--text-muted);">{{ $sale->created_at?->format('d M Y, H:i') }}</td>
                                <td class="mono" style="font-size:12px;">{{ $sale->kode_transaksi ?? ('TRX-' . $sale->id) }}</td>
                                <td class="tabular">{{ $sale->jumlah }}</td>
                                <td class="tabular" style="font-weight:700;">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('sales.receipt', $sale->kode_transaksi ?? $sale->id) }}" class="btn btn-secondary btn-sm">Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:28px;color:var(--text-muted);">Belum ada penjualan untuk produk ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
