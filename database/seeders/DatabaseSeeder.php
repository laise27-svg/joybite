<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\AlamatPembeli;
use App\Models\DetailPesanan;
use App\Models\Notifikasi;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\Produk;
use App\Models\Promo;
use App\Models\UlasanProduk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with at least 10 users per role.
     */
    public function run(): void
    {
        $password = Hash::make('password123');

        $adminNames = [
            'Andita Putri', 'Bagas Prakoso', 'Citra Lestari', 'Dimas Saputra', 'Eka Wulandari',
            'Fajar Nugroho', 'Gita Maharani', 'Hendra Wijaya', 'Intan Safitri', 'Joko Susilo',
        ];

        $sellerStores = [
            ['Rere Bakery', 'Kue rumahan dengan resep keluarga.'],
            ['Manis Lais', 'Spesialis donat empuk dan topping melimpah.'],
            ['Roti Andita', 'Roti sobek dan roti manis fresh setiap pagi.'],
            ['Pastry Corner', 'Cromboloni dan pastry butter premium.'],
            ['Dapur Bu Tini', 'Kue basah dan kue ulang tahun custom.'],
            ['Donat Ceria', 'Donat goreng aneka rasa untuk segala acara.'],
            ['Roti Bakar 88', 'Roti bakar manis dan gurih.'],
            ['Sweet Pastry ID', 'Pastry prancis dengan bahan impor.'],
            ['Kue Nusantara', 'Kue tradisional dengan sentuhan modern.'],
            ['JoyBite Partner', 'Official partner store JoyBite.'],
        ];

        $sellerNames = [
            'Rere Ayu', 'Laisa Nur', 'Andita Sari', 'Bima Arya', 'Tini Rahayu',
            'Cahyo Dono', 'Rizky 88', 'Salsa Pastry', 'Nusa Kue', 'Partner Joy',
        ];

        $buyerNames = [
            'Ayu Ningtyas', 'Bayu Setiawan', 'Cindy Amelia', 'Dewo Pratama', 'Elsa Puspita',
            'Farhan Maulana', 'Gina Rosalina', 'Hafiz Ramadhan', 'Ika Permatasari', 'Jefri Kurniawan',
        ];

        $kategori = Produk::KATEGORI;
        $productNames = [
            'Strawberry Cheesecake', 'Cromboloni Coklat', 'Donat Gula Halus', 'Roti Sobek Pandan',
            'Tiramisu Cup', 'Donat Matcha', 'Roti Bakar Keju', 'Croissant Butter',
            'Kue Lapis Legit', 'Banana Bread', 'Choco Lava Cake', 'Donat Strawberry',
            'Roti Sosis', 'Pain au Chocolat', 'Kue Lumpur', 'Cinnamon Roll',
            'Blueberry Muffin', 'Donat Tiramisu', 'Roti Tawar Gandum', 'Eclair Vanilla',
            'Red Velvet Slice', 'Donat Kacang', 'Roti Kismis', 'Palmier Sugar',
            'Cheese Roll Cake', 'Donat Coklat Kacang', 'Roti Keju Manis', 'Kouign Amann',
            'Kue Mangkok', 'Brownies Fudge', 'Donat Vanilla', 'Roti Abon Mayo',
            'Apple Turnover', 'Kue Putri Salju', 'Donat Blueberry', 'Roti Coklat',
            'Choux Cream', 'Donat Red Velvet', 'Roti Pisang', 'Mille Feuille',
        ];
        $productImages = [
            'Mille Feuille' => 'produk/mille-feuille.jpg',
            'Roti Pisang' => 'produk/roti-pisang.jpg',
            'Donat Red Velvet' => 'produk/donat-red-velvet.jpg',
            'Choux Cream' => 'produk/choux-cream.jpg',
            'Roti Coklat' => 'produk/roti-coklat.jpg',
            'Donat Blueberry' => 'produk/donat-blueberry.jpg',
        ];

        $addressLabels = ['Rumah', 'Kantor', 'Hadiah'];

        $sellers = [];
        $buyers = [];

        foreach ($adminNames as $index => $name) {
            $user = User::create([
                'nama' => $name,
                'email' => 'admin'.($index + 1).'@joybite.test',
                'password' => $password,
                'no_hp' => '0812000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'role' => 'admin',
            ]);

            Admin::create([
                'id_user' => $user->id_user,
                'level_akses' => $index === 0 ? 'super_admin' : 'admin',
            ]);
        }

        foreach ($sellerStores as $index => [$namaToko, $deskripsi]) {
            $user = User::create([
                'nama' => $sellerNames[$index],
                'email' => 'penjual'.($index + 1).'@joybite.test',
                'password' => $password,
                'no_hp' => '0813000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'role' => 'penjual',
            ]);

            $sellers[] = Penjual::create([
                'id_user' => $user->id_user,
                'nama_toko' => $namaToko,
                'deskripsi_toko' => $deskripsi,
                'tanggal_bergabung' => Carbon::now()->subMonths(12 - $index)->toDateString(),
                'alamat_toko' => 'Jl. Manis No. '.($index + 1).', Bandung',
            ]);
        }

        foreach ($buyerNames as $index => $name) {
            $user = User::create([
                'nama' => $name,
                'email' => 'pembeli'.($index + 1).'@joybite.test',
                'password' => $password,
                'no_hp' => '0814000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'role' => 'pembeli',
            ]);

            $buyers[] = Pembeli::create([
                'id_user' => $user->id_user,
                'tanggal_lahir' => Carbon::now()->subYears(20 + $index)->toDateString(),
            ]);
        }

        foreach ($buyers as $buyer) {
            $user = $buyer->user;

            AlamatPembeli::create([
                'id_pembeli' => $buyer->id_pembeli,
                'label_alamat' => $addressLabels[0],
                'nama_penerima' => $user->nama,
                'no_hp_penerima' => $user->no_hp,
                'alamat_lengkap' => 'Jl. Melati No. '.$buyer->id_pembeli.', Bandung',
                'is_utama' => true,
            ]);

            AlamatPembeli::create([
                'id_pembeli' => $buyer->id_pembeli,
                'label_alamat' => $addressLabels[1],
                'nama_penerima' => $user->nama,
                'no_hp_penerima' => $user->no_hp,
                'alamat_lengkap' => 'Jl. Kenanga No. '.($buyer->id_pembeli + 10).', Bandung',
                'is_utama' => false,
            ]);

            AlamatPembeli::create([
                'id_pembeli' => $buyer->id_pembeli,
                'label_alamat' => $addressLabels[2],
                'nama_penerima' => 'Penerima Hadiah '.$buyer->id_pembeli,
                'no_hp_penerima' => '0815000000'.str_pad((string) $buyer->id_pembeli, 2, '0', STR_PAD_LEFT),
                'alamat_lengkap' => 'Jl. Anggrek No. '.($buyer->id_pembeli + 20).', Bandung',
                'is_utama' => false,
            ]);
        }

        $products = [];
        $cursor = 0;

        foreach ($sellers as $sellerIndex => $seller) {
            for ($i = 1; $i <= 4; $i++) {
                $status = match (true) {
                    $sellerIndex === 0 && $i <= 2 => 'pending',
                    $sellerIndex === 1 && $i === 4 => 'revisi',
                    $sellerIndex === 2 && $i === 4 => 'ditolak',
                    default => 'disetujui',
                };
                $productName = $productNames[$cursor % count($productNames)];
                $productImage = $productImages[$productName]
                    ?? ($cursor % 2 === 0 ? 'strawberrycheesecake.jpg' : 'cromboloni.jpg');

                $products[] = Produk::create([
                    'id_penjual' => $seller->id_penjual,
                    'nama_produk' => $productName,
                    'deskripsi' => 'Dibuat fresh setiap hari dengan bahan pilihan.',
                    'kategori' => $kategori[$cursor % count($kategori)],
                    'harga' => 12000 + (($cursor % 12) * 5000),
                    'stok' => 10 + ($cursor % 25),
                    'gambar' => $productImage,
                    'status_validasi' => $status,
                    'catatan_admin' => match ($status) {
                        'revisi' => 'Foto produk kurang jelas, mohon unggah ulang.',
                        'ditolak' => 'Gambar tidak sesuai dengan nama produk.',
                        default => null,
                    },
                ]);

                $cursor++;
            }

            Promo::create([
                'id_penjual' => $seller->id_penjual,
                'id_produk' => $products[count($products) - 1]->id_produk,
                'kode' => 'HEMAT'.$seller->id_penjual,
                'diskon' => 5,
                'berlaku_sampai' => Carbon::now()->addMonth()->toDateString(),
            ]);
        }

        $approved = collect($products)->where('status_validasi', 'disetujui')->values();
        $orderStatuses = ['selesai', 'diproses', 'pending', 'ditolak', 'dikirim'];

        foreach ($buyers as $buyerIndex => $buyer) {
            $alamat = AlamatPembeli::where('id_pembeli', $buyer->id_pembeli)->first();

            foreach ([0, 1] as $orderOffset) {
                $product = $approved[($buyerIndex * 2 + $orderOffset) % $approved->count()];
                $jumlah = 1 + (($buyerIndex + $orderOffset) % 3);
                $harga = (float) $product->harga;
                $status = $orderOffset === 0
                    ? 'selesai'
                    : $orderStatuses[($buyerIndex + $orderOffset) % count($orderStatuses)];

                $order = $buyer->pesanan()->create([
                    'id_penjual' => $product->id_penjual,
                    'id_alamat' => $alamat->id_alamat,
                    'label_alamat' => $alamat->label_alamat,
                    'nama_penerima' => $alamat->nama_penerima,
                    'no_hp_penerima' => $alamat->no_hp_penerima,
                    'alamat_lengkap' => $alamat->alamat_lengkap,
                    'catatan' => $orderOffset === 0 ? 'Tolong dikemas rapi.' : null,
                    'total_harga' => $harga * $jumlah,
                    'status' => $status,
                    'alasan_penolakan' => $status === 'ditolak' ? 'Stok habis saat pesanan masuk.' : null,
                ]);

                DetailPesanan::create([
                    'id_pesanan' => $order->id_pesanan,
                    'id_produk' => $product->id_produk,
                    'jumlah' => $jumlah,
                    'harga_saat_transaksi' => $harga,
                    'subtotal' => $harga * $jumlah,
                ]);

                if ($status === 'selesai') {
                    UlasanProduk::create([
                        'id_produk' => $product->id_produk,
                        'id_pembeli' => $buyer->id_pembeli,
                        'rating' => 3 + (($buyerIndex + $orderOffset) % 3),
                        'komentar' => 'Produk manis dan pengiriman cepat. Recommended!',
                    ]);
                }
            }
        }

        foreach ($sellers as $seller) {
            Notifikasi::create([
                'id_user' => $seller->id_user,
                'judul' => 'Selamat datang di JoyBite',
                'pesan' => 'Lengkapi produk toko Anda dan tunggu validasi admin.',
                'dibaca' => false,
            ]);
        }

        foreach ($sellers as $seller) {
            $seller->refreshRatingToko();
        }

        $this->call([
            KampanyePromoSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
