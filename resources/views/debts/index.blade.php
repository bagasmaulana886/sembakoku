@extends('layouts.app')

@section('title', 'Catatan Utang | SembakoKu')
@section('eyebrow', 'Piutang Pelanggan')
@section('heading', 'Catatan Utang (Kasbon)')

@section('topbar_actions')
    <button type="button" class="btn btn-secondary" onclick="openAddDebtModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14"/><path d="M12 5v14"/>
        </svg>
        Tambah Utang Manual
    </button>
    <a href="{{ route('pos.index') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>
        </svg>
        Catat Belanja di Kasir
    </a>
@endsection

@push('styles')
<style>
    .debt-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    .debt-stat {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px 18px;
        transition: transform .22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .22s ease;
    }
    .debt-stat:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }
    .debt-stat-label { font-size: 12px; color: var(--text-muted); font-weight: 600; }
    .debt-stat-val { font-size: 21px; font-weight: 800; margin-top: 6px; }

    .debt-search-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .debt-grid {
        display: grid;
        gap: 16px;
    }

    .debt-card {
        overflow: hidden;
    }

    .debt-head {
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--border);
        background: rgba(248, 251, 249, 0.72);
    }

    .debt-avatar {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #ffffff;
        font-size: 17px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(217, 119, 6, 0.22);
    }

    .debt-progress-wrap {
        padding: 12px 22px;
        background: rgba(255, 255, 255, 0.6);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .debt-bar-track {
        flex: 1;
        min-width: 180px;
        height: 8px;
        border-radius: 999px;
        background: #fee2e2;
        overflow: hidden;
    }
    .debt-bar-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #10b981, #059669);
        transition: width .6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .debt-subgrid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
    }

    .debt-payments-box {
        border-left: 1px solid var(--border);
        padding: 16px 20px;
        background: rgba(248, 250, 249, 0.55);
    }

    .quick-pay-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 8px;
    }
    .quick-pay-btns button {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid var(--border-strong);
        background: var(--bg-subtle);
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .quick-pay-btns button:hover {
        border-color: var(--brand);
        color: var(--brand-dark);
    }

    @media (max-width: 1024px) {
        .debt-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .debt-subgrid { grid-template-columns: 1fr; }
        .debt-payments-box { border-left: 0; border-top: 1px solid var(--border); }
    }
    @media (max-width: 560px) {
        .debt-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="debt-stats animate-stagger">
        <div class="debt-stat">
            <div class="debt-stat-label">Pelanggan Berutang</div>
            <div class="debt-stat-val tabular">{{ number_format($summary['total_pelanggan'], 0, ',', '.') }} <span style="font-size:13px;color:var(--text-muted);font-weight:600;">orang</span></div>
        </div>
        <div class="debt-stat">
            <div class="debt-stat-label">Total Sisa Piutang</div>
            <div class="debt-stat-val tabular" style="color:var(--danger);">Rp {{ number_format($summary['total_sisa_utang'], 0, ',', '.') }}</div>
        </div>
        <div class="debt-stat">
            <div class="debt-stat-label">Sudah Dicicil</div>
            <div class="debt-stat-val tabular" style="color:var(--brand-dark);">Rp {{ number_format($summary['total_terbayar'], 0, ',', '.') }}</div>
        </div>
        <div class="debt-stat">
            <div class="debt-stat-label">Total Item Diutangkan</div>
            <div class="debt-stat-val tabular">{{ number_format($summary['total_item'], 0, ',', '.') }} <span style="font-size:13px;color:var(--text-muted);font-weight:600;">item</span></div>
        </div>
    </section>

    <form method="GET" action="{{ route('debts.index') }}" class="debt-search-bar">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:380px;"
               placeholder="Cari nama pelanggan, telepon, atau nama barang...">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if (request('q'))
            <a href="{{ route('debts.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <section class="debt-grid animate-stagger">
        @forelse ($debts as $debt)
            @php
                $totalUtang = (float) $debt->total_utang;
                $dibayar = (float) $debt->total_dibayar;
                $sisa = (float) $debt->sisa_utang;
                $paidPct = $totalUtang > 0 ? min(100, round(($dibayar / $totalUtang) * 100, 1)) : 0;
            @endphp
            <article class="card debt-card">
                <div class="debt-head">
                    <div style="display:flex;align-items:center;gap:14px;min-width:0;">
                        <div class="debt-avatar">{{ strtoupper(substr($debt->nama_pelanggan, 0, 1)) }}</div>
                        <div style="min-width:0;">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <h2 style="margin:0;font-size:17px;font-weight:800;">{{ $debt->nama_pelanggan }}</h2>
                                <span class="badge badge-warning">
                                    <span class="status-dot"></span>
                                    Belum Lunas
                                </span>
                            </div>
                            <div style="font-size:12.5px;color:var(--text-muted);margin-top:3px;">
                                {{ $debt->items->count() }} catatan belanja
                                @if ($debt->telepon)
                                    &middot; {{ $debt->telepon }}
                                @endif
                                @if ($debt->last_transaction_at)
                                    &middot; Terakhir belanja {{ $debt->last_transaction_at->format('d M Y, H:i') }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                        <div style="text-align:right;">
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);">Sisa Utang</div>
                            <div class="tabular" style="font-size:21px;font-weight:800;color:var(--danger);">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary"
                                onclick="openPayModal('{{ route('debts.pay', $debt) }}', '{{ addslashes($debt->nama_pelanggan) }}', {{ $sisa }})">
                            Bayar / Cicil
                        </button>

                        <form action="{{ route('debts.destroy', $debt) }}" method="POST" id="delDebt-{{ $debt->id }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-soft-danger btn-sm"
                                    onclick="openConfirmModal('Hapus Catatan Utang?', 'Catatan utang atas nama {{ addslashes($debt->nama_pelanggan) }} akan dihapus permanen.', () => document.getElementById('delDebt-{{ $debt->id }}').submit(), true)">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="debt-progress-wrap">
                    <div style="font-size:12.5px;color:var(--text-secondary);">
                        Total belanja diutang: <strong class="tabular">Rp {{ number_format($totalUtang, 0, ',', '.') }}</strong>
                        @if ($dibayar > 0)
                            &middot; Sudah dibayar: <strong class="tabular" style="color:var(--brand-dark);">Rp {{ number_format($dibayar, 0, ',', '.') }}</strong> ({{ $paidPct }}%)
                        @endif
                    </div>
                    <div class="debt-bar-track" title="Terbayar {{ $paidPct }}%">
                        <div class="debt-bar-fill" style="width:{{ $paidPct }}%;"></div>
                    </div>
                </div>

                <div class="debt-subgrid">
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang Belanjaan</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($debt->items as $item)
                                    <tr>
                                        <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">
                                            {{ $item->created_at?->format('d M, H:i') }}
                                            @if ($item->kode_transaksi)
                                                <div class="mono" style="font-size:10.5px;">{{ $item->kode_transaksi }}</div>
                                            @endif
                                        </td>
                                        <td style="font-weight:600;">{{ $item->nama_produk }}</td>
                                        <td class="tabular">{{ $item->jumlah }} {{ $item->satuan }}</td>
                                        <td class="tabular">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                        <td class="tabular" style="font-weight:700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="debt-payments-box">
                        <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:10px;">
                            Riwayat Cicilan ({{ $debt->payments->count() }})
                        </div>
                        @forelse ($debt->payments as $pay)
                            <div style="padding:9px 11px;border-radius:10px;background:#ffffff;border:1px solid var(--border);margin-bottom:8px;">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                                    <span class="tabular" style="font-weight:800;color:var(--brand-dark);font-size:13.5px;">
                                        - Rp {{ number_format($pay->jumlah_bayar, 0, ',', '.') }}
                                    </span>
                                    <span class="badge badge-info">{{ $pay->metode_pembayaran }}</span>
                                </div>
                                <div style="font-size:11.5px;color:var(--text-muted);margin-top:4px;">
                                    {{ $pay->created_at?->format('d M Y, H:i') }} &middot; Sisa Rp {{ number_format($pay->sisa_setelah_bayar, 0, ',', '.') }}
                                </div>
                                @if ($pay->catatan)
                                    <div style="font-size:11.5px;color:var(--text-secondary);margin-top:2px;">{{ $pay->catatan }}</div>
                                @endif
                            </div>
                        @empty
                            <div style="font-size:12.5px;color:var(--text-muted);padding:12px 0;">
                                Belum ada cicilan yang dibayarkan. Klik <strong>Bayar / Cicil</strong> untuk mencatat pelunasan penuh atau sebagian.
                            </div>
                        @endforelse
                    </div>
                </div>
            </article>
        @empty
            <div class="card" style="padding:48px 20px;text-align:center;">
                <div style="font-size:17px;font-weight:800;margin-bottom:6px;">Tidak ada catatan utang aktif</div>
                <div style="font-size:13.5px;color:var(--text-muted);max-width:440px;margin:0 auto 18px;line-height:1.6;">
                    Semua utang pelanggan sudah lunas atau belum ada transaksi kasbon. Pilih metode <strong>Utang (Kasbon)</strong> di Kasir POS saat pelanggan belanja untuk mencatat otomatis di sini.
                </div>
                <a href="{{ route('pos.index') }}" class="btn btn-primary">Buka Kasir POS</a>
            </div>
        @endforelse
    </section>

    {{-- Modal Bayar / Cicil Utang --}}
    <div class="modal-overlay" id="payDebtModal">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Bayar / Cicil Utang</h3>
                <button type="button" class="modal-close" onclick="closePayModal()">&times;</button>
            </div>
            <form id="payDebtForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="padding:12px 14px;border-radius:10px;background:var(--bg-subtle);border:1px solid var(--border);margin-bottom:14px;">
                        <div style="font-size:12px;color:var(--text-muted);">Pelanggan</div>
                        <div id="payCustomerName" style="font-weight:800;font-size:16px;margin-top:2px;">-</div>
                        <div style="font-size:13px;color:var(--text-secondary);margin-top:4px;">
                            Sisa utang saat ini: <strong id="payCurrentRemaining" class="tabular" style="color:var(--danger);">Rp 0</strong>
                        </div>
                    </div>

                    <div style="margin-bottom:12px;">
                        <label class="form-label" for="payAmountInput">Nominal Pembayaran (Rp)</label>
                        <input type="number" name="jumlah_bayar" id="payAmountInput" class="form-control tabular" min="1" step="any" required oninput="updatePayPreview()">
                        <div class="quick-pay-btns">
                            <button type="button" onclick="setPayHalf()">Bayar Setengah (50%)</button>
                            <button type="button" onclick="setPayFull()">Bayar Lunas (100%)</button>
                        </div>
                    </div>

                    <div id="payPreviewBox" style="padding:10px 12px;border-radius:10px;background:#ecfdf5;border:1px solid #a7f3d0;font-size:12.5px;margin-bottom:12px;color:#065f46;font-weight:600;">
                        -
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div>
                            <label class="form-label" for="payMethod">Metode Bayar</label>
                            <select name="metode_pembayaran" id="payMethod" class="form-control">
                                <option value="Tunai">Tunai</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="payNote">Catatan (opsional)</label>
                            <input type="text" name="catatan" id="payNote" class="form-control" placeholder="Cicilan / Lunas">
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-secondary" onclick="closePayModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Tambah Utang Manual --}}
    <div class="modal-overlay" id="addDebtModal">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Tambah Catatan Utang Manual</h3>
                <button type="button" class="modal-close" onclick="closeAddDebtModal()">&times;</button>
            </div>
            <form action="{{ route('debts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                        <div>
                            <label class="form-label" for="manualNama">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" id="manualNama" list="existingDebtorList" class="form-control" placeholder="Contoh: Ibu Sari" required>
                            <datalist id="existingDebtorList">
                                @foreach ($debts as $d)
                                    <option value="{{ $d->nama_pelanggan }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="form-label" for="manualTelp">No. HP (opsional)</label>
                            <input type="text" name="telepon" id="manualTelp" class="form-control" placeholder="08...">
                        </div>
                    </div>

                    <div style="margin-bottom:12px;">
                        <label class="form-label" for="manualProduk">Nama Barang / Belanjaan</label>
                        <input type="text" name="nama_produk" id="manualProduk" class="form-control" placeholder="Contoh: Beras 5kg" required>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:12px;">
                        <div>
                            <label class="form-label" for="manualQty">Jumlah</label>
                            <input type="number" name="jumlah" id="manualQty" class="form-control tabular" min="1" value="1" required>
                        </div>
                        <div>
                            <label class="form-label" for="manualSatuan">Satuan</label>
                            <input type="text" name="satuan" id="manualSatuan" class="form-control" value="pcs" required>
                        </div>
                        <div>
                            <label class="form-label" for="manualHarga">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_jual" id="manualHarga" class="form-control tabular" min="1" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="manualCatatan">Catatan (opsional)</label>
                        <input type="text" name="catatan" id="manualCatatan" class="form-control" placeholder="Keterangan tambahan">
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn btn-secondary" onclick="closeAddDebtModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan ke Catatan Utang</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let activeDebtSisa = 0;

    function formatRpDebt(val) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
    }

    function openPayModal(actionUrl, nama, sisa) {
        activeDebtSisa = parseFloat(sisa || 0);
        document.getElementById('payDebtForm').action = actionUrl;
        document.getElementById('payCustomerName').textContent = nama;
        document.getElementById('payCurrentRemaining').textContent = formatRpDebt(activeDebtSisa);
        const input = document.getElementById('payAmountInput');
        input.max = activeDebtSisa;
        input.value = activeDebtSisa;
        document.getElementById('payNote').value = '';
        updatePayPreview();
        document.getElementById('payDebtModal').classList.add('open');
    }

    function closePayModal() {
        document.getElementById('payDebtModal').classList.remove('open');
    }

    function setPayHalf() {
        document.getElementById('payAmountInput').value = Math.ceil(activeDebtSisa / 2);
        updatePayPreview();
    }

    function setPayFull() {
        document.getElementById('payAmountInput').value = activeDebtSisa;
        updatePayPreview();
    }

    function updatePayPreview() {
        const val = parseFloat(document.getElementById('payAmountInput').value || 0);
        const box = document.getElementById('payPreviewBox');
        if (val <= 0) {
            box.textContent = 'Masukkan nominal pembayaran.';
            box.style.background = '#fef2f2';
            box.style.color = '#991b1b';
            box.style.borderColor = '#fecaca';
            return;
        }
        if (val > activeDebtSisa) {
            box.textContent = 'Nominal melebihi sisa utang (' + formatRpDebt(activeDebtSisa) + ').';
            box.style.background = '#fef2f2';
            box.style.color = '#991b1b';
            box.style.borderColor = '#fecaca';
            return;
        }
        const sisaBaru = Math.max(0, activeDebtSisa - val);
        if (sisaBaru === 0) {
            box.textContent = 'Utang akan LUNAS dan catatan utang ini akan otomatis terhapus.';
            box.style.background = '#ecfdf5';
            box.style.color = '#065f46';
            box.style.borderColor = '#a7f3d0';
        } else {
            box.textContent = 'Pembayaran sebagian — sisa utang akan otomatis terpotong menjadi ' + formatRpDebt(sisaBaru) + '.';
            box.style.background = '#fffbeb';
            box.style.color = '#92400e';
            box.style.borderColor = '#fde68a';
        }
    }

    function openAddDebtModal() {
        document.getElementById('addDebtModal').classList.add('open');
    }

    function closeAddDebtModal() {
        document.getElementById('addDebtModal').classList.remove('open');
    }
</script>
@endpush
