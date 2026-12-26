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
use App\Models\Promo;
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

    private function makeBuyer(string $email = 'ayu@joybite.test'): Pembeli
    {
        $user = User::create([
            'nama' => 'Ayu Ningtyas',
            'email' => $email,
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

    private function makePromo(Penjual $seller, Produk $product, array $overrides = []): Promo
    {
        return Promo::create(array_merge([
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'kode' => 'HEMAT'.$seller->id_penjual,
            'diskon' => 5,
            'berlaku_sampai' => today()->addDays(5)->toDateString(),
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

    public function test_penjual_mengedit_produk_mengembalikan_status_ke_pending(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, [
            'status_validasi' => 'disetujui',
            'catatan_admin' => 'Catatan lama',
        ]);

        $this->put('/penjual/dessert_api.php?api_key='.self::API_KEY, [
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'nama_produk' => 'Strawberry Cheesecake Baru',
            'deskripsi' => 'Resep diperbarui.',
            'kategori' => 'Kue',
            'harga' => 30000,
            'stok' => 4,
        ])->assertOk()->assertJsonPath('status', 'success');

        $product->refresh();

        $this->assertSame('pending', $product->status_validasi);
        $this->assertNull($product->catatan_admin);
        $this->assertSame(30000.0, (float) $product->harga);
    }

    public function test_penjual_mengedit_produk_lewat_method_spoofing_post(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['status_validasi' => 'disetujui']);

        $this->post('/penjual/dessert_api.php?api_key='.self::API_KEY, [
            '_method' => 'PUT',
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'nama_produk' => 'Donat Baru',
            'deskripsi' => 'Donat empuk.',
            'kategori' => 'Donat',
            'harga' => 18000,
            'stok' => 7,
        ])->assertOk()->assertJsonPath('status', 'success');

        $product->refresh();

        $this->assertSame('Donat Baru', $product->nama_produk);
        $this->assertSame('pending', $product->status_validasi);
    }

    public function test_admin_validasi_produk_dan_membuat_notifikasi(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['status_validasi' => 'pending']);
        $admin = User::create([
            'nama' => 'Admin JoyBite',
            'email' => 'admin@joybite.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->withSession(['id_user' => $admin->id_user, 'role' => 'admin'])
            ->post('/admin/validasi.php', [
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

    public function test_admin_dapat_mencari_produk_dan_melihat_produk_dikelompokkan_per_toko(): void
    {
        $rere = $this->makeSeller('Rere Ayu', 'Rere Bakery');
        $other = $this->makeSeller('Maya Sari', 'Maya Bakery');
        $this->makeProduct($rere, ['nama_produk' => 'Roti Coklat', 'status_validasi' => 'pending']);
        $this->makeProduct($rere, ['nama_produk' => 'Donat Keju', 'status_validasi' => 'pending']);
        $this->makeProduct($other, ['nama_produk' => 'Muffin Pisang', 'status_validasi' => 'pending']);
        $admin = User::create([
            'nama' => 'Admin JoyBite',
            'email' => 'admin@joybite.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->withSession(['id_user' => $admin->id_user, 'role' => 'admin'])
            ->get('/admin/validasi.php?q=Rere');

        $response->assertOk()
            ->assertSee('Rere Bakery')
            ->assertSee('Roti Coklat')
            ->assertSee('Donat Keju')
            ->assertSee('Setujui semua di toko ini (2)')
            ->assertDontSee('Maya Bakery')
            ->assertDontSee('Muffin Pisang')
            ->assertViewHas('productGroups', function ($productGroups): bool {
                return $productGroups->count() === 1
                    && $productGroups->first()->count() === 2;
            });
    }

    public function test_admin_dapat_menyetujui_produk_menunggu_dari_satu_toko_saja(): void
    {
        $seller = $this->makeSeller();
        $otherSeller = $this->makeSeller('Maya Sari', 'Maya Bakery');
        $pending = $this->makeProduct($seller, [
            'nama_produk' => 'Roti Pending',
            'status_validasi' => 'pending',
            'catatan_admin' => 'Catatan lama',
        ]);
        $revision = $this->makeProduct($seller, [
            'nama_produk' => 'Donat Revisi',
            'status_validasi' => 'revisi',
            'catatan_admin' => 'Mohon perbaiki foto.',
        ]);
        $rejected = $this->makeProduct($seller, [
            'nama_produk' => 'Kue Ditolak',
            'status_validasi' => 'ditolak',
        ]);
        $approved = $this->makeProduct($seller, [
            'nama_produk' => 'Roti Sudah Setuju',
            'status_validasi' => 'disetujui',
        ]);
        $otherStorePending = $this->makeProduct($otherSeller, [
            'nama_produk' => 'Muffin Toko Lain',
            'status_validasi' => 'pending',
        ]);
        $admin = User::create([
            'nama' => 'Admin JoyBite',
            'email' => 'admin@joybite.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->withSession(['id_user' => $admin->id_user, 'role' => 'admin'])
            ->post(route('admin.validasi.approve-store'), [
                'id_penjual' => $seller->id_penjual,
            ])
            ->assertRedirect()
            ->assertSessionHas('status', '2 produk dari toko ini berhasil disetujui.');

        $this->assertSame('disetujui', $pending->fresh()->status_validasi);
        $this->assertNull($pending->fresh()->catatan_admin);
        $this->assertSame('disetujui', $revision->fresh()->status_validasi);
        $this->assertNull($revision->fresh()->catatan_admin);
        $this->assertSame('ditolak', $rejected->fresh()->status_validasi);
        $this->assertSame('disetujui', $approved->fresh()->status_validasi);
        $this->assertSame('pending', $otherStorePending->fresh()->status_validasi);
        $this->assertDatabaseCount('notifikasi', 2);
        $this->assertDatabaseHas('notifikasi', [
            'id_user' => $seller->id_user,
            'judul' => 'Produk disetujui',
            'pesan' => 'Produk "Roti Pending" sudah tampil di etalase.',
        ]);
        $this->assertDatabaseHas('notifikasi', [
            'id_user' => $seller->id_user,
            'judul' => 'Produk disetujui',
            'pesan' => 'Produk "Donat Revisi" sudah tampil di etalase.',
        ]);
    }

    public function test_bulk_approval_menolak_pengguna_tanpa_sesi_admin(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['status_validasi' => 'pending']);

        $this->post(route('admin.validasi.approve-store'), [
            'id_penjual' => $seller->id_penjual,
        ])
            ->assertRedirect(route('login'));

        $this->assertSame('pending', $product->fresh()->status_validasi);
        $this->assertDatabaseCount('notifikasi', 0);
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

    public function test_menu_menampilkan_semua_produk_dengan_url_gambar_untuk_kartu(): void
    {
        $seller = $this->makeSeller();
        $imageUrl = 'https://cdn.example.test/images/roti-sobek-pandan.jpg';
        $this->makeProduct($seller, [
            'nama_produk' => 'Roti Sobek Pandan',
            'gambar' => $imageUrl,
        ]);

        $this->getJson('/pembeli/produk_api.php?api_key='.self::API_KEY.'&kategori=all')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.nama_produk', 'Roti Sobek Pandan')
            ->assertJsonPath('0.gambar_url', $imageUrl);
    }

    public function test_cart_api_mengembalikan_url_gambar_produk(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $imageUrl = 'https://cdn.example.test/images/roti-sobek-pandan.jpg';
        $product = $this->makeProduct($seller, ['gambar' => $imageUrl]);

        Keranjang::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 1,
        ]);

        $this->getJson('/pembeli/cart_api.php?api_key='.self::API_KEY.'&id_pembeli='.$buyer->id_pembeli)
            ->assertOk()
            ->assertJsonPath('0.gambar_url', $imageUrl);
    }

    public function test_seller_product_list_mengembalikan_url_gambar_produk(): void
    {
        $seller = $this->makeSeller();
        $imageUrl = 'https://cdn.example.test/images/roti-sobek-pandan.jpg';
        $this->makeProduct($seller, ['gambar' => $imageUrl]);

        $this->getJson('/penjual/dessert_api.php?api_key='.self::API_KEY.'&id_penjual='.$seller->id_penjual)
            ->assertOk()
            ->assertJsonPath('data.0.gambar_url', $imageUrl);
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

    public function test_pembeli_dapat_mengubah_alamat_miliknya(): void
    {
        $buyer = $this->makeBuyer();
        $address = $this->makeAddress($buyer);

        $this->putJson('/pembeli/alamat_api.php?api_key='.self::API_KEY, [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Kantor',
            'nama_penerima' => 'Ayu Ningtyas',
            'no_hp_penerima' => '081400000002',
            'alamat_lengkap' => 'Jl. Kenanga No. 2',
            'is_utama' => true,
        ])->assertOk()->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('alamat_pembeli', [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Kantor',
            'alamat_lengkap' => 'Jl. Kenanga No. 2',
            'is_utama' => true,
        ]);
    }

    public function test_pembeli_tidak_dapat_mengubah_alamat_milik_pembeli_lain(): void
    {
        $owner = $this->makeBuyer();
        $otherBuyer = $this->makeBuyer('pembeli-lain@joybite.test');
        $address = $this->makeAddress($owner);

        $this->putJson('/pembeli/alamat_api.php?api_key='.self::API_KEY, [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $otherBuyer->id_pembeli,
            'label_alamat' => 'Alamat Diubah',
            'nama_penerima' => 'Pembeli Lain',
            'no_hp_penerima' => '081400000003',
            'alamat_lengkap' => 'Jl. Salah No. 1',
            'is_utama' => false,
        ])->assertNotFound();

        $this->assertDatabaseHas('alamat_pembeli', [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $owner->id_pembeli,
            'alamat_lengkap' => 'Jl. Melati No. 1',
        ]);
    }

    public function test_pembeli_dapat_menghapus_alamat_miliknya(): void
    {
        $buyer = $this->makeBuyer();
        $address = $this->makeAddress($buyer);

        $this->deleteJson('/pembeli/alamat_api.php?api_key='.self::API_KEY, [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $buyer->id_pembeli,
        ])->assertOk()->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('alamat_pembeli', [
            'id_alamat' => $address->id_alamat,
        ]);
    }

    public function test_pembeli_tidak_dapat_menghapus_alamat_milik_pembeli_lain(): void
    {
        $owner = $this->makeBuyer();
        $otherBuyer = $this->makeBuyer('pembeli-lain@joybite.test');
        $address = $this->makeAddress($owner);

        $this->deleteJson('/pembeli/alamat_api.php?api_key='.self::API_KEY, [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $otherBuyer->id_pembeli,
        ])->assertNotFound();

        $this->assertDatabaseHas('alamat_pembeli', [
            'id_alamat' => $address->id_alamat,
            'id_pembeli' => $owner->id_pembeli,
        ]);
    }

    public function test_halaman_promo_menampilkan_promo_produk_yang_tersedia(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['nama_produk' => 'Roti Promo']);
        $this->makePromo($seller, $product, ['kode' => 'ROTI5']);

        $this->get('/pembeli/promo')
            ->assertOk()
            ->assertSee('ROTI5')
            ->assertSee('Roti Promo')
            ->assertSee('Diskon 5%')
            ->assertSee('promo-image-placeholder')
            ->assertDontSee('cromboloni.jpg');
    }

    public function test_menu_menampilkan_banner_promo_aktif_dan_tautan_ke_halaman_promo(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller);
        $this->makePromo($seller, $product, ['kode' => 'ROTI5']);

        $this->get('/pembeli/menu')
            ->assertOk()
            ->assertSee('Diskon 5% di Rere Bakery')
            ->assertSee('ROTI5')
            ->assertSee(route('pembeli.promo'))
            ->assertSee('sidebar-promo-image-placeholder');
    }

    public function test_menu_menampilkan_url_gambar_produk_promo_dari_database(): void
    {
        $seller = $this->makeSeller();
        $imageUrl = 'https://cdn.example.test/images/roti-sobek-pandan.jpg';
        $product = $this->makeProduct($seller, ['gambar' => $imageUrl]);
        $this->makePromo($seller, $product);

        $this->get('/pembeli/menu')
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertDontSee('/images/https://');
    }

    public function test_halaman_promo_menampilkan_url_gambar_produk_dari_database(): void
    {
        $seller = $this->makeSeller();
        $imageUrl = 'https://cdn.example.test/images/roti-sobek-pandan.jpg';
        $product = $this->makeProduct($seller, ['gambar' => $imageUrl]);
        $this->makePromo($seller, $product);

        $this->get('/pembeli/promo')
            ->assertOk()
            ->assertSee($imageUrl)
            ->assertDontSee('/images/https://');
    }

    public function test_halaman_promo_tetap_menggunakan_asset_lokal_untuk_nama_file_gambar(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['gambar' => 'roti-sobek-pandan.jpg']);
        $this->makePromo($seller, $product);

        $this->get('/pembeli/promo')
            ->assertOk()
            ->assertSee('/images/roti-sobek-pandan.jpg');
    }

    public function test_checkout_menerapkan_promo_persen_hanya_ke_produk_dan_toko_yang_dipilih(): void
    {
        $seller = $this->makeSeller();
        $otherSeller = $this->makeSeller('Dina Kue', 'Dina Bakery');
        $buyer = $this->makeBuyer();
        $promoProduct = $this->makeProduct($seller, ['harga' => 20000]);
        $otherStoreProduct = $this->makeProduct($seller, ['nama_produk' => 'Roti Tanpa Promo', 'harga' => 10000]);
        $secondSellerProduct = $this->makeProduct($otherSeller, ['nama_produk' => 'Donat Toko Lain', 'harga' => 30000]);
        $promo = $this->makePromo($seller, $promoProduct, ['kode' => 'HEMAT5']);
        $address = $this->makeAddress($buyer);

        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $promoProduct->id_produk, 'jumlah' => 2]);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $otherStoreProduct->id_produk, 'jumlah' => 1]);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $secondSellerProduct->id_produk, 'jumlah' => 1]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $address->id_alamat,
            'promos' => [$seller->id_penjual => $promo->id_promo],
        ])->assertOk()->assertJsonPath('status', 'success');

        $sellerOrder = Pesanan::where('id_penjual', $seller->id_penjual)->firstOrFail();
        $otherSellerOrder = Pesanan::where('id_penjual', $otherSeller->id_penjual)->firstOrFail();

        $this->assertSame(48000.0, (float) $sellerOrder->total_harga);
        $this->assertSame('HEMAT5', $sellerOrder->kode_promo);
        $this->assertSame(2000.0, (float) $sellerOrder->diskon_promo);
        $this->assertSame(30000.0, (float) $otherSellerOrder->total_harga);
        $this->assertNull($otherSellerOrder->kode_promo);
    }

    public function test_api_promo_hanya_mengembalikan_promo_aktif_untuk_produk_di_keranjang(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $cartProduct = $this->makeProduct($seller, ['nama_produk' => 'Roti Pilihan']);
        $otherProduct = $this->makeProduct($seller, ['nama_produk' => 'Kue Lain']);
        $availablePromo = $this->makePromo($seller, $cartProduct, ['kode' => 'ROTI5']);
        $this->makePromo($seller, $otherProduct, ['kode' => 'KUE5']);
        $this->makePromo($seller, $cartProduct, [
            'kode' => 'KEDALUWARSA',
            'berlaku_sampai' => today()->subDay()->toDateString(),
        ]);

        Keranjang::create([
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $cartProduct->id_produk,
            'jumlah' => 2,
        ]);

        $this->getJson('/pembeli/promo_api.php?api_key='.self::API_KEY.'&id_pembeli='.$buyer->id_pembeli)
            ->assertOk()
            ->assertJsonCount(1, '0.promos')
            ->assertJsonPath('0.promos.0.id_promo', $availablePromo->id_promo)
            ->assertJsonPath('0.promos.0.perkiraan_potongan', 2500);
    }

    public function test_checkout_menolak_promo_toko_lain_dan_tidak_mengubah_keranjang(): void
    {
        $seller = $this->makeSeller();
        $otherSeller = $this->makeSeller('Dina Kue', 'Dina Bakery');
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);
        $otherProduct = $this->makeProduct($otherSeller);
        $promo = $this->makePromo($seller, $product);
        $address = $this->makeAddress($buyer);

        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $product->id_produk, 'jumlah' => 1]);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $otherProduct->id_produk, 'jumlah' => 1]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $address->id_alamat,
            'promos' => [$otherSeller->id_penjual => $promo->id_promo],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('promos');

        $this->assertSame(0, Pesanan::count());
        $this->assertSame(2, Keranjang::where('id_pembeli', $buyer->id_pembeli)->count());
        $this->assertSame(10, (int) $product->fresh()->stok);
        $this->assertSame(10, (int) $otherProduct->fresh()->stok);
    }

