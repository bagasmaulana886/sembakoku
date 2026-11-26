@extends('layouts.app')

@section('title', 'Edit Produk | SembakoKu')
@section('eyebrow', 'Manajemen Inventaris')
@section('heading', 'Edit Produk')

@section('topbar_actions')
    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">Lihat Detail</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
    <div class="card" style="max-width:820px;">
        <div class="card-header">
            <div>
                <h2 class="card-title">{{ $product->nama_produk }}</h2>
                <p class="card-subtitle">Perbarui harga, kategori, batas stok minimum, atau catatan produk.</p>
            </div>
            <span class="mono badge badge-neutral">{{ $product->kode_produk }}</span>
        </div>
        <form action="{{ route('products.update', $product) }}" method="POST" class="card-body">
            @csrf
            @method('PUT')
            @include('products._form', ['product' => $product])

            <div style="margin-top:22px;padding-top:18px;border-top:1px solid var(--border);display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
