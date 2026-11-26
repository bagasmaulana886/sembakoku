@extends('layouts.app')

@section('title', 'Tambah Produk | SembakoKu')
@section('eyebrow', 'Manajemen Inventaris')
@section('heading', 'Tambah Produk Baru')

@section('topbar_actions')
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
@endsection

@section('content')
    <div class="card" style="max-width:820px;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Informasi Produk Sembako</h2>
                <p class="card-subtitle">Lengkapi kode SKU, kategori, stok awal, dan harga modal/jual.</p>
            </div>
        </div>
        <form action="{{ route('products.store') }}" method="POST" class="card-body">
            @csrf
            @include('products._form')

            <div style="margin-top:22px;padding-top:18px;border-top:1px solid var(--border);display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
@endsection