<<<<<<< HEAD
    public function test_penjual_crud_promo_lengkap(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['nama_produk' => 'Donat Coklat']);

        $createResponse = $this->postJson('/api/penjual/promo?api_key='.self::API_KEY, [
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'kode' => ' promo10 ',
            'diskon' => 10,
            'berlaku_sampai' => today()->addDays(7)->toDateString(),
        ]);

        $createResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.kode', 'PROMO10');

        $promoId = (int) $createResponse->json('data.id_promo');

        $this->getJson('/api/penjual/promo?api_key='.self::API_KEY.'&id_penjual='.$seller->id_penjual)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id_promo', $promoId)
            ->assertJsonPath('data.0.nama_produk', 'Donat Coklat');

        $this->putJson('/api/penjual/promo?api_key='.self::API_KEY, [
            'id_promo' => $promoId,
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'kode' => 'PROMO20',
            'diskon' => 20,
            'berlaku_sampai' => today()->addDays(14)->toDateString(),
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.kode', 'PROMO20');

        $this->assertDatabaseHas('promo', [
            'id_promo' => $promoId,
            'kode' => 'PROMO20',
            'diskon' => 20,
        ]);

        $this->deleteJson('/api/penjual/promo/'.$promoId.'?api_key='.self::API_KEY.'&id_penjual='.$seller->id_penjual)
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('promo', ['id_promo' => $promoId]);
    }

    public function test_penjual_tidak_boleh_membuat_atau_menghapus_promo_milik_toko_lain(): void
    {
        $seller = $this->makeSeller();
        $otherSeller = $this->makeSeller('Dina Kue', 'Dina Bakery');
        $otherProduct = $this->makeProduct($otherSeller);
        $otherPromo = $this->makePromo($otherSeller, $otherProduct);

        $this->postJson('/api/penjual/promo?api_key='.self::API_KEY, [
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $otherProduct->id_produk,
            'kode' => 'CURI10',
            'diskon' => 10,
        ])->assertForbidden();

        $this->deleteJson('/api/penjual/promo/'.$otherPromo->id_promo.'?api_key='.self::API_KEY.'&id_penjual='.$seller->id_penjual)
            ->assertForbidden();

        $this->assertDatabaseHas('promo', ['id_promo' => $otherPromo->id_promo]);
    }

    public function test_penjual_crud_profil_toko_lengkap(): void
    {
        $user = User::create([
            'nama' => 'Siti Baker',
            'email' => 'siti@joybite.test',
            'password' => 'password123',
            'no_hp' => '081399999999',
            'role' => 'penjual',
        ]);

        $createResponse = $this->postJson('/api/penjual/profil?api_key='.self::API_KEY, [
            'id_user' => $user->id_user,
            'nama_toko' => 'Toko Siti',
            'deskripsi_toko' => 'Spesialis brownies.',
            'alamat_toko' => 'Jl. Dahlia No. 5',
        ]);

        $createResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.nama_toko', 'Toko Siti');

        $sellerId = (int) $createResponse->json('data.id_penjual');

        $this->postJson('/api/penjual/profil?api_key='.self::API_KEY, [
            'id_user' => $user->id_user,
            'nama_toko' => 'Toko Duplikat',
        ])->assertUnprocessable();

        $this->getJson('/api/penjual/profil?api_key='.self::API_KEY.'&id_penjual='.$sellerId)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.nama_toko', 'Toko Siti')
            ->assertJsonPath('data.0.nama_pemilik', 'Siti Baker');

        $this->putJson('/api/penjual/profil?api_key='.self::API_KEY, [
            'id_penjual' => $sellerId,
            'id_user' => $user->id_user,
            'nama_toko' => 'Toko Siti Baru',
            'deskripsi_toko' => 'Brownies dan cheesecake.',
            'alamat_toko' => 'Jl. Dahlia No. 10',
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.nama_toko', 'Toko Siti Baru');

        $this->assertDatabaseHas('penjual', [
            'id_penjual' => $sellerId,
            'nama_toko' => 'Toko Siti Baru',
        ]);

        $this->deleteJson('/api/penjual/profil/'.$sellerId.'?api_key='.self::API_KEY.'&id_user='.$user->id_user)
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('penjual', ['id_penjual' => $sellerId]);
    }

    public function test_penjual_tidak_bisa_hapus_profil_toko_yang_punya_pesanan_atau_milik_user_lain(): void
    {
        $seller = $this->makeSeller();
        $otherSeller = $this->makeSeller('Budi Roti', 'Budi Bakery');
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller);
        $address = $this->makeAddress($buyer);
        $this->makeOrder($seller, $buyer, $address, $product);

        $this->deleteJson('/api/penjual/profil/'.$seller->id_penjual.'?api_key='.self::API_KEY)
            ->assertUnprocessable();

        $this->deleteJson('/api/penjual/profil/'.$seller->id_penjual.'?api_key='.self::API_KEY.'&id_user='.$otherSeller->id_user)
            ->assertForbidden();

        $this->deleteJson('/api/penjual/profil/'.$seller->id_penjual.'?api_key='.self::API_KEY.'&id_user='.$seller->id_user)
            ->assertUnprocessable();

        $this->assertDatabaseHas('penjual', ['id_penjual' => $seller->id_penjual]);
    }

    public function test_halaman_penjual_menampilkan_bagian_promo_dan_profil_toko(): void
    {
        $this->get('/penjual')
            ->assertOk()
            ->assertSee('Promo Toko')
            ->assertSee('Formulir tambah / ubah promo')
            ->assertSee('Profil Toko')
            ->assertSee('id="formPromo"', false)
            ->assertSee('id="formProfil"', false);
    }

    public function test_halaman_etalase_dan_api_produk_pembeli_menampilkan_profil_toko_lengkap(): void
    {
        $seller = $this->makeSeller();
        $seller->update([
            'deskripsi_toko' => 'Kue butter panggang setiap pagi.',
            'alamat_toko' => 'Jl. Braga No. 12, Bandung',
            'rating_toko' => 4.8,
        ]);
        $this->makeProduct($seller, ['nama_produk' => 'Butter Cake']);

        $this->get('/toko/'.$seller->id_penjual)
            ->assertOk()
            ->assertSee('Rere Bakery')
            ->assertSee('Kue butter panggang setiap pagi.')
            ->assertSee('Jl. Braga No. 12, Bandung')
            ->assertSee('4.8/5')
            ->assertSee('const IS_STOREFRONT = PREVIEW_SELLER_ID !== null;', false)
            ->assertSee('const IS_PREVIEW = false;', false)
            ->assertDontSee('Pratinjau tampilan toko dari sudut pandang pembeli.');

        $this->get('/penjual/toko/'.$seller->id_penjual)
            ->assertOk()
            ->assertSee('Rere Bakery')
            ->assertSee('Kue butter panggang setiap pagi.')
            ->assertSee('const IS_PREVIEW = true;', false);

        $this->getJson('/pembeli/produk_api.php?api_key='.self::API_KEY.'&id_penjual='.$seller->id_penjual)
            ->assertOk()
            ->assertJsonPath('0.penjual.nama_toko', 'Rere Bakery')
            ->assertJsonPath('0.penjual.deskripsi_toko', 'Kue butter panggang setiap pagi.')
            ->assertJsonPath('0.penjual.alamat_toko', 'Jl. Braga No. 12, Bandung');
=======
    public function test_halaman_detail_produk_disetujui_menampilkan_data_toko_promo_dan_ulasan(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, [
            'nama_produk' => 'Cheesecake Cokelat',
            'gambar' => 'cheesecake.jpg',
        ]);
        $this->makePromo($seller, $product, ['kode' => 'CAKE10', 'diskon' => 10]);
        UlasanProduk::create([
            'id_produk' => $product->id_produk,
            'id_pembeli' => $buyer->id_pembeli,
            'rating' => 4,
            'komentar' => 'Rasanya lembut.',
        ]);

        $this->get('/produk/'.$product->id_produk)
            ->assertOk()
            ->assertSee('Cheesecake Cokelat')
            ->assertSee('Rere Bakery')
            ->assertSee('CAKE10')
            ->assertSee('Rasanya lembut.')
            ->assertSee('Tersedia: 10 pcs');
    }

    public function test_halaman_detail_produk_pending_mengembalikan_404(): void
    {
        $seller = $this->makeSeller();
        $product = $this->makeProduct($seller, ['status_validasi' => 'pending']);

        $this->get('/produk/'.$product->id_produk)->assertNotFound();
    }

    public function test_tambah_keranjang_tidak_boleh_melebihi_stok_produk(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, ['stok' => 3]);

        $this->postJson('/keranjang', [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 2,
        ])->assertOk();

        $this->postJson('/keranjang', [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 2,
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Jumlah di keranjang melebihi stok tersedia');

        $this->assertDatabaseHas('keranjang', [
            'id_pembeli' => $buyer->id_pembeli,
            'id_produk' => $product->id_produk,
            'jumlah' => 2,
        ]);
>>>>>>> 466e8149dd4512f332cc276c3adb769b5665b10c
    }
}
