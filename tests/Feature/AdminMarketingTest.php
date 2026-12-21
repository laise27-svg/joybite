<?php

namespace Tests\Feature;

use App\Http\Middleware\ValidateApiKey;
use App\Models\AlamatPembeli;
use App\Models\Banner;
use App\Models\KampanyePromo;
use App\Models\Keranjang;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminMarketingTest extends TestCase
{
    use RefreshDatabase;

    private const API_KEY = 'joybite123';

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ValidateApiKey::class);
        $admin = User::create([
            'nama' => 'Admin JoyBite',
            'email' => 'admin@joybite.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        $this->withSession(['id_user' => $admin->id_user, 'role' => 'admin']);
    }

    private function makeSeller(): Penjual
    {
        $user = User::create([
            'nama' => 'Penjual JoyBite',
            'email' => 'seller@joybite.test',
            'password' => 'password123',
            'role' => 'penjual',
        ]);

        return Penjual::create([
            'id_user' => $user->id_user,
            'nama_toko' => 'JoyBite Bakery',
        ]);
    }

    private function makeBuyer(): Pembeli
    {
        $user = User::create([
            'nama' => 'Pembeli JoyBite',
            'email' => 'buyer@joybite.test',
            'password' => 'password123',
            'role' => 'pembeli',
        ]);

        return Pembeli::create(['id_user' => $user->id_user]);
    }

    private function makeProduct(Penjual $seller, string $name, int $price): Produk
    {
        return Produk::create([
            'id_penjual' => $seller->id_penjual,
            'nama_produk' => $name,
            'kategori' => 'Kue',
            'harga' => $price,
            'stok' => 10,
            'status_validasi' => 'disetujui',
        ]);
    }

    private function makeCampaign(array $overrides = []): KampanyePromo
    {
        return KampanyePromo::create(array_merge([
            'judul' => 'Promo 12.12',
            'deskripsi' => 'Diskon semua produk.',
            'kode' => 'JOY12',
            'diskon' => 10,
            'mulai_pada' => today()->subDay()->toDateString(),
            'berakhir_pada' => today()->addDays(5)->toDateString(),
            'aktif' => true,
        ], $overrides));
    }

    private function makeAddress(Pembeli $buyer): AlamatPembeli
    {
        return AlamatPembeli::create([
            'id_pembeli' => $buyer->id_pembeli,
            'label_alamat' => 'Rumah',
            'nama_penerima' => 'Pembeli JoyBite',
            'no_hp_penerima' => '081234567890',
            'alamat_lengkap' => 'Jl. Kue No. 12',
            'is_utama' => true,
        ]);
    }

    public function test_admin_can_create_update_and_delete_campaigns(): void
    {
        $campaignData = [
            'judul' => 'Promo 12.12',
            'deskripsi' => 'Diskon khusus.',
            'kode' => ' joy12 ',
            'diskon' => 12,
            'mulai_pada' => today()->toDateString(),
            'berakhir_pada' => today()->addDays(12)->toDateString(),
            'aktif' => 1,
        ];

        $this->post(route('admin.promos.store'), $campaignData)
            ->assertRedirect(route('admin.promos'));

        $campaign = KampanyePromo::firstOrFail();
        $this->assertSame('JOY12', $campaign->kode);
        $this->assertSame(12.0, (float) $campaign->diskon);

        $this->put(route('admin.promos.update', $campaign), array_merge($campaignData, [
            'judul' => 'Promo Akhir Tahun',
            'kode' => 'AKHIRTAHUN',
            'diskon' => 20,
            'aktif' => 0,
        ]))->assertRedirect(route('admin.promos'));

        $campaign->refresh();
        $this->assertSame('Promo Akhir Tahun', $campaign->judul);
        $this->assertSame('AKHIRTAHUN', $campaign->kode);
        $this->assertFalse($campaign->aktif);

        $this->delete(route('admin.promos.destroy', $campaign))
            ->assertRedirect(route('admin.promos'));

        $this->assertDatabaseMissing('kampanye_promo', ['id_kampanye_promo' => $campaign->id_kampanye_promo]);
    }

    public function test_admin_can_open_campaign_and_banner_management_pages(): void
    {
        $this->get(route('admin.promos'))
            ->assertOk()
            ->assertSee('Promo Umum');

        $this->get(route('admin.banners'))
            ->assertOk()
            ->assertSee('Manajemen Banner');
    }

    public function test_admin_management_pages_reject_non_admin_sessions(): void
    {
        $buyer = $this->makeBuyer();

        $this->withSession(['id_user' => $buyer->id_user, 'role' => 'pembeli'])
            ->get(route('admin.banners'))
            ->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_admin_access(): void
    {
        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.promos'))
            ->assertRedirect(route('login'));
    }

    public function test_campaign_rejects_invalid_discount_and_date_range(): void
    {
        $this->from(route('admin.promos'))->post(route('admin.promos.store'), [
            'judul' => 'Promo tidak valid',
            'kode' => 'INVALID',
            'diskon' => 150,
            'mulai_pada' => today()->toDateString(),
            'berakhir_pada' => today()->subDay()->toDateString(),
        ])->assertSessionHasErrors(['diskon', 'berakhir_pada']);

        $this->assertSame(0, KampanyePromo::count());
    }

    public function test_admin_can_create_update_and_delete_banner_image(): void
    {
        $response = $this->post(route('admin.banners.store'), [
            'judul' => 'Banner JoyBite',
            'deskripsi' => 'Promo terbaru.',
            'gambar' => UploadedFile::fake()->image('banner.jpg'),
            'link_url' => '/pembeli/promo',
            'urutan' => 1,
            'aktif' => 1,
        ]);

        $response->assertRedirect(route('admin.banners'));
        $banner = Banner::firstOrFail();
        $imagePath = public_path('images/'.$banner->gambar);
        $this->assertFileExists($imagePath);

        $this->put(route('admin.banners.update', $banner), [
            'judul' => 'Banner Diperbarui',
            'deskripsi' => 'Deskripsi baru.',
            'link_url' => '/pembeli/menu',
            'urutan' => 2,
            'aktif' => 1,
        ])->assertRedirect(route('admin.banners'));

        $this->assertSame('Banner Diperbarui', $banner->fresh()->judul);
        $this->assertFileExists($imagePath);

        $this->delete(route('admin.banners.destroy', $banner))
            ->assertRedirect(route('admin.banners'));

        $this->assertDatabaseMissing('banner', ['id_banner' => $banner->id_banner]);
        $this->assertFileDoesNotExist($imagePath);
    }

    public function test_banner_rejects_script_urls(): void
    {
        $this->from(route('admin.banners'))->post(route('admin.banners.store'), [
            'judul' => 'Banner',
            'gambar' => UploadedFile::fake()->image('banner.jpg'),
            'link_url' => 'javascript:alert(1)',
            'urutan' => 0,
        ])->assertSessionHasErrors('link_url');

        $this->assertSame(0, Banner::count());
    }

    public function test_marketplace_only_shows_active_banners_and_campaigns(): void
    {
        Banner::create([
            'judul' => 'Banner Aktif',
            'gambar' => 'banners/active.jpg',
            'link_url' => '/pembeli/promo',
            'urutan' => 1,
            'aktif' => true,
        ]);
        Banner::create([
            'judul' => 'Banner Nonaktif',
            'gambar' => 'banners/inactive.jpg',
            'urutan' => 2,
            'aktif' => false,
        ]);
        $this->makeCampaign(['judul' => 'Kampanye Aktif']);
        $this->makeCampaign([
            'judul' => 'Kampanye Nonaktif',
            'kode' => 'NOPE',
            'aktif' => false,
        ]);
        $this->makeCampaign([
            'judul' => 'Kampanye Kedaluwarsa',
            'kode' => 'PAST',
            'berakhir_pada' => today()->subDay()->toDateString(),
        ]);
        $this->makeCampaign([
            'judul' => 'Kampanye Mendatang',
            'kode' => 'FUTURE',
            'mulai_pada' => today()->addDay()->toDateString(),
        ]);

        $this->get('/pembeli/menu')
            ->assertOk()
            ->assertSee('Banner Aktif')
            ->assertDontSee('Banner Nonaktif');

        $this->get('/pembeli/promo')
            ->assertOk()
            ->assertSee('Kampanye Aktif')
            ->assertDontSee('Kampanye Nonaktif')
            ->assertDontSee('Kampanye Kedaluwarsa')
            ->assertDontSee('Kampanye Mendatang');
    }

    public function test_marketplace_escapes_admin_campaign_and_banner_text(): void
    {
        $this->makeCampaign([
            'judul' => '<script>alert("promo")</script>',
            'deskripsi' => '<img src=x onerror=alert(1)>',
        ]);
        Banner::create([
            'judul' => '<script>alert("banner")</script>',
            'deskripsi' => '<img src=x onerror=alert(2)>',
            'gambar' => 'banners/active.jpg',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $this->get('/pembeli/promo')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;promo&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert("promo")</script>', false);

        $this->get('/pembeli/menu')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;banner&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(2)&gt;', false)
            ->assertDontSee('<script>alert("banner")</script>', false);
    }

    public function test_checkout_applies_general_campaign_alongside_seller_promo(): void
    {
        $seller = $this->makeSeller();
        $otherUser = User::create([
            'nama' => 'Penjual Kedua',
            'email' => 'seller2@joybite.test',
            'password' => 'password123',
            'role' => 'penjual',
        ]);
        $otherSeller = Penjual::create([
            'id_user' => $otherUser->id_user,
            'nama_toko' => 'Kue Kedua',
        ]);
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, 'Cheesecake', 20000);
        $secondProduct = $this->makeProduct($seller, 'Roti', 10000);
        $otherSellerProduct = $this->makeProduct($otherSeller, 'Donat', 30000);
        $sellerPromo = Promo::create([
            'id_penjual' => $seller->id_penjual,
            'id_produk' => $product->id_produk,
            'kode' => 'TOKO5',
            'diskon' => 5,
            'berlaku_sampai' => today()->addDays(5)->toDateString(),
        ]);
        $campaign = $this->makeCampaign();
        $address = $this->makeAddress($buyer);

        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $product->id_produk, 'jumlah' => 2]);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $secondProduct->id_produk, 'jumlah' => 1]);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $otherSellerProduct->id_produk, 'jumlah' => 1]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $address->id_alamat,
            'promos' => [$seller->id_penjual => $sellerPromo->id_promo],
            'id_kampanye_promo' => $campaign->id_kampanye_promo,
        ])->assertOk()->assertJsonPath('status', 'success');

        $sellerOrder = Pesanan::where('id_penjual', $seller->id_penjual)->firstOrFail();
        $otherSellerOrder = Pesanan::where('id_penjual', $otherSeller->id_penjual)->firstOrFail();
        $this->assertSame(43000.0, (float) $sellerOrder->total_harga);
        $this->assertSame('TOKO5', $sellerOrder->kode_promo);
        $this->assertSame('JOY12', $sellerOrder->kode_kampanye_promo);
        $this->assertSame(5000.0, (float) $sellerOrder->diskon_kampanye);
        $this->assertSame(27000.0, (float) $otherSellerOrder->total_harga);
        $this->assertSame(3000.0, (float) $otherSellerOrder->diskon_kampanye);
    }

    public function test_checkout_rejects_campaign_that_is_no_longer_active(): void
    {
        $seller = $this->makeSeller();
        $buyer = $this->makeBuyer();
        $product = $this->makeProduct($seller, 'Cheesecake', 20000);
        $campaign = $this->makeCampaign(['aktif' => false]);
        $address = $this->makeAddress($buyer);
        Keranjang::create(['id_pembeli' => $buyer->id_pembeli, 'id_produk' => $product->id_produk, 'jumlah' => 1]);

        $this->postJson('/pembeli/checkout_api.php?api_key='.self::API_KEY, [
            'id_pembeli' => $buyer->id_pembeli,
            'id_alamat' => $address->id_alamat,
            'id_kampanye_promo' => $campaign->id_kampanye_promo,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('id_kampanye_promo');

        $this->assertSame(0, Pesanan::count());
        $this->assertSame(1, Keranjang::where('id_pembeli', $buyer->id_pembeli)->count());
    }
}
