# Dokumentasi dan Pertanggungjawaban Basis Data JoyBite

Mata kuliah: Basis Data 2
Aplikasi: `D:\laragon2\www\api_joybite` (Laravel, PHP 8, REST API + halaman web)
DBMS: MySQL 8.4 (Laragon), engine InnoDB, charset `utf8mb4_unicode_ci`
Database aktif: `joybite_db` (server 127.0.0.1:3306)
Sumber kebenaran skema: `database\migrations\2026_01_01_000000_create_joybite_tables.php`
Dump cadangan: `joybite_db.sql` (isi sama dengan database aktif)

Catatan: dokumen ini menggantikan draf sebelumnya yang menganalisis salinan PHP native
lama di folder `Documents\migrasi xampp`. Aplikasi yang dipakai adalah proyek Laravel ini.

---

## 1. Kondisi basis data saat ini (sudah diverifikasi)

Hasil cek langsung ke server MySQL:

- Database `joybite_db` ada dan berisi 19 tabel, semua engine InnoDB, collation
  `utf8mb4_unicode_ci`.
- 4 CHECK constraint aktif: `chk_produk_harga`, `chk_produk_stok`, `chk_ulasan_rating`,
  `chk_pesanan_alasan`.
- 3 trigger aktif: `trg_ulasan_insert`, `trg_ulasan_update`, `trg_ulasan_delete`.
- Isi data contoh:

| Tabel | Baris |
|---|---|
| users | 30 |
| admin | 10 |
| penjual | 10 |
| pembeli | 10 |
| alamat_pembeli | 30 |
| produk | 40 |
| promo | 10 |
| pesanan | 20 |
| detail_pesanan | 20 |
| ulasan_produk | 12 |
| notifikasi | 10 |
| keranjang | 1 |

