@extends('layouts.app')

@section('title', 'Kasir (POS) | SembakoKu')
@section('eyebrow', 'Transaksi Cepat')
@section('heading', 'Kasir Point of Sale')

@section('topbar_actions')
    <a href="{{ route('debts.index') }}" class="btn btn-soft-warning">Catatan Utang</a>
    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Riwayat Transaksi</a>
@endsection

@push('styles')
<style>
    .pos-layout {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .pos-toolbar {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border);
        display: grid;
        gap: 12px;
    }

    .cat-pills {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .cat-pill {
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid var(--border-strong);
        background: #ffffff;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s;
    }
    .cat-pill.active, .cat-pill:hover {
        background: var(--brand);
        border-color: var(--brand);
        color: #ffffff;
    }

    .pos-grid {
        padding: 18px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        max-height: 640px;
        overflow-y: auto;
    }

    .pos-item {
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 14px;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        transition: border-color .18s ease, transform .18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .18s ease, background .18s ease;
        text-align: left;
        animation: fadeSlideUp .38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .pos-item:hover:not(.out) {
        border-color: var(--brand);
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }
    .pos-item:active:not(.out) {
        transform: scale(0.97);
    }
    .pos-item.added-flash {
        border-color: var(--brand);
        background: #ecfdf5;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }
    .pos-item.out {
        opacity: 0.52;
        cursor: not-allowed;
        background: var(--bg-subtle);
    }

    .cart-card {
        position: sticky;
        top: 88px;
    }

    .cart-list {
        max-height: 290px;
        overflow-y: auto;
        padding: 0 20px;
    }

    .cart-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
        animation: cartRowIn .24s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes cartRowIn {
        from { opacity: 0; transform: translateX(10px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes totalPop {
        0% { transform: scale(1); }
        50% { transform: scale(1.06); color: var(--brand); }
        100% { transform: scale(1); }
    }
    .total-pop { animation: totalPop .28s ease; }
    .cart-row:last-child { border-bottom: 0; }

    .qty-ctrl {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--border-strong);
        border-radius: 8px;
        overflow: hidden;
    }
    .qty-ctrl button {
        width: 28px;
        height: 28px;
        border: 0;
        background: var(--bg-subtle);
        color: var(--text-primary);
        font-weight: 700;
        cursor: pointer;
    }
    .qty-ctrl button:hover { background: #e2e8e4; }
    .qty-ctrl span {
        min-width: 30px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
    }

    .quick-cash {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 8px;
    }
    .quick-cash button {
        padding: 5px 10px;
        border-radius: 7px;
        border: 1px solid var(--border-strong);
        background: var(--bg-subtle);
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
    }
    .quick-cash button:hover {
        border-color: var(--brand);
        color: var(--brand-dark);
    }

    @media (max-width: 1150px) {
        .pos-layout { grid-template-columns: 1fr; }
        .pos-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cart-card { position: static; }
    }
    @media (max-width: 560px) {
        .pos-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="pos-layout">
        {{-- Katalog Produk --}}
        <section class="card">
            <div class="pos-toolbar">
                <input type="text" id="posSearch" class="form-control"
                       placeholder="Cari nama produk atau ketik kode SKU..." oninput="filterPosProducts()">

                <div class="cat-pills">
                    <button type="button" class="cat-pill active" data-cat="" onclick="selectPosCat(this, '')">Semua</button>
                    @foreach ($categories as $cat)
                        <button type="button" class="cat-pill" data-cat="{{ $cat }}" onclick="selectPosCat(this, '{{ addslashes($cat) }}')">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="pos-grid" id="posGrid">
                @forelse ($products as $product)
                    @php $out = $product->stok <= 0; @endphp
                    <button type="button"
                            class="pos-item {{ $out ? 'out' : '' }}"
                            data-id="{{ $product->id }}"
                            data-name="{{ strtolower($product->nama_produk) }}"
                            data-code="{{ strtolower($product->kode_produk) }}"
                            data-cat="{{ $product->kategori }}"
                            @if (!$out)
                                onclick="addToCart({{ $product->id }}, '{{ addslashes($product->nama_produk) }}', {{ (float) $product->harga_jual }}, {{ $product->stok }}, '{{ addslashes($product->satuan) }}', this)"
                            @endif
                            style="animation-delay: {{ min($loop->index * 0.03, 0.35) }}s;">
                        <div>
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;margin-bottom:6px;">
                                <span class="badge badge-neutral" style="font-size:10px;">{{ $product->kategori }}</span>
                                <span class="mono" style="font-size:10.5px;color:var(--text-muted);">{{ $product->kode_produk }}</span>
                            </div>
                            <div style="font-weight:700;font-size:14px;color:var(--text-primary);line-height:1.35;">
                                {{ $product->nama_produk }}
                            </div>
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:8px;">
                            <div>
                                <div class="tabular" style="font-weight:800;font-size:15px;color:var(--brand-dark);">
                                    Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);">per {{ $product->satuan }}</div>
                            </div>
                            @if ($out)
                                <span class="badge badge-danger">Habis</span>
                            @elseif ($product->stok <= $product->stok_minimum)
                                <span class="badge badge-warning">Stok {{ $product->stok }}</span>
                            @else
                                <span class="badge badge-success">Stok {{ $product->stok }}</span>
                            @endif
                        </div>
                    </button>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:40px 20px;color:var(--text-muted);">
                        Belum ada produk di inventaris. <a href="{{ route('products.create') }}">Tambah produk dulu</a>.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Keranjang & Pembayaran --}}
        <section class="card cart-card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Keranjang Belanja</h2>
                    <p class="card-subtitle" id="cartCountText">Belum ada item dipilih</p>
                </div>
                <button type="button" class="btn btn-soft-danger btn-sm" onclick="clearCart()">Kosongkan</button>
            </div>

            <div class="cart-list" id="cartList">
                <div style="text-align:center;padding:34px 12px;color:var(--text-muted);font-size:13px;">
                    Klik produk di sebelah kiri untuk menambahkan ke keranjang kasir.
                </div>
            </div>

            <form action="{{ route('pos.checkout') }}" method="POST" id="posCheckoutForm" class="card-body" style="border-top:1px solid var(--border);">
                @csrf
                <div id="cartHiddenInputs"></div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <span style="font-size:13.5px;color:var(--text-secondary);font-weight:600;">Total Belanja</span>
                    <span id="cartTotalDisplay" class="tabular" style="font-size:22px;font-weight:800;color:var(--text-primary);">Rp 0</span>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                    <div>
                        <label class="form-label" for="metode_pembayaran">Metode Bayar</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" onchange="toggleCashField()">
                            <option value="Tunai" @selected(old('metode_pembayaran') === 'Tunai')>Tunai</option>
                            <option value="QRIS" @selected(old('metode_pembayaran') === 'QRIS')>QRIS</option>
                            <option value="Transfer Bank" @selected(old('metode_pembayaran') === 'Transfer Bank')>Transfer Bank</option>
                            <option value="Utang" @selected(old('metode_pembayaran') === 'Utang')>Utang (Kasbon)</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="pelanggan" id="pelangganLabel">Pelanggan (opsional)</label>
                        <input type="text" name="pelanggan" id="pelanggan" list="debtCustomerSuggestions"
                               value="{{ old('pelanggan') }}" class="form-control" placeholder="Umum / Nama">
                        <datalist id="debtCustomerSuggestions">
                            @foreach ($debtCustomers as $dc)
                                <option value="{{ $dc->nama_pelanggan }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>

                <div id="debtHelperBox" style="display:none;margin-bottom:12px;padding:12px;border-radius:11px;background:#fffbeb;border:1px solid #fde68a;font-size:12.5px;color:#92400e;">
                    <div style="font-weight:700;margin-bottom:4px;">Mode Pencatatan Utang (Kasbon)</div>
                    <div>Barang belanjaan otomatis masuk ke <strong>Catatan Utang</strong> sesuai nama pelanggan. Jika nama sudah ada, belanjaan langsung ditambahkan ke utang sebelumnya.</div>
                    @if ($debtCustomers->isNotEmpty())
                        <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                            <span style="font-size:11px;font-weight:700;">Pelanggan ada utang:</span>
                            @foreach ($debtCustomers->take(6) as $dc)
                                <button type="button" onclick="pickDebtCustomer('{{ addslashes($dc->nama_pelanggan) }}')"
                                        style="padding:3px 9px;border-radius:999px;border:1px solid #f59e0b;background:#ffffff;color:#92400e;font-size:11px;font-weight:700;cursor:pointer;">
                                    {{ $dc->nama_pelanggan }} (Rp {{ number_format($dc->sisa_utang, 0, ',', '.') }})
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div id="cashSection" style="margin-bottom:12px;">
                    <label class="form-label" for="uang_bayar" id="uangBayarLabel">Uang Diterima (Rp)</label>
                    <input type="number" name="uang_bayar" id="uang_bayar" class="form-control tabular" min="0" placeholder="0" oninput="updateChange()">
                    <div class="quick-cash" id="quickCashBtns">
                        <button type="button" onclick="setExactCash()">Uang Pas</button>
                        <button type="button" onclick="setCash(20000)">20rb</button>
                        <button type="button" onclick="setCash(50000)">50rb</button>
                        <button type="button" onclick="setCash(100000)">100rb</button>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding:10px 12px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border);">
                        <span style="font-size:12.5px;color:var(--text-secondary);font-weight:600;" id="changeLabel">Kembalian</span>
                        <span id="changeDisplay" class="tabular" style="font-size:15px;font-weight:800;color:var(--brand-dark);">Rp 0</span>
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="catatan">Catatan (opsional)</label>
                    <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Contoh: Titip di warung">
                </div>

                <button type="submit" id="checkoutBtn" class="btn btn-primary" style="width:100%;padding:12px 16px;font-size:14.5px;" disabled>
                    Proses &amp; Cetak Struk
                </button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    const cart = new Map();
    let activeCategory = '';

    function formatRp(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    }

    function selectPosCat(btn, cat) {
        activeCategory = cat;
        document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        filterPosProducts();
    }

    function filterPosProducts() {
        const q = (document.getElementById('posSearch').value || '').trim().toLowerCase();
        document.querySelectorAll('.pos-item').forEach(el => {
            const matchesText = !q || el.dataset.name.includes(q) || el.dataset.code.includes(q);
            const matchesCat = !activeCategory || el.dataset.cat === activeCategory;
            el.style.display = (matchesText && matchesCat) ? 'flex' : 'none';
        });
    }

    function addToCart(id, name, price, maxStock, satuan, cardEl = null) {
        const existing = cart.get(id);
        if (existing) {
            if (existing.qty >= maxStock) {
                alert(`Stok maksimal ${name} adalah ${maxStock} ${satuan}.`);
                return;
            }
            existing.qty += 1;
        } else {
            cart.set(id, { id, name, price, maxStock, satuan, qty: 1 });
        }
        if (cardEl) {
            cardEl.classList.remove('added-flash');
            void cardEl.offsetWidth;
            cardEl.classList.add('added-flash');
            setTimeout(() => cardEl.classList.remove('added-flash'), 320);
        }
        renderCart();
    }

    function changeQty(id, delta) {
        const item = cart.get(id);
        if (!item) return;
        const next = item.qty + delta;
        if (next <= 0) {
            cart.delete(id);
        } else if (next <= item.maxStock) {
            item.qty = next;
        }
        renderCart();
    }

    function clearCart() {
        cart.clear();
        renderCart();
    }

    function getCartTotal() {
        let total = 0;
        cart.forEach(item => { total += item.price * item.qty; });
        return total;
    }

    function renderCart() {
        const listEl = document.getElementById('cartList');
        const hiddenEl = document.getElementById('cartHiddenInputs');
        const countEl = document.getElementById('cartCountText');
        const totalEl = document.getElementById('cartTotalDisplay');
        const btn = document.getElementById('checkoutBtn');

        if (cart.size === 0) {
            listEl.innerHTML = `<div style="text-align:center;padding:34px 12px;color:var(--text-muted);font-size:13px;">
                Klik produk di sebelah kiri untuk menambahkan ke keranjang kasir.
            </div>`;
            hiddenEl.innerHTML = '';
            countEl.textContent = 'Belum ada item dipilih';
            totalEl.textContent = 'Rp 0';
            btn.disabled = true;
            updateChange();
            return;
        }

        let html = '';
        let inputs = '';
        let totalQty = 0;
        let idx = 0;

        cart.forEach(item => {
            totalQty += item.qty;
            const sub = item.price * item.qty;
            html += `
                <div class="cart-row">
                    <div style="min-width:0;">
                        <div style="font-weight:700;font-size:13.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.name}</div>
                        <div class="tabular" style="font-size:12px;color:var(--text-muted);">${formatRp(item.price)} / ${item.satuan}</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                        <div class="qty-ctrl">
                            <button type="button" onclick="changeQty(${item.id}, -1)">-</button>
                            <span class="tabular">${item.qty}</span>
                            <button type="button" onclick="changeQty(${item.id}, 1)">+</button>
                        </div>
                        <div class="tabular" style="font-weight:700;min-width:78px;text-align:right;font-size:13px;">${formatRp(sub)}</div>
                    </div>
                </div>
            `;
            inputs += `<input type="hidden" name="items[${idx}][product_id]" value="${item.id}">`;
            inputs += `<input type="hidden" name="items[${idx}][jumlah]" value="${item.qty}">`;
            idx++;
        });

        listEl.innerHTML = html;
        hiddenEl.innerHTML = inputs;
        countEl.textContent = `${cart.size} jenis produk (${totalQty} unit)`;
        totalEl.textContent = formatRp(getCartTotal());
        totalEl.classList.remove('total-pop');
        void totalEl.offsetWidth;
        totalEl.classList.add('total-pop');
        btn.disabled = false;
        updateChange();
    }

    function pickDebtCustomer(nama) {
        const input = document.getElementById('pelanggan');
        input.value = nama;
        input.focus();
    }

    function toggleCashField() {
        const metode = document.getElementById('metode_pembayaran').value;
        const cashSection = document.getElementById('cashSection');
        const debtBox = document.getElementById('debtHelperBox');
        const pelangganInput = document.getElementById('pelanggan');
        const pelangganLabel = document.getElementById('pelangganLabel');
        const uangLabel = document.getElementById('uangBayarLabel');
        const quickBtns = document.getElementById('quickCashBtns');
        const changeLabel = document.getElementById('changeLabel');
        const checkoutBtn = document.getElementById('checkoutBtn');

        if (metode === 'Utang') {
            cashSection.style.display = 'block';
            debtBox.style.display = 'block';
            pelangganInput.required = true;
            pelangganInput.placeholder = 'Wajib isi nama pelanggan';
            pelangganLabel.textContent = 'Nama Pengutang (Wajib)';
            uangLabel.textContent = 'Uang Muka / DP (opsional, Rp)';
            quickBtns.style.display = 'none';
            changeLabel.textContent = 'Masuk ke Utang';
            checkoutBtn.textContent = 'Simpan ke Catatan Utang & Cetak';
        } else if (metode === 'Tunai') {
            cashSection.style.display = 'block';
            debtBox.style.display = 'none';
            pelangganInput.required = false;
            pelangganInput.placeholder = 'Umum / Nama';
            pelangganLabel.textContent = 'Pelanggan (opsional)';
            uangLabel.textContent = 'Uang Diterima (Rp)';
            quickBtns.style.display = 'flex';
            changeLabel.textContent = 'Kembalian';
            checkoutBtn.textContent = 'Proses & Cetak Struk';
        } else {
            cashSection.style.display = 'none';
            debtBox.style.display = 'none';
            pelangganInput.required = false;
            pelangganInput.placeholder = 'Umum / Nama';
            pelangganLabel.textContent = 'Pelanggan (opsional)';
            checkoutBtn.textContent = 'Proses & Cetak Struk';
        }
        updateChange();
    }

    function setExactCash() {
        document.getElementById('uang_bayar').value = getCartTotal();
        updateChange();
    }

    function setCash(amount) {
        document.getElementById('uang_bayar').value = amount;
        updateChange();
    }

    function updateChange() {
        const metode = document.getElementById('metode_pembayaran').value;
        const total = getCartTotal();
        const paidRaw = document.getElementById('uang_bayar').value;
        const paid = parseFloat(paidRaw || 0);
        const changeEl = document.getElementById('changeDisplay');

        if (metode === 'Utang') {
            const masukUtang = Math.max(0, total - paid);
            if (paid >= total && total > 0) {
                changeEl.textContent = 'Sudah Lunas (Gunakan Tunai)';
                changeEl.style.color = 'var(--danger)';
            } else {
                changeEl.textContent = formatRp(masukUtang);
                changeEl.style.color = 'var(--warning)';
            }
            return;
        }

        if (!paidRaw) {
            changeEl.textContent = 'Rp 0';
            changeEl.style.color = 'var(--text-muted)';
            return;
        }

        const diff = paid - total;
        if (diff < 0) {
            changeEl.textContent = 'Kurang ' + formatRp(Math.abs(diff));
            changeEl.style.color = 'var(--danger)';
        } else {
            changeEl.textContent = formatRp(diff);
            changeEl.style.color = 'var(--brand-dark)';
        }
    }

    document.addEventListener('DOMContentLoaded', toggleCashField);
</script>
@endpush
