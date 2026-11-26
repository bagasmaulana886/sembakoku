<?php

namespace Tests\Feature;

use App\Models\CustomerDebt;
use App\Models\DebtItem;
use App\Models\DebtPayment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SembakoKuTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/products')->assertRedirect(route('login'));
        $this->get('/pos')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_dashboard_and_manage_products(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Toko');

        $response = $this->actingAs($user)->post(route('products.store'), [
            'kode_produk' => 'SMB-TEST-01',
            'nama_produk' => 'Beras Ramos 5kg',
            'kategori' => 'Beras',
            'stok' => 15,
            'stok_minimum' => 5,
            'satuan' => 'karung',
            'harga_beli' => 60000,
            'harga_jual' => 68000,
            'deskripsi' => 'Beras pulen kualitas super',
        ]);

        $response->assertRedirect(route('products.index'));

        $product = Product::where('kode_produk', 'SMB-TEST-01')->firstOrFail();
        $this->assertEquals(15, $product->stok);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'tipe' => 'masuk',
            'perubahan' => 15,
            'stok_sesudah' => 15,
        ]);

        // Restock +10
        $this->actingAs($user)
            ->post(route('products.restock', $product), [
                'tipe' => 'masuk',
                'jumlah' => 10,
                'keterangan' => 'Kiriman agen',
            ])
            ->assertRedirect();

        $this->assertEquals(25, $product->fresh()->stok);

        // Product detail & CSV export
        $this->actingAs($user)->get(route('products.show', $product))->assertOk()->assertSee('Kiriman agen');
        $this->actingAs($user)->get(route('products.export'))->assertOk();
    }

    public function test_pos_checkout_creates_sales_updates_stock_and_renders_receipt(): void
    {
        $user = User::factory()->create();

        $p1 = Product::create([
            'kode_produk' => 'BRS-01',
            'nama_produk' => 'Minyak Goreng 2L',
            'kategori' => 'Minyak',
            'stok' => 10,
            'stok_minimum' => 3,
            'satuan' => 'botol',
            'harga_beli' => 30000,
            'harga_jual' => 35000,
        ]);

        $p2 = Product::create([
            'kode_produk' => 'GUL-01',
            'nama_produk' => 'Gula Pasir 1kg',
            'kategori' => 'Gula',
            'stok' => 8,
            'stok_minimum' => 3,
            'satuan' => 'kg',
            'harga_beli' => 14000,
            'harga_jual' => 17000,
        ]);

        $response = $this->actingAs($user)->post(route('pos.checkout'), [
            'items' => [
                ['product_id' => $p1->id, 'jumlah' => 2],
                ['product_id' => $p2->id, 'jumlah' => 3],
            ],
            'metode_pembayaran' => 'Tunai',
            'pelanggan' => 'Ibu Sari',
            'uang_bayar' => 150000,
        ]);

        $response->assertRedirect();
        $this->assertEquals(8, $p1->fresh()->stok);
        $this->assertEquals(2, $p1->fresh()->jumlah_terjual);
        $this->assertEquals(5, $p2->fresh()->stok);
        $this->assertEquals(3, $p2->fresh()->jumlah_terjual);

        $sale = Sale::where('product_id', $p1->id)->firstOrFail();
        $this->assertNotNull($sale->kode_transaksi);
        $this->assertEquals(70000, (float) $sale->total);
        $this->assertEquals(10000, (float) $sale->laba);

        // Receipt page works
        $this->actingAs($user)
            ->get(route('sales.receipt', ['kode' => $sale->kode_transaksi, 'bayar' => 150000]))
            ->assertOk()
            ->assertSee($sale->kode_transaksi)
            ->assertSee('Ibu Sari')
            ->assertSee('Minyak Goreng 2L');

        // Sales history & export
        $this->actingAs($user)->get(route('sales.index'))->assertOk()->assertSee($sale->kode_transaksi);
        $this->actingAs($user)->get(route('sales.export'))->assertOk();
    }

    public function test_pos_rejects_quantity_exceeding_stock(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'kode_produk' => 'TLR-01',
            'nama_produk' => 'Telur Ayam',
            'kategori' => 'Telur',
            'stok' => 2,
            'stok_minimum' => 5,
            'satuan' => 'kg',
            'harga_beli' => 24000,
            'harga_jual' => 28000,
        ]);

        $this->actingAs($user)
            ->post(route('pos.checkout'), [
                'items' => [
                    ['product_id' => $product->id, 'jumlah' => 5],
                ],
                'metode_pembayaran' => 'Tunai',
                'uang_bayar' => 200000,
            ])
            ->assertSessionHasErrors('items');

        $this->assertEquals(2, $product->fresh()->stok);
        $this->assertEquals(0, StockMovement::count());
    }

    public function test_login_quick_sell_edit_delete_and_profile_update_work(): void
    {
        $user = User::factory()->create([
            'email' => 'kasir@sembakoku.test',
            'password' => bcrypt('rahasia123'),
        ]);

        // Login page & authentication
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Panel');
        $this->post(route('login.process'), [
            'email' => 'kasir@sembakoku.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $product = Product::create([
            'kode_produk' => 'MIE-01',
            'nama_produk' => 'Indomie Goreng',
            'kategori' => 'Mie Instan',
            'stok' => 10,
            'stok_minimum' => 3,
            'satuan' => 'pcs',
            'harga_beli' => 2500,
            'harga_jual' => 3200,
        ]);

        // Quick sell from products table
        $this->actingAs($user)
            ->post(route('products.sell', $product), ['jumlah' => 2])
            ->assertRedirect();

        $this->assertEquals(8, $product->fresh()->stok);
        $this->assertEquals(2, $product->fresh()->jumlah_terjual);

        // Edit product
        $this->actingAs($user)->get(route('products.edit', $product))->assertOk();
        $this->actingAs($user)
            ->put(route('products.update', $product), [
                'kode_produk' => 'MIE-01',
                'nama_produk' => 'Indomie Goreng Spesial',
                'kategori' => 'Mie Instan',
                'stok' => 12,
                'stok_minimum' => 4,
                'satuan' => 'pcs',
                'harga_beli' => 2600,
                'harga_jual' => 3500,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertEquals('Indomie Goreng Spesial', $product->fresh()->nama_produk);

        // Profile page & update
        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Admin Toko Baru',
                'email' => 'kasir@sembakoku.test',
            ])
            ->assertRedirect();

        $this->assertEquals('Admin Toko Baru', $user->fresh()->name);

        // Delete product
        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_debt_recording_merges_by_customer_name_handles_partial_payment_and_deletes_when_paid_off(): void
    {
        $user = User::factory()->create();

        $beras = Product::create([
            'kode_produk' => 'BRS-U1',
            'nama_produk' => 'Beras Pandan 5kg',
            'kategori' => 'Beras',
            'stok' => 20,
            'stok_minimum' => 5,
            'satuan' => 'karung',
            'harga_beli' => 55000,
            'harga_jual' => 65000,
        ]);

        $gula = Product::create([
            'kode_produk' => 'GUL-U1',
            'nama_produk' => 'Gula Pasir 1kg',
            'kategori' => 'Gula',
            'stok' => 20,
            'stok_minimum' => 5,
            'satuan' => 'kg',
            'harga_beli' => 14000,
            'harga_jual' => 17500,
        ]);

        // 1. Pertama kali Ibu Sari belanja utang: Beras 1 karung = 65.000
        $this->actingAs($user)->post(route('pos.checkout'), [
            'items' => [
                ['product_id' => $beras->id, 'jumlah' => 1],
            ],
            'metode_pembayaran' => 'Utang',
            'pelanggan' => 'Ibu Sari',
        ])->assertRedirect();

        $debt = CustomerDebt::where('nama_pelanggan', 'Ibu Sari')->firstOrFail();
        $this->assertEquals(65000, (float) $debt->total_utang);
        $this->assertEquals(65000, (float) $debt->sisa_utang);
        $this->assertDatabaseHas('debt_items', [
            'customer_debt_id' => $debt->id,
            'nama_produk' => 'Beras Pandan 5kg',
            'jumlah' => 1,
            'subtotal' => 65000,
        ]);

        // 2. Belanja utang lagi atas nama "ibu sari" (beda huruf besar/kecil) -> otomatis gabung ke catatan Ibu Sari!
        $this->actingAs($user)->post(route('pos.checkout'), [
            'items' => [
                ['product_id' => $gula->id, 'jumlah' => 2],
            ],
            'metode_pembayaran' => 'Utang',
            'pelanggan' => 'ibu sari',
        ])->assertRedirect();

        $this->assertEquals(1, CustomerDebt::count());
        $debt->refresh();
        $this->assertEquals(100000, (float) $debt->total_utang);
        $this->assertEquals(100000, (float) $debt->sisa_utang);
        $this->assertEquals(2, $debt->items()->count());

        // 3. Bayar setengah (50.000) -> sisa otomatis kepotong jadi 50.000
        $this->actingAs($user)->post(route('debts.pay', $debt), [
            'jumlah_bayar' => 50000,
            'metode_pembayaran' => 'Tunai',
            'catatan' => 'Cicilan pertama setengah',
        ])->assertRedirect();

        $debt->refresh();
        $this->assertEquals(50000, (float) $debt->total_dibayar);
        $this->assertEquals(50000, (float) $debt->sisa_utang);
        $this->assertEquals(1, $debt->payments()->count());

        // Halaman catatan utang dapat dibuka & menampilkan nama pelanggan dan barangnya
        $this->actingAs($user)->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Ibu Sari')
            ->assertSee('Beras Pandan 5kg')
            ->assertSee('Gula Pasir 1kg');

        // 4. Bayar sisa 50.000 (Lunas) -> catatan utang otomatis hilang/terhapus!
        $this->actingAs($user)->post(route('debts.pay', $debt), [
            'jumlah_bayar' => 50000,
            'metode_pembayaran' => 'Tunai',
            'catatan' => 'Pelunasan',
        ])->assertRedirect();

        $this->assertEquals(0, CustomerDebt::count());
        $this->assertEquals(0, DebtItem::count());
        $this->assertEquals(0, DebtPayment::count());
    }
}