Tabel infrastruktur framework (kosong kecuali dipakai saat runtime): `migrations`,
`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.

Kesimpulan: skema revisi sudah terpasang dan dipakai aplikasi Laravel. Tidak ada tabel
`produk_dessert` atau database lama lain di server Laragon.

Cara membuktikan ulang saat sidang:

```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root joybite_db -e "SHOW TABLES; SHOW TRIGGERS;"
```

---

## 2. Peta tabel

### 2.1 Tabel bisnis (12)

| Tabel | Fungsi | Kunci penting |
|---|---|---|
| `users` | Identitas tunggal pengguna: nama, email, password, no_hp, role | PK `id_user`, UNIQUE `email` |
| `admin` | Data khusus admin, level akses | PK `id_admin`, FK `id_user` CASCADE |
| `penjual` | Toko: nama_toko, deskripsi, alamat, tanggal_bergabung, rating_toko | PK `id_penjual`, FK `id_user` CASCADE |
| `pembeli` | Data khusus pembeli: tanggal_lahir | PK `id_pembeli`, FK `id_user` CASCADE |
| `alamat_pembeli` | Multi-alamat per pembeli, label Rumah/Kantor/Hadiah, flag `is_utama` | PK `id_alamat`, FK `id_pembeli` CASCADE |
| `produk` | Produk: nama, deskripsi, kategori, harga, stok, gambar, status_validasi, catatan_admin | PK `id_produk`, FK `id_penjual` CASCADE, 2 CHECK |
| `promo` | Kode diskon per toko, opsional untuk satu produk, masa berlaku | PK `id_promo`, FK `id_penjual` CASCADE, FK `id_produk` SET NULL |
| `keranjang` | Item keranjang; satu baris per pasangan pembeli-produk | PK `id`, UNIQUE (`id_pembeli`,`id_produk`) |
| `pesanan` | Header pesanan satu toko + snapshot alamat kirim + status + alasan_penolakan | PK `id_pesanan`, FK pembeli/penjual RESTRICT, FK `id_alamat` SET NULL, CHECK |
| `detail_pesanan` | Baris item pesanan: jumlah, harga_saat_transaksi, subtotal | PK `id_detail`, FK `id_pesanan` CASCADE, FK `id_produk` RESTRICT |
| `ulasan_produk` | Rating 1-5 + komentar; satu ulasan per pembeli per produk | PK `id_ulasan`, UNIQUE (`id_produk`,`id_pembeli`), CHECK rating |
| `notifikasi` | Pesan in-app per user, penanda `dibaca` | PK `id_notifikasi`, FK `id_user` CASCADE, indeks (`id_user`,`dibaca`) |

### 2.2 Tabel infrastruktur framework (7)

`migrations`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.
Dibuat otomatis oleh Laravel. Bukan bagian rancangan bisnis; sebut ini apa adanya saat
ditanya "kenapa tabelnya banyak".

### 2.3 Relasi

```
users 1--1 admin
users 1--1 penjual 1--N produk 1--N ulasan_produk N--1 pembeli
users 1--1 pembeli 1--N alamat_pembeli
produk 1--N keranjang N--1 pembeli
penjual 1--N pesanan dan pembeli 1--N pesanan
pesanan 1--N detail_pesanan N--1 produk
penjual 1--N promo N--1 produk (nullable)
pesanan N--1 alamat_pembeli (SET NULL; snapshot tetap di pesanan)
users 1--N notifikasi
```

---

## 3. Alasan desain

### 3.1 `users` sebagai supertype, `admin`/`penjual`/`pembeli` sebagai subtype

Kolom identitas (nama, email, password, no_hp, role) tidak diulang di tiga tabel. Satu
orang, satu baris login. Atribut khas peran tetap di tabel anak sehingga tidak ada kolom
kosong bertumpuk. Ini 3NF sekaligus pola class-table inheritance.

Bukti di kode: `AuthController::login` cukup satu query ke `users`, lalu
`$user->load(['pembeli', 'penjual', 'admin'])` mengambil data peran.

### 3.2 Login pakai hash bcrypt

`users.password` menyimpan hash `$2y$12$...`. Verifikasi memakai `Hash::check` di
`AuthController`. Password asli tidak pernah disimpan. Akun contoh memakai `password123`.

### 3.3 Harga produk diubah, riwayat tetap benar

`detail_pesanan` menyimpan `harga_saat_transaksi` dan `subtotal`. Jika penjual menaikkan
harga produk, pesanan lama tetap memakai harga saat dibeli. Ini denormalisasi sengaja dan
wajib di sistem transaksi.

### 3.4 Snapshot alamat di `pesanan`

`pesanan` menyalin `label_alamat`, `nama_penerima`, `no_hp_penerima`, `alamat_lengkap`,
sementara FK `id_alamat` memakai `ON DELETE SET NULL`. Pembeli menghapus alamat, riwayat
kirim pesanan tetap utuh.

Di kode: `CheckoutController::apiCheckout` menyalin alamat saat pesanan dibuat dan
`Pesanan::alamatSnapshot()` membaca snapshot tersebut.

### 3.5 Satu pesanan milik satu toko

`pesanan.id_penjual` ada di header. Keranjang yang berisi produk dari beberapa toko dipecah
menjadi beberapa pesanan lewat `$cart->groupBy(fn ($item) => $item->produk->id_penjual)`.
Konsekuensinya: status kirim dan omzet dihitung per toko dengan sederhana.

### 3.6 `keranjang` UNIQUE (`id_pembeli`,`id_produk`)

Mencegah baris ganda untuk produk sama. Menambah jumlah = UPDATE baris yang ada. Diuji di
`tests/Feature/JoyBiteTest.php`.

### 3.7 `ulasan_produk` UNIQUE (`id_produk`,`id_pembeli`)

Satu pembeli hanya sekali mengulas produk yang sama. Constraint basis data adalah penjaga
akhir; aplikasi juga mengecek lebih dulu untuk memberi pesan ramah.

### 3.8 Tipe data

- `INT UNSIGNED` untuk semua id. Id tidak negatif.
- `DECIMAL(12,2)` untuk `harga`, `subtotal`, `harga_saat_transaksi`, `total_harga`,
  `diskon`, `rating_toko` (`DECIMAL(3,2)`). Uang dan rating tidak memakai `FLOAT` karena
  galat pembulatan biner.
- `ENUM` untuk `users.role`, `produk.kategori`, `produk.status_validasi`, `pesanan.status`.
  Ruang nilai tertutup, hemat ruang, tahan salah ketik. Trade-off: menambah nilai butuh
  `ALTER TABLE` atau migrasi baru.
- `VARCHAR` untuk nama/email/telepon, `TEXT` untuk alamat dan catatan panjang.
- `TIMESTAMP NULL` untuk `created_at`/`updated_at`.

### 3.9 InnoDB, `utf8mb4_unicode_ci`

InnoDB mendukung foreign key, transaksi ACID, dan row lock (`SELECT ... FOR UPDATE`) yang
dipakai saat checkout. Charset `utf8mb4` mendukung emoji dan seluruh Unicode.
Collation `unicode_ci` membuat pencarian tidak peka huruf besar-kecil.

---

## 4. Integritas yang ditegakkan basis data

### 4.1 Primary key dan auto increment

Semua 12 tabel bisnis punya PK. `increments()` di migrasi menghasilkan
`INT UNSIGNED AUTO_INCREMENT`.

### 4.2 Foreign key

- CASCADE (data anak ikut hilang): `admin`, `penjual`, `pembeli` ke `users`;
  `alamat_pembeli` ke `pembeli`; `produk` ke `penjual`; `promo` ke `penjual`;
  `detail_pesanan` ke `pesanan`; `ulasan_produk` ke `produk` dan `pembeli`;
  `keranjang` ke `pembeli` dan `produk`; `notifikasi` ke `users`.
- SET NULL: `promo.id_produk`, `pesanan.id_alamat`.
- RESTRICT (bawaan): `pesanan.id_pembeli`, `pesanan.id_penjual`, `detail_pesanan.id_produk`.
  Riwayat transaksi dilindungi, tidak ikut terhapus.

### 4.3 UNIQUE

`users.email`, `keranjang(id_pembeli,id_produk)`,
`ulasan_produk(id_produk,id_pembeli)`.

### 4.4 CHECK

| Constraint | Tabel | Aturan |
|---|---|---|
| `chk_produk_harga` | produk | `harga > 0` |
| `chk_produk_stok` | produk | `stok >= 0` |
| `chk_ulasan_rating` | ulasan_produk | `rating BETWEEN 1 AND 5` |
| `chk_pesanan_alasan` | pesanan | status `ditolak` wajib punya `alasan_penolakan` |

Dibuat eksplisit lewat `DB::statement` di migrasi karena Blueprint Laravel belum punya
API CHECK. MySQL 8.0.16+ menegakkan CHECK, jadi aturan ini nyata, bukan komentar.

### 4.5 Trigger rating toko

`trg_ulasan_insert`, `trg_ulasan_update`, `trg_ulasan_delete` menghitung ulang
`penjual.rating_toko = ROUND(AVG(rating ulasan produk toko itu), 2)` setiap ulasan berubah
lewat SQL langsung.

Ada dua lapis penjaga:

1. Trigger MySQL untuk tulis langsung via SQL.
2. Model event Eloquent di `app/Models/UlasanProduk.php` (`static::saved`, `static::deleted`)
   yang memanggil `refreshRatingToko()`. Ini menutup SQLite saat test, karena trigger hanya
   dibuat untuk koneksi MySQL.

Batasan jujur:

- Trigger tidak muncul di `SHOW CREATE TABLE`; tampilkan dengan `SHOW TRIGGERS`.
- InnoDB tidak menjalankan trigger saat `ON DELETE CASCADE`. Jika produk dihapus, ulasan
  ikut terhapus tetapi `rating_toko` bisa tertinggal. Penutupnya ada di sini: hapus produk
  sebaiknya lewat Eloquent (event model tetap jalan) atau hitung ulang rating setelahnya.

---

## 5. Transaksi dan isolasi (bukti ACID)

`CheckoutController::apiCheckout` adalah bukti ACID paling kuat untuk sidang:

1. Validasi `id_pembeli`, `id_alamat`, dan kepemilikan alamat.
2. `DB::transaction(function () { ... })` membungkus seluruh proses.
3. `Keranjang::lockForUpdate()` dan `Produk::lockForUpdate()` mengunci baris yang relevan
   (row-level lock InnoDB) agar dua checkout bersamaan tidak menjual stok yang sama.
4. Cek `status_validasi === 'disetujui'` dan `stok >= jumlah`.
5. Buat `pesanan` per penjual, lalu `detail_pesanan` dengan snapshot harga.
6. Pengurangan stok memakai decrement bersyarat:
   `Produk::where(...)->where('stok','>=',$jumlah)->decrement('stok',$jumlah)`.
   Jika `affected_rows === 0`, lempar exception.
7. Exception apa pun → Laravel `ROLLBACK` seluruh perubahan (pesanan, detail, stok,
   notifikasi, keranjang).
8. Berhasil → `COMMIT`, keranjang pembeli dihapus.

Poin nilai: langkah 6 mencegah race condition walau sudah ada lock; dua lapis proteksi.

---

## 6. Pemetaan fitur ke tabel (untuk demo)

| Fitur | Tabel | Kode |
|---|---|---|
| Login | `users` | `AuthController::login` |
| Kelola produk penjual | `produk` | `Penjual\DessertController` |
| Validasi produk admin | `produk` (+ `status_validasi`, `catatan_admin`) | `Admin\ValidationController` |
| Kelola pengguna admin | `users`, `admin`, `penjual`, `pembeli` | `Admin\UserController` |
| Menu publik | `produk` status disetujui | `Pembeli\MenuController` |
| Keranjang | `keranjang` | `Pembeli\CartController` |
| Alamat | `alamat_pembeli` | `Pembeli\AddressController` |
| Checkout | `pesanan`, `detail_pesanan`, `produk` | `Pembeli\CheckoutController` |
| Pesanan penjual | `pesanan`, `detail_pesanan` | `Penjual\PesananController` |
| Ulasan + rating | `ulasan_produk`, trigger ke `penjual` | `Pembeli\ReviewController` |
| Notifikasi | `notifikasi` | `Penjual\NotificationController` |

Proteksi akses API: middleware `api_key` di `routes/api.php` memeriksa header
`X-API-KEY` / query `api_key` = `joybite123` (`app/Http/Middleware/ValidateApiKey.php`).

---

## 7. Batasan yang harus diakui (dan rencana perbaikan)

Jujur menyebut batasan justru menaikkan nilai. Semua poin punya alasan dan langkah.

### 7.1 API key statis dan identitas dari parameter

`api_key` bertipe rahasia bersama, ditulis tetap di middleware. Endpoint pembeli menerima
`id_pembeli` dari request. Artinya siapa pun yang tahu API key dapat mengaku pembeli lain
(IDOR). Status: batasan prototipe.

Perbaikan: token per pengguna (Laravel Sanctum), ambil `id_pembeli` dari token, bukan dari
body. Peran `admin`, `penjual`, `pembeli` dicek di middleware/policy.

### 7.2 Login bisa memakai nama

`AuthController::login` menormalkan identifier dengan `where('email', ...)->orWhere('nama', ...)`.
`nama` tidak unik, jadi dua pengguna bernama sama berpotensi ambigu. Perbaikan: login hanya
dengan email yang UNIQUE, atau tambah UNIQUE pada `nama` (tidak disarankan). Ini temuan
kecil; sampaikan sebagai hal yang akan dirapikan.

### 7.3 `is_utama` belum dijamin tunggal

Basis data tidak mencegah dua alamat `is_utama = 1` untuk satu pembeli. Perbaikan:
transaksi yang mengosongkan `is_utama` alamat lain sebelum menandai satu alamat utama,
atau indeks unik parsial (tidak tersedia langsung di MySQL), atau trigger `BEFORE UPDATE`.

### 7.4 Duplikat produk dalam satu pesanan

`detail_pesanan` tidak punya UNIQUE (`id_pesanan`,`id_produk`). Saat ini keranjang sudah
mencegahnya, tetapi lapisan basis data bisa menambah pengaman. Tambah jika aturan bisnis
melarang satu produk muncul dua kali dalam satu pesanan.

### 7.5 Indeks komposit untuk pola query

Indeks yang ada saat ini: FK + UNIQUE. Pola query aplikasi:

- panel penjual: `WHERE id_penjual = ?` dan urut `id_produk DESC`;
- katalog: `WHERE status_validasi = 'disetujui'` + filter `kategori`;
- riwayat pembeli: `WHERE id_pembeli = ? ORDER BY id_pesanan DESC`;
- laporan pesanan penjual: `WHERE id_penjual = ? AND status = ?`.

Usulan migrasi tambahan:

```php
Schema::table('produk', function (Blueprint $table) {
    $table->index(['id_penjual', 'status_validasi'], 'idx_produk_penjual_status');
    $table->index(['status_validasi', 'kategori'], 'idx_produk_status_kategori');
});

