<?php

namespace App\Http\Controllers;

use App\Models\CustomerDebt;
use App\Models\DebtItem;
use App\Models\DebtPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomerDebt::with(['items', 'payments.user']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%")
                    ->orWhereHas('items', fn ($iq) => $iq->where('nama_produk', 'like', "%{$search}%"));
            });
        }

        $debts = $query->orderByDesc('last_transaction_at')
            ->orderByDesc('updated_at')
            ->get();

        $allDebts = CustomerDebt::withCount('items')->get();
        $summary = [
            'total_pelanggan' => $allDebts->count(),
            'total_sisa_utang' => (float) $allDebts->sum('sisa_utang'),
            'total_terbayar' => (float) $allDebts->sum('total_dibayar'),
            'total_item' => (int) $allDebts->sum('items_count'),
        ];

        return view('debts.index', compact('debts', 'summary'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_jual' => ['required', 'numeric', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $rawName = trim(preg_replace('/\s+/', ' ', $data['nama_pelanggan']) ?? $data['nama_pelanggan']);
        $namaKey = CustomerDebt::normalizeNameKey($rawName);
        $subtotal = (int) $data['jumlah'] * (float) $data['harga_jual'];

        DB::transaction(function () use ($data, $rawName, $namaKey, $subtotal) {
            $debt = CustomerDebt::where('nama_key', $namaKey)->lockForUpdate()->first();

            if ($debt) {
                $debt->update([
                    'total_utang' => (float) $debt->total_utang + $subtotal,
                    'sisa_utang' => (float) $debt->sisa_utang + $subtotal,
                    'telepon' => ($data['telepon'] ?? null) ?: $debt->telepon,
                    'catatan' => ($data['catatan'] ?? null) ?: $debt->catatan,
                    'last_transaction_at' => now(),
                ]);
            } else {
                $debt = CustomerDebt::create([
                    'nama_pelanggan' => $rawName,
                    'nama_key' => $namaKey,
                    'telepon' => $data['telepon'] ?? null,
                    'total_utang' => $subtotal,
                    'total_dibayar' => 0,
                    'sisa_utang' => $subtotal,
                    'catatan' => $data['catatan'] ?? null,
                    'last_transaction_at' => now(),
                ]);
            }

            DebtItem::create([
                'customer_debt_id' => $debt->id,
                'kode_transaksi' => 'MANUAL-' . now()->format('Ymd-His'),
                'nama_produk' => $data['nama_produk'],
                'satuan' => ($data['satuan'] ?? null) ?: 'pcs',
                'jumlah' => (int) $data['jumlah'],
                'harga_jual' => (float) $data['harga_jual'],
                'subtotal' => $subtotal,
            ]);
        });

        return back()->with('success', "Catatan utang untuk {$rawName} berhasil ditambahkan!");
    }

    public function pay(Request $request, CustomerDebt $debt)
    {
        $data = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'QRIS', 'Transfer Bank'])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $jumlahBayar = (float) $data['jumlah_bayar'];
        $nama = $debt->nama_pelanggan;
        $lunas = false;
        $sisaSetelah = 0.0;

        DB::transaction(function () use ($debt, $jumlahBayar, $data, &$lunas, &$sisaSetelah) {
            $locked = CustomerDebt::whereKey($debt->id)->lockForUpdate()->firstOrFail();
            $sisaSaatIni = (float) $locked->sisa_utang;

            if ($jumlahBayar > $sisaSaatIni) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Nominal bayar melebihi sisa utang (Rp ' . number_format($sisaSaatIni, 0, ',', '.') . ').',
                ]);
            }

            $sisaSetelah = max(0.0, round($sisaSaatIni - $jumlahBayar, 2));

            if ($sisaSetelah <= 0.0) {
                $lunas = true;
                $locked->delete();
                return;
            }

            $locked->update([
                'total_dibayar' => (float) $locked->total_dibayar + $jumlahBayar,
                'sisa_utang' => $sisaSetelah,
            ]);

            DebtPayment::create([
                'customer_debt_id' => $locked->id,
                'user_id' => Auth::id(),
                'jumlah_bayar' => $jumlahBayar,
                'sisa_setelah_bayar' => $sisaSetelah,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'catatan' => ($data['catatan'] ?? null) ?: 'Pembayaran cicilan utang',
            ]);
        });

        if ($lunas) {
            return back()->with('success', "Utang atas nama {$nama} sudah LUNAS dan catatannya telah dihapus!");
        }

        return back()->with(
            'success',
            "Pembayaran Rp " . number_format($jumlahBayar, 0, ',', '.') . " untuk {$nama} dicatat. Sisa utang: Rp " . number_format($sisaSetelah, 0, ',', '.') . '.'
        );
    }

    public function destroy(CustomerDebt $debt)
    {
        $nama = $debt->nama_pelanggan;
        $debt->delete();

        return back()->with('success', "Catatan utang atas nama {$nama} dihapus.");
    }
}
