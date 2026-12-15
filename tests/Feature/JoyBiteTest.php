<?php

namespace Tests\Feature;

use App\Http\Middleware\ValidateApiKey;
use App\Models\AlamatPembeli;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Notifikasi;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UlasanProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoyBiteTest extends TestCase
{
    use RefreshDatabase;

    private const API_KEY = 'joybite123';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ValidateApiKey::class);
    }

    private function makeSeller(string $nama = 'Rere Ayu', string $toko = 'Rere Bakery'): Penjual
    {
        $user = User::create([
            'nama' => $nama,
            'email' => strtolower(str_replace(' ', '', $nama)).'@joybite.test',
            'password' => 'password123',
            'no_hp' => '081300000001',
            'role' => 'penjual',
        ]);

        return Penjual::create([
            'id_user' => $user->id_user,
            'nama_toko' => $toko,
            'deskripsi_toko' => 'Kue rumahan.',
            'tanggal_bergabung' => now()->toDateString(),
            'alamat_toko' => 'Jl. Manis No. 1',
        ]);
    }

    private function makeBuyer(): Pembeli
    {
        $user = User::create([
            'nama' => 'Ayu Ningtyas',
            'email' => 'ayu@joybite.test',
            'password' => 'password123',
            'no_hp' => '081400000001',
            'role' => 'pembeli',
        ]);

        return Pembeli::create([
            'id_user' => $user->id_user,
            'tanggal_lahir' => '2000-01-01',
        ]);
    }

    private function makeProduct(Penjual $seller, array $overrides = []): Produk
    {
        return Produk::create(array_merge([
            'id_penjual' => $seller->id_penjual,
            'nama_produk' => 'Strawberry Cheesecake',
            'deskripsi' => 'Cheesecake lembut.',
            'kategori' => 'Kue',
            'harga' => 25000,
            'stok' => 10,
            'status_validasi' => 'disetujui',
        ], $overrides));
    }

    private function makeAddress(Pembeli $buyer, array $overrides = []): AlamatPembeli
    {
        return AlamatPembeli::create(array_merge([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ], $overrides));
    }

    private function makeOrder(Penjual $seller, Pembeli $buyer, AlamatPembeli $alamat, Produk $product): Pesanan
    {
        $order = Pesanan::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_penjual' => $seller->id_penjual,
            'id_alamat' => $alamat->id_alamat,
            'nama_penerima' => $alamat->nama_penerima,
            'no_hp_penerima' => $alamat->no_hp_penerima,
            'label_alamat' => $alamat->label_alamat,
            'alamat_lengkap' => $alamat->alamat_lengkap,
            'total_harga' => $product->harga,
            'status' => 'pending',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $order->id_pesanan,
            'id_produk' => $product->id_produk,
            'jumlah' => 1,
            'harga_saat_transaksi' => $product->harga,
            'subtotal' => $product->harga,
        ]);

        return $order;
    }

    public function test_login_memakai_email_dan_mengembalikan_id_profil(): void
    {
        $seller = $this->makeSeller();

        $response = $this->postJson('/login', [
            'email' => $seller->user->email,
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.role', 'penjual')
            ->assertJsonPath('data.id_penjual', $seller->id_penjual)
            ->assertJsonPath('data.id_pembeli', null);
    }

    public function test_login_ditolak_bila_password_salah(): void
    {
        $seller = $this->makeSeller();

        $this->postJson('/login', [
            'email' => $seller->user->email,
            'password' => 'salah',
        ])->assertOk()->assertJsonPath('status', 'error');
    }

    public function test_penjual_menambah_produk_berstatus_pending(): void
    {
        $seller = $this->makeSeller();

        $this->post('/penjual/dessert_api.php?api_key='.self::API_KEY, [
            'id_penjual' => $seller->id_penjual,
            'nama_produk' => 'Donat Gula',
            'deskripsi' => 'Donat empuk.',
            'kategori' => 'Donat',
            'harga' => 15000,
            'stok' => 20,
        ])->assertOk()->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Donat Gula',
            'status_validasi' => 'pending',
        ]);
    }

    public function test_admin_validasi_produk_dan_membuat_notifikasi(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['status_validasi' => 'pending']);

        $this->post('/admin/validasi.php', [
            'id_produk' => $product->id_produk,
            'status_validasi' => 'ditolak',
            'catatan_admin' => 'Foto tidak sesuai produk.',
        ])->assertRedirect();

        $this->assertSame('ditolak', $product->fresh()->status_validasi);
        $this->assertDatabaseHas('notifikasi', [
            'id_user' => $seller->id_user,
            'judul' => 'Produk ditolak',
        ]);
    }

    public function test_admin_tidak_boleh_menambah_atau_menghapus_produk_lewat_validasi(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller);

        $this->delete('/admin/validasi_api.php?api_key='.self::API_KEY.'&id='.$product->id_produk)
            ->assertStatus(422);

        $this->assertDatabaseHas('produk', ['id_produk' => $product->id_produk]);
    }

    public function test_menu_pembeli_hanya_menampilkan_produk_disetujui_dan_bisa_filter_kategori(): void
    {
        $seller = $this->makeSeller();
        $this->makeProduct($seller, ['nama_produk' => 'Kue Lapis', 'kategori' => 'Kue']);
        $this->makeProduct($seller, ['nama_produk' => 'Roti Sobek', 'kategori' => 'Roti']);
        $this->makeProduct($seller, ['nama_produk' => 'Kue Pending', 'kategori' => 'Kue', 'status_validasi' => 'pending']);

        $response = $this->getJson('/pembeli/produk_api.php?api_key='.self::API_KEY.'&kategori=Kue');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.nama_produk', 'Kue Lapis');
    }

    public function test_pembeli_menambah_keranjang_dan_checkout_membuat_pesanan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, ['harga' => 20000, 'stok' => 5]);

        $alamat = AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ]);

        $this->post('/pembeli/cart_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 2,
        ])->assertOk();

        $this->post('/pembeli/cart_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 1,
        ])->assertOk();

        $this->assertSame(3, (int) Keranjang::first()->jumlah);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $alamat->id_alamat,
            'catatan' => 'Kemas rapi',
        ])->assertOk()->assertJsonPath('status', 'success');

        $order = Pesanan::first();
        $this->assertNotNull($order);
        $this->assertSame($alamat->id_alamat, $order->id_alamat);
        $this->assertSame('pending', $order->status);
        $this->assertEquals(60000, (float) $order->total_harga);
        $this->assertSame(2, $product->fresh()->stok);
        $this->assertSame(0, Keranjang::where('id_pembeli', $buyer->id_pembeli)->count());

        $detail = DetailPesanan::first();
        $this->assertEquals(20000, (float) $detail->harga_saat_transaksi);
        $this->assertEquals(60000, (float) $detail->subtotal);
    }

    public function test_checkout_ditolak_bila_stok_tidak_cukup(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, ['stok' => 1]);

        $alamat = AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ]);

        Keranjang::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 5,
        ]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $alamat->id_alamat,
        ])->assertStatus(422);

        $this->assertSame(0, Pesanan::count());
    }

    public function test_penjual_wajib_mengisi_alasan_penolakan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);
        $alamat = AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ]);

        $order = Pesanan::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_penjual' => $seller->id_penjual,
            'id_alamat' => $alamat->id_alamat,
            'total_harga' => $product->harga,
            'status' => 'pending',
        ]);

        $this->putJson('/penjual/pesanan_api.php?api_key='.self::API_KEY, [
            'id_pesanan' => $order->id_pesanan,
            'id_penjual' => $seller->id_penjual,
            'status' => 'ditolak',
        ])->assertStatus(422);

        $this->putJson('/penjual/pesanan_api.php?api_key='.self::API_KEY, [
            'id_pesanan' => $order->id_pesanan,
            'id_penjual' => $seller->id_penjual,
            'status' => 'ditolak',
            'alasan_penolakan' => 'Stok habis.',
        ])->assertOk();

        $this->assertSame('ditolak', $order->fresh()->status);
        $this->assertSame('Stok habis.', $order->fresh()->alasan_penolakan);
    }

    public function test_penjual_tidak_boleh_menghapus_pesanan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $alamat = AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ]);

        $order = Pesanan::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_penjual' => $seller->id_penjual,
            'id_alamat' => $alamat->id_alamat,
            'total_harga' => 25000,
            'status' => 'pending',
        ]);

        $this->delete('/penjual/pesanan_api.php?api_key='.self::API_KEY.'&id='.$order->id_pesanan)
            ->assertStatus(422);

        $this->assertDatabaseHas('pesanan', ['id_pesanan' => $order->id_pesanan]);
    }

    public function test_ulasan_memperbarui_rating_toko_penjual(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);

        $this->postJson('/pembeli/ulasan_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'rating' => 4,
            'komentar' => 'Enak!',
        ])->assertOk()->assertJsonPath('status', 'success');

        $this->assertEquals(4.0, (float) $seller->fresh()->rating_toko);
    }

    public function test_pembeli_melihat_pesanan_dengan_alasan_penolakan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $alamat = AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Melati No. 1',
            'is_utama' => true,
        ]);

        Pesanan::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_penjual' => $seller->id_penjual,
            'id_alamat' => $alamat->id_alamat,
            'total_harga' => 25000,
            'status' => 'ditolak',
            'alasan_penolakan' => 'Stok habis.',
        ]);

        $this->getJson('/pembeli/pesanan_api.php?api_key='.self::API_KEY.'&id_pembeli='.$buyer->id_pembeli)
            ->assertOk()
            ->assertJsonPath('data.0.alasan_penolakan', 'Stok habis.');
    }

    public function test_notifikasi_penjual_dapat_ditandai_dibaca(): void
    {
        $seller = $this->makeSeller();

        Notifikasi::create([
            'id_user' => $seller->id_user,
            'judul' => 'Produk perlu revisi',
            'pesan' => 'Perbaiki foto produk.',
        ]);

        $this->postJson('/penjual/notifikasi_api.php?api_key='.self::API_KEY, [
            'id_user' => $seller->id_user,
        ])->assertOk();

        $this->assertSame(0, Notifikasi::where('dibaca', false)->count());
    }

    public function test_penjual_tidak_bisa_hapus_produk_yang_sudah_dipesan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);
        $alamat = $this->makeAddress($buyer);
        $order = $this->makeOrder($seller, $buyer, $alamat, $product);

        $this->delete('/penjual/dessert_api.php?api_key='.self::API_KEY.'&id_produk='.$product->id_produk.'&id_penjual='.$seller->id_penjual)
            ->assertStatus(422);

        $this->assertDatabaseHas('produk', ['id_produk' => $product->id_produk]);
        $this->assertDatabaseHas('detail_pesanan', ['id_pesanan' => $order->id_pesanan]);
    }

    public function test_admin_tidak_bisa_hapus_user_yang_punya_pesanan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);
        $alamat = $this->makeAddress($buyer);
        $this->makeOrder($seller, $buyer, $alamat, $product);

        $this->get('/admin/user_admin.php?delete_id='.$buyer->id_user)
            ->assertRedirect()
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('users', ['id_user' => $buyer->id_user]);

        $this->get('/admin/user_admin.php');

        $this->followingRedirects()
            ->get('/admin/user_admin.php?delete_id='.$buyer->id_user)
            ->assertSee('tidak dapat dihapus karena memiliki riwayat pesanan', false);
    }

    public function test_rating_toko_dihitung_ulang_setelah_pembeli_dihapus(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);

        UlasanProduk::create([
            'id_produk' => $product->id_produk,
            'id_pembeli' => $buyer->id_pembeli,
            'rating' => 5,
            'komentar' => 'Mantap.',
        ]);

        $this->assertEquals(5.0, (float) $seller->fresh()->rating_toko);

        $this->get('/admin/user_admin.php?delete_id='.$buyer->id_user)->assertRedirect();

        $this->assertDatabaseMissing('users', ['id_user' => $buyer->id_user]);
        $this->assertEquals(0.0, (float) $seller->fresh()->rating_toko);
    }

    public function test_alamat_pengiriman_pesanan_tetap_tersimpan_setelah_alamat_dihapus(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, ['harga' => 20000]);
        $alamat = $this->makeAddress($buyer, ['alamat_lengkap' => 'Jl. Melati No. 7']);

        Keranjang::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 1,
        ]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $alamat->id_alamat,
        ])->assertOk();

        AlamatPembeli::where('id_alamat', $alamat->id_alamat)->delete();

        $this->getJson('/pembeli/pesanan_api.php?api_key='.self::API_KEY.'&id_pembeli='.$buyer->id_pembeli)
            ->assertOk()
            ->assertJsonPath('data.0.alamat.alamat_lengkap', 'Jl. Melati No. 7')
            ->assertJsonPath('data.0.alamat.nama_penerima', 'Ayu');
    }

    public function test_ulasan_ganda_untuk_produk_yang_sama_ditolak(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);

        $payload = [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'rating' => 5,
            'komentar' => 'Enak.',
        ];

        $this->postJson('/pembeli/ulasan_api.php?api_key='.self::API_KEY, $payload)->assertOk();
        $this->postJson('/pembeli/ulasan_api.php?api_key='.self::API_KEY, $payload)->assertStatus(422);

        $this->assertSame(1, UlasanProduk::count());
    }

    public function test_rating_ulasan_di_luar_1_sampai_5_ditolak(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);

        $this->postJson('/pembeli/ulasan_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'rating' => 99,
            'komentar' => 'Ngawur.',
        ])->assertStatus(422);

        $this->assertSame(0, UlasanProduk::count());
    }

    public function test_alamat_baru_disimpan_pada_kolom_label_alamat(): void
    {
        $buyer = $this->makeBuyer();

        $this->postJson('/pembeli/alamat_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Kantor',
            'nama_penerima' => 'Ayu',
            'no_hp_penerima' => '081400000001',
            'alamat_lengkap' => 'Jl. Kenanga No. 2',
            'is_utama' => true,
        ])->assertOk();

        $this->assertDatabaseHas('alamat_pembeli', [
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Kantor',
        ]);
    }
}