Schema::table('pesanan', function (Blueprint $table) {
    $table->index(['id_penjual', 'status'], 'idx_pesanan_penjual_status');
    $table->index(['id_pembeli', 'id_pesanan'], 'idx_pesanan_pembeli_id');
});
```

Bukti dengan `EXPLAIN`:

```sql
EXPLAIN SELECT id_produk, nama_produk FROM produk
WHERE id_penjual = 1 AND status_validasi = 'disetujui';
```

Bandingkan `key` sebelum dan sesudah indeks ditambah.

### 7.6 Entitas pembayaran belum ada di skema revisi

Pembayaran dimodelkan sebagai status pesanan (`pending`, `diproses`, `dikirim`, `selesai`,
`ditolak`) dan tidak ada tabel `pembayaran`. Jika dosen menuntut entitas pembayaran
terpisah, tambahkan migrasi berikut:

```php
Schema::create('pembayaran', function (Blueprint $table) {
    $table->increments('id_pembayaran');
    $table->unsignedInteger('id_pesanan');
    $table->enum('metode', ['transfer_bank', 'qris', 'e_wallet', 'kartu_kredit']);
    $table->decimal('jumlah_bayar', 12, 2);
    $table->enum('status', ['pending', 'berhasil', 'gagal', 'dikembalikan'])->default('pending');
    $table->dateTime('tanggal_bayar')->nullable();
    $table->timestamps();

    $table->unique('id_pesanan');
    $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
});
```

UNIQUE `id_pesanan` menegakkan relasi 1:1 pesanan-pembayaran. CHECK `jumlah_bayar >= 0`
ditambah lewat `DB::statement` bila perlu.

### 7.7 Data turunan `penjual.rating_toko`

Ini cache agregat, bukan data sumber. Nilai benar selalu hasil
`AVG(ulasan_produk.rating)` untuk toko tersebut. Jika sidang menuntut normalisasi total,
alternatifnya bangun `VIEW` ringkasan rating dan hapus kolom ini.

---

## 8. Query demo untuk sidang

Jalankan dengan:

```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root joybite_db
```

### 8.1 Omzet per toko (JOIN 4 tabel + agregasi)

```sql
SELECT p.nama_toko,
       COUNT(DISTINCT ps.id_pesanan) AS jumlah_pesanan,
       SUM(dp.subtotal) AS omzet
