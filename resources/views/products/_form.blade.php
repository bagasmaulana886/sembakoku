@php
    $isEdit = isset($product);
@endphp

@push('styles')
<style>
    .product-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    @media (max-width: 640px) { .product-form-grid { grid-template-columns:1fr; } }
</style>
@endpush

<div class="product-form-grid">
    <div>
        <label class="form-label" for="kode_produk">Kode Produk / Barcode SKU</label>
        <div style="display:flex;gap:8px;">
            <input id="kode_produk" name="kode_produk" class="form-control mono"
                   value="{{ old('kode_produk', $product->kode_produk ?? '') }}"
                   placeholder="Contoh: SMB-001" required>
            <button type="button" class="btn btn-secondary" onclick="generateSku()" title="Buat kode SKU otomatis">Auto</button>
        </div>
        @error('kode_produk') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="nama_produk">Nama Produk</label>
        <input id="nama_produk" name="nama_produk" class="form-control"
               value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
               placeholder="Contoh: Beras Pandan Wangi 5kg" required>
        @error('nama_produk') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="form-control" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoriList as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori', $product->kategori ?? '') === $kategori)>
                    {{ $kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="satuan">Satuan</label>
        <select id="satuan" name="satuan" class="form-control" required>
            @foreach ($satuanList as $satuan)
                <option value="{{ $satuan }}" @selected(old('satuan', $product->satuan ?? 'pcs') === $satuan)>
                    {{ $satuan }}
                </option>
            @endforeach
        </select>
        @error('satuan') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="stok">Stok Saat Ini</label>
        <input id="stok" type="number" name="stok" min="0" class="form-control tabular"
               value="{{ old('stok', $product->stok ?? 0) }}" required>
        @error('stok') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="stok_minimum">Batas Peringatan Stok Menipis</label>
        <input id="stok_minimum" type="number" name="stok_minimum" min="0" class="form-control tabular"
               value="{{ old('stok_minimum', $product->stok_minimum ?? 5) }}" required>
        @error('stok_minimum') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="harga_beli">Harga Beli / Modal (Rp)</label>
        <input id="harga_beli" type="number" name="harga_beli" min="0" step="any" class="form-control tabular"
               value="{{ old('harga_beli', isset($product) ? (int) $product->harga_beli : 0) }}"
               oninput="updateMarginPreview()" required>
        @error('harga_beli') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="form-label" for="harga_jual">Harga Jual (Rp)</label>
        <input id="harga_jual" type="number" name="harga_jual" min="0" step="any" class="form-control tabular"
               value="{{ old('harga_jual', isset($product) ? (int) $product->harga_jual : 0) }}"
               oninput="updateMarginPreview()" required>
        @error('harga_jual') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

<div style="margin-top:16px;padding:14px 16px;border-radius:12px;background:var(--bg-subtle);border:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <span style="font-size:13px;color:var(--text-secondary);">Estimasi Margin Keuntungan per Unit:</span>
    <span id="marginPreview" class="tabular" style="font-weight:800;font-size:15px;color:var(--brand-dark);">Rp 0 (0%)</span>
</div>

<div style="margin-top:16px;">
    <label class="form-label" for="deskripsi">Catatan / Deskripsi Produk (opsional)</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control"
              placeholder="Contoh: Supplier agen beras Subang, isi 1 dus = 40 bungkus">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
</div>

@push('scripts')
<script>
    function generateSku() {
        const rand = Math.floor(1000 + Math.random() * 9000);
        const now = new Date();
        const code = 'SMB-' + String(now.getFullYear()).slice(-2) + String(now.getMonth() + 1).padStart(2, '0') + '-' + rand;
        const input = document.getElementById('kode_produk');
        input.value = code;
        input.style.transition = 'box-shadow .25s ease, background .25s ease';
        input.style.background = '#ecfdf5';
        input.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.25)';
        setTimeout(() => {
            input.style.background = '#ffffff';
            input.style.boxShadow = '';
        }, 450);
    }

    function updateMarginPreview() {
        const beli = parseFloat(document.getElementById('harga_beli').value || 0);
        const jual = parseFloat(document.getElementById('harga_jual').value || 0);
        const margin = jual - beli;
        const pct = beli > 0 ? ((margin / beli) * 100).toFixed(1) : '0.0';
        const el = document.getElementById('marginPreview');
        const formatted = new Intl.NumberFormat('id-ID').format(margin);
        el.textContent = `Rp ${formatted} (${pct}%)`;
        el.style.color = margin >= 0 ? 'var(--brand-dark)' : 'var(--danger)';
    }

    document.addEventListener('DOMContentLoaded', updateMarginPreview);
</script>
@endpush
