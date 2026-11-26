@extends('layouts.app')

@section('title', 'Produk & Stok | SembakoKu')
@section('eyebrow', 'Manajemen Inventaris')
@section('heading', 'Daftar Produk & Stok')

@section('topbar_actions')
    <a href="{{ route('products.export') }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>
        </svg>
        Ekspor CSV
    </a>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/><path d="M12 5v14"/>
        </svg>
        Tambah Produk
    </a>
@endsection

@push('styles')
<style>
    .mini-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }
    .mini-stat {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 14px 16px;
        transition: transform .2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .2s ease, border-color .2s ease;
    }
    .mini-stat:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: #cde0d5;
    }
    .mini-stat-label { font-size: 11.5px; color: var(--text-muted); font-weight: 600; }
    .mini-stat-val { font-size: 19px; font-weight: 800; margin-top: 6px; }

    .filter-bar {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: grid;
        grid-template-columns: 1.8fr 1fr 1fr 1fr auto;
        gap: 10px;
        align-items: center;
        background: var(--bg-subtle);
    }

    .sell-inline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sell-inline input {
        width: 62px;
        padding: 6px 8px;
        border: 1px solid var(--border-strong);
        border-radius: 8px;
        text-align: center;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    @media (max-width: 1100px) {
        .mini-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .filter-bar { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 600px) {
        .mini-stats { grid-template-columns: 1fr; }
        .filter-bar { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="mini-stats animate-stagger">
        <div class="mini-stat">
            <div class="mini-stat-label">Total SKU Produk</div>
            <div class="mini-stat-val tabular">{{ number_format($summary['total_sku'], 0, ',', '.') }}</div>
        </div>
        <div class="mini-stat">
            <div class="mini-stat-label">Total Unit Gudang</div>
            <div class="mini-stat-val tabular">{{ number_format($summary['total_stok'], 0, ',', '.') }}</div>
        </div>
        <div class="mini-stat">
            <div class="mini-stat-label">Nilai Modal Stok</div>
            <div class="mini-stat-val tabular">Rp {{ number_format($summary['nilai_modal'], 0, ',', '.') }}</div>
        </div>
        <div class="mini-stat">
            <div class="mini-stat-label">Stok Menipis</div>
            <div class="mini-stat-val tabular" style="color:var(--warning);">{{ $summary['menipis'] }}</div>
        </div>
        <div class="mini-stat">
            <div class="mini-stat-label">Stok Habis</div>
            <div class="mini-stat-val tabular" style="color:var(--danger);">{{ $summary['habis'] }}</div>
        </div>
    </section>

    <section class="card">
        <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Cari nama produk, kode SKU, atau kategori...">

            <select name="kategori" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">Semua Status Stok</option>
                <option value="tersedia" @selected(request('status') === 'tersedia')>Stok Tersedia</option>
                <option value="menipis" @selected(request('status') === 'menipis')>Stok Menipis</option>
                <option value="habis" @selected(request('status') === 'habis')>Stok Habis</option>
            </select>

            <select name="sort" class="form-control" onchange="this.form.submit()">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Urut: Terbaru</option>
                <option value="stok_asc" @selected(request('sort') === 'stok_asc')>Stok Terendah</option>
                <option value="terlaris" @selected(request('sort') === 'terlaris')>Paling Laris</option>
                <option value="nama" @selected(request('sort') === 'nama')>Nama A-Z</option>
            </select>

            <div style="display:flex;gap:6px;">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if (request()->hasAny(['q', 'kategori', 'status', 'sort']))
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk &amp; SKU</th>
                        <th>Kategori</th>
                        <th>Harga &amp; Margin</th>
                        <th>Stok Gudang</th>
                        <th>Terjual</th>
                        <th>Jual Cepat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $status = $product->statusStok();
                            $margin = $product->marginPerUnit();
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $product) }}" style="font-weight:700;color:var(--text-primary);text-decoration:none;">
                                    {{ $product->nama_produk }}
                                </a>
                                <div class="mono" style="font-size:11.5px;color:var(--text-muted);margin-top:3px;">
                                    {{ $product->kode_produk }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-neutral">{{ $product->kategori }}</span>
                            </td>
                            <td>
                                <div class="tabular" style="font-weight:700;">Rp {{ number_format($product->harga_jual, 0, ',', '.') }} <span style="font-weight:500;color:var(--text-muted);font-size:12px;">/ {{ $product->satuan }}</span></div>
                                <div class="tabular" style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">
                                    Modal Rp {{ number_format($product->harga_beli, 0, ',', '.') }}
                                    &middot;
                                    <span style="color:{{ $margin >= 0 ? 'var(--brand-dark)' : 'var(--danger)' }};font-weight:600;">
                                        +Rp {{ number_format($margin, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="tabular" style="font-weight:800;font-size:14px;">
                                    {{ number_format($product->stok, 0, ',', '.') }} {{ $product->satuan }}
                                </div>
                                <div style="margin-top:4px;">
                                    @if ($status === 'habis')
                                        <span class="badge badge-danger"><span class="status-dot"></span> Habis</span>
                                    @elseif ($status === 'menipis')
                                        <span class="badge badge-warning"><span class="status-dot"></span> Menipis (Min {{ $product->stok_minimum }})</span>
                                    @else
                                        <span class="badge badge-success">Tersedia</span>
                                    @endif
                                </div>
                            </td>
                            <td class="tabular">
                                <strong>{{ number_format($product->jumlah_terjual, 0, ',', '.') }}</strong>
                                <span style="color:var(--text-muted);font-size:12px;">{{ $product->satuan }}</span>
                            </td>
                            <td>
                                @if ($product->stok > 0)
                                    <form action="{{ route('products.sell', $product) }}" method="POST" class="sell-inline" id="sellForm-{{ $product->id }}">
                                        @csrf
                                        <input type="number" name="jumlah" min="1" max="{{ $product->stok }}" value="1" required aria-label="Jumlah jual">
                                        <button type="button" class="btn btn-soft-primary btn-sm"
                                                onclick="openConfirmModal('Catat Penjualan?', 'Jual ' + document.querySelector('#sellForm-{{ $product->id }} input[name=jumlah]').value + ' {{ addslashes($product->satuan) }} {{ addslashes($product->nama_produk) }}?', () => document.getElementById('sellForm-{{ $product->id }}').submit())">
                                            Jual
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size:12px;color:var(--text-muted);">Stok kosong</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <button type="button" class="btn btn-soft-warning btn-sm"
                                            onclick="openRestockModal('{{ route('products.restock', $product) }}', '{{ addslashes($product->nama_produk) }}', {{ $product->stok }}, '{{ addslashes($product->satuan) }}')"
                                            title="Tambah / Sesuaikan Stok">
                                        Restok
                                    </button>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-soft-info btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" id="deleteForm-{{ $product->id }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-soft-danger btn-sm"
                                                onclick="openConfirmModal('Hapus Produk?', 'Produk {{ addslashes($product->nama_produk) }} akan dihapus permanen. Riwayat penjualan lama tetap tersimpan.', () => document.getElementById('deleteForm-{{ $product->id }}').submit(), true)">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:48px 20px;">
                                <div style="font-weight:700;font-size:15px;margin-bottom:6px;">Tidak ada produk ditemukan</div>
                                <div style="color:var(--text-muted);font-size:13px;margin-bottom:16px;">
                                    Ubah filter pencarian atau tambahkan produk baru ke gudang.
                                </div>
                                <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="pagination-wrap">
                <div>
                    Menampilkan {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} dari {{ $products->total() }} produk
                </div>
                <div class="pagination-links">
                    <a href="{{ $products->previousPageUrl() ?? '#' }}" class="page-link {{ $products->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
                    @foreach ($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="page-link {{ $page === $products->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach
                    <a href="{{ $products->nextPageUrl() ?? '#' }}" class="page-link {{ !$products->hasMorePages() ? 'disabled' : '' }}">&rsaquo;</a>
                </div>
            </div>
        @endif
    </section>
@endsection