FROM penjual p
JOIN pesanan ps        ON ps.id_penjual = p.id_penjual AND ps.status = 'selesai'
JOIN detail_pesanan dp ON dp.id_pesanan = ps.id_pesanan
JOIN produk pr         ON pr.id_produk = dp.id_produk AND pr.id_penjual = p.id_penjual
GROUP BY p.id_penjual, p.nama_toko
ORDER BY omzet DESC;
```

`COUNT(DISTINCT ...)` mencegah pesanan terhitung ganda karena join ke detail.

### 8.2 Produk menunggu validasi admin

```sql
SELECT pr.id_produk, pr.nama_produk, pr.harga, pr.status_validasi,
       pn.nama_toko, u.nama AS nama_penjual
FROM produk pr
JOIN penjual pn ON pn.id_penjual = pr.id_penjual
JOIN users u    ON u.id_user = pn.id_user
WHERE pr.status_validasi IN ('pending', 'revisi')
ORDER BY pr.created_at ASC;
```

### 8.3 Pembeli loyal

```sql
SELECT u.nama, COUNT(ps.id_pesanan) AS jumlah_pesanan, SUM(ps.total_harga) AS total_belanja
FROM pembeli pb
JOIN users u    ON u.id_user = pb.id_user
JOIN pesanan ps ON ps.id_pembeli = pb.id_pembeli AND ps.status = 'selesai'
GROUP BY pb.id_pembeli, u.nama
HAVING total_belanja > 50000
ORDER BY total_belanja DESC
LIMIT 5;
```

### 8.4 Produk terlaris per kategori (window function)

```sql
SELECT kategori, nama_produk, terjual FROM (
  SELECT pr.kategori, pr.nama_produk, SUM(dp.jumlah) AS terjual,
         RANK() OVER (PARTITION BY pr.kategori ORDER BY SUM(dp.jumlah) DESC) AS peringkat
  FROM produk pr
  JOIN detail_pesanan dp ON dp.id_produk = pr.id_produk
  JOIN pesanan ps ON ps.id_pesanan = dp.id_pesanan AND ps.status = 'selesai'
  GROUP BY pr.id_produk, pr.kategori, pr.nama_produk
) t
WHERE peringkat = 1;
```

### 8.5 Bukti CHECK bekerja

```sql
START TRANSACTION;
UPDATE produk SET stok = -1 WHERE id_produk = 1;          -- ditolak chk_produk_stok
INSERT INTO ulasan_produk (id_produk, id_pembeli, rating)
VALUES (1, 1, 6);                                          -- ditolak chk_ulasan_rating
ROLLBACK;
```

### 8.6 Bukti UNIQUE bekerja

```sql
START TRANSACTION;
INSERT INTO keranjang (id_pembeli, id_produk, jumlah) VALUES (5, 30, 1);
INSERT INTO keranjang (id_pembeli, id_produk, jumlah) VALUES (5, 30, 9);  -- gagal duplikat
ROLLBACK;
```

### 8.7 Bukti trigger bekerja

```sql
START TRANSACTION;
SELECT id_penjual, rating_toko FROM penjual WHERE id_penjual IN (1, 2);
INSERT INTO ulasan_produk (id_produk, id_pembeli, rating, komentar)
VALUES (4, 9, 5, 'Uji trigger');
SELECT id_penjual, rating_toko FROM penjual WHERE id_penjual IN (1, 2);
ROLLBACK;
```

### 8.8 Bukti snapshot alamat

```sql
START TRANSACTION;
SELECT id_pesanan, id_alamat, label_alamat, alamat_lengkap FROM pesanan WHERE id_pesanan = 1;
DELETE FROM alamat_pembeli WHERE id_alamat = 1;
SELECT id_pesanan, id_alamat, label_alamat, alamat_lengkap FROM pesanan WHERE id_pesanan = 1;
ROLLBACK;
```

Hasil yang benar: `id_alamat` menjadi NULL, kolom snapshot tetap berisi.

### 8.9 Bukti CASCADE

```sql
START TRANSACTION;
DELETE FROM pesanan WHERE id_pesanan = 2;
SELECT COUNT(*) FROM detail_pesanan WHERE id_pesanan = 2;  -- 0
ROLLBACK;
```

### 8.10 Bukti EXPLAIN

```sql
EXPLAIN SELECT id_produk, nama_produk FROM produk
WHERE id_penjual = 1 AND status_validasi = 'disetujui';
```

Tunjukkan kolom `key` dan `Extra`. Tambah indeks 7.5 bila ingin memperlihatkan perbaikan.

### 8.11 Bukti test otomatis

```powershell
cd "D:\laragon2\www\api_joybite"
php artisan test
```

`tests/Feature/JoyBiteTest.php` memakai `RefreshDatabase` dengan SQLite in-memory, menguji
validasi, checkout, stok, ulasan, dan relasi. Ini bukti skema konsisten dan bisa dibangun
ulang dari migrasi.

### 8.12 Bangun ulang database dari migrasi + seeder (opsional, hati-hati)

```powershell
php artisan migrate:fresh --seed
```

Membersihkan lalu mengisi ulang database `joybite_db`. Jalankan hanya setelah data yang ada
tidak dibutuhkan, atau backup dulu.

---

## 9. Tanya-jawab sidang

**Apa sumber kebenaran skema?**
Migrasi `2026_01_01_000000_create_joybite_tables.php`. Dump `joybite_db.sql` hanya
cadangan hasil ekspor.

**Sudah 3NF?**
Ya untuk data utama. Tidak ada grup berulang (alamat jadi tabel sendiri). Tidak ada
dependensi transitif (nama toko tidak disimpan di produk). Kolom turunan (`subtotal`,
`harga_saat_transaksi`, `rating_toko`) adalah denormalisasi terkontrol untuk riwayat dan
kinerja.

**Mana bukti ACID?**
`CheckoutController::apiCheckout`: `DB::transaction` + `lockForUpdate` + decrement stok
bersyarat + rollback otomatis saat gagal.

**Apa beda CASCADE, SET NULL, RESTRICT di skema ini?**
CASCADE untuk data yang tidak bermakna tanpa induk. SET NULL untuk referensi opsional
(alamat pada pesanan) agar riwayat tetap ada. RESTRICT untuk transaksi keuangan.

**Kenapa uang pakai DECIMAL?**
Butuh dua desimal dan penjumlahan eksak. FLOAT punya galat biner. INT tidak bisa menyimpan
sen.

**Kenapa CHECK ditulis dengan `DB::statement`?**
Blueprint Laravel belum menyediakan API CHECK. Constraint tetap dibuat di database dan
ditegakkan MySQL 8.0.16+.

**Kenapa trigger dan model event dua-duanya?**
Trigger menjaga tulis langsung via SQL di MySQL. Model event menjaga jalur Eloquent dan
menggantikan trigger di SQLite saat test. Keduanya menjalankan rumus yang sama.

**Kenapa tabel jadi 19?**
12 tabel bisnis + 7 tabel infrastruktur Laravel (`migrations`, `sessions`, `cache`,
`cache_locks`, `jobs`, `job_batches`, `failed_jobs`).

**Bagaimana SQL injection dicegah?**
Eloquent/Query Builder memakai PDO prepared statement. Tidak ada penyusunan SQL dari
string input. Validasi input lewat `$request->validate`.

**Kenapa ada UNIQUE di keranjang dan ulasan?**
Keduanya aturan bisnis: satu baris keranjang per produk per pembeli, satu ulasan per produk
per pembeli. Ditegakkan basis data, bukan hanya kode.

**Apa yang belum sempurna?**
API key statis, identitas dari parameter (IDOR), `is_utama` belum tunggal, belum ada UNIQUE
produk per pesanan, indeks komposit belum ada, entitas pembayaran belum terpisah. Semua ada
di bagian 7 dengan solusinya. Menyebut ini menunjukkan evaluasi kritis.

**Kenapa memakai Laragon/MySQL 8.4?**
Lingkungan pengembangan lokal sudah tersedia. MySQL 8.4 mendukung CHECK, trigger, window
function, dan transaksi InnoDB.

---

## 10. Bukti tangkapan layar untuk laporan

1. `SHOW TABLES;` di `joybite_db` (19 tabel).
2. `SHOW CREATE TABLE produk;` dan `SHOW CREATE TABLE pesanan;`.
3. `SHOW TRIGGERS;`.
4. Query 8.1 sampai 8.4.
5. Uji CHECK, UNIQUE, trigger, snapshot, CASCADE (8.5-8.9).
6. `EXPLAIN` sebelum dan sesudah indeks komposit.
7. Hasil `php artisan test`.
8. Halaman aplikasi yang memakai data (menu, keranjang, checkout, validasi admin).
