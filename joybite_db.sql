-- ========================================================
-- DATABASE JOYBITE (REVISI SESUAI SPESIFIKASI DOSEN)
-- ========================================================
-- Catatan:
-- 1. Identitas user disatukan pada tabel `users` (nama, email, password,
--    no_hp, role), lalu dipecah ke tabel anak `admin`, `penjual`, `pembeli`.
-- 2. Pembeli dapat menyimpan banyak alamat (multi-alamat) dengan label_alamat.
-- 3. Produk memiliki status validasi admin (pending/disetujui/ditolak/revisi)
--    beserta catatan_admin.
-- 4. Pesanan menyimpan snapshot alamat pengiriman (label_alamat, nama_penerima,
--    no_hp_penerima, alamat_lengkap) agar riwayat tetap utuh walau alamat
--    pembeli dihapus. Status ditolak wajib memiliki alasan_penolakan.
-- 5. Detail pesanan menyimpan harga_saat_transaksi dan subtotal.
-- 6. Tersedia tabel `keranjang` dan `notifikasi` untuk mendukung aplikasi.
-- 7. Rating toko dihitung dari rata-rata rating ulasan produk (trigger).
-- 8. Constraint CHECK menjaga rating 1-5, stok >= 0, harga > 0, dan
--    alasan penolakan wajib saat status pesanan ditolak. Satu pembeli hanya
--    boleh mengulas satu produk satu kali.
--
-- Semua password akun contoh: password123
-- ========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id_admin` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `level_akses` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_admin`),
  KEY `admin_id_user_foreign` (`id_user`),
  CONSTRAINT `admin_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `admin` VALUES (1,1,'super_admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(2,2,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(3,3,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(4,4,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(5,5,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(6,6,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(7,7,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(8,8,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(9,9,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(10,10,'admin','2026-12-14 05:49:53','2026-12-14 05:49:53');
DROP TABLE IF EXISTS `alamat_pembeli`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alamat_pembeli` (
  `id_alamat` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pembeli` int unsigned NOT NULL,
  `label_alamat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Rumah',
  `nama_penerima` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp_penerima` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_utama` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_alamat`),
  KEY `alamat_pembeli_id_pembeli_foreign` (`id_pembeli`),
  CONSTRAINT `alamat_pembeli_id_pembeli_foreign` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `alamat_pembeli` VALUES (1,1,'Rumah','Ayu Ningtyas','081400000001','Jl. Melati No. 1, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,1,'Kantor','Ayu Ningtyas','081400000001','Jl. Kenanga No. 11, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,1,'Hadiah','Penerima Hadiah 1','081500000001','Jl. Anggrek No. 21, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,2,'Rumah','Bayu Setiawan','081400000002','Jl. Melati No. 2, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,2,'Kantor','Bayu Setiawan','081400000002','Jl. Kenanga No. 12, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,2,'Hadiah','Penerima Hadiah 2','081500000002','Jl. Anggrek No. 22, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,3,'Rumah','Cindy Amelia','081400000003','Jl. Melati No. 3, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,3,'Kantor','Cindy Amelia','081400000003','Jl. Kenanga No. 13, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,3,'Hadiah','Penerima Hadiah 3','081500000003','Jl. Anggrek No. 23, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,4,'Rumah','Dewo Pratama','081400000004','Jl. Melati No. 4, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(11,4,'Kantor','Dewo Pratama','081400000004','Jl. Kenanga No. 14, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(12,4,'Hadiah','Penerima Hadiah 4','081500000004','Jl. Anggrek No. 24, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(13,5,'Rumah','Elsa Puspita','081400000005','Jl. Melati No. 5, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(14,5,'Kantor','Elsa Puspita','081400000005','Jl. Kenanga No. 15, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(15,5,'Hadiah','Penerima Hadiah 5','081500000005','Jl. Anggrek No. 25, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(16,6,'Rumah','Farhan Maulana','081400000006','Jl. Melati No. 6, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(17,6,'Kantor','Farhan Maulana','081400000006','Jl. Kenanga No. 16, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(18,6,'Hadiah','Penerima Hadiah 6','081500000006','Jl. Anggrek No. 26, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(19,7,'Rumah','Gina Rosalina','081400000007','Jl. Melati No. 7, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(20,7,'Kantor','Gina Rosalina','081400000007','Jl. Kenanga No. 17, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(21,7,'Hadiah','Penerima Hadiah 7','081500000007','Jl. Anggrek No. 27, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(22,8,'Rumah','Hafiz Ramadhan','081400000008','Jl. Melati No. 8, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(23,8,'Kantor','Hafiz Ramadhan','081400000008','Jl. Kenanga No. 18, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(24,8,'Hadiah','Penerima Hadiah 8','081500000008','Jl. Anggrek No. 28, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(25,9,'Rumah','Ika Permatasari','081400000009','Jl. Melati No. 9, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(26,9,'Kantor','Ika Permatasari','081400000009','Jl. Kenanga No. 19, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(27,9,'Hadiah','Penerima Hadiah 9','081500000009','Jl. Anggrek No. 29, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(28,10,'Rumah','Jefri Kurniawan','081400000010','Jl. Melati No. 10, Bandung',1,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(29,10,'Kantor','Jefri Kurniawan','081400000010','Jl. Kenanga No. 20, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(30,10,'Hadiah','Penerima Hadiah 10','081500000010','Jl. Anggrek No. 30, Bandung',0,'2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `id_detail` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` int unsigned NOT NULL,
  `id_produk` int unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `harga_saat_transaksi` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_pesanan_id_pesanan_foreign` (`id_pesanan`),
  KEY `detail_pesanan_id_produk_foreign` (`id_produk`),
  CONSTRAINT `detail_pesanan_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `detail_pesanan` VALUES (1,1,3,1,22000.00,22000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,2,4,2,27000.00,54000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,3,5,2,32000.00,64000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,4,6,3,37000.00,111000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,5,7,3,42000.00,126000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,6,9,1,52000.00,52000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,7,10,1,57000.00,57000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,8,11,2,62000.00,124000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,9,13,2,12000.00,24000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,10,14,3,17000.00,51000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(11,11,15,3,22000.00,66000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(12,12,16,1,27000.00,27000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(13,13,17,1,32000.00,32000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(14,14,18,2,37000.00,74000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(15,15,19,2,42000.00,84000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(16,16,20,3,47000.00,141000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(17,17,21,3,52000.00,156000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(18,18,22,1,57000.00,57000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(19,19,23,1,62000.00,62000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(20,20,24,2,67000.00,134000.00,'2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `keranjang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pembeli` int unsigned NOT NULL,
  `id_produk` int unsigned NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `keranjang_id_pembeli_id_produk_unique` (`id_pembeli`,`id_produk`),
  KEY `keranjang_id_produk_foreign` (`id_produk`),
  CONSTRAINT `keranjang_id_pembeli_foreign` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE,
  CONSTRAINT `keranjang_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000001_create_cache_table',1),(2,'0001_01_01_000002_create_jobs_table',1),(3,'2026_01_01_000000_create_joybite_tables',1),(4,'2026_11_20_071303_create_sessions_table',1);
DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id_notifikasi` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_notifikasi`),
  KEY `notifikasi_id_user_dibaca_index` (`id_user`,`dibaca`),
  CONSTRAINT `notifikasi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `notifikasi` VALUES (1,11,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(2,12,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(3,13,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(4,14,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(5,15,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(6,16,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(7,17,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(8,18,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(9,19,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55'),(10,20,'Selamat datang di JoyBite','Lengkapi produk toko Anda dan tunggu validasi admin.',0,'2026-12-14 05:49:55','2026-12-14 05:49:55');
DROP TABLE IF EXISTS `pembeli`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembeli` (
  `id_pembeli` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pembeli`),
  KEY `pembeli_id_user_foreign` (`id_user`),
  CONSTRAINT `pembeli_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `pembeli` VALUES (1,21,'2006-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,22,'2005-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,23,'2004-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,24,'2003-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,25,'2002-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,26,'2001-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,27,'2000-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,28,'1999-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,29,'1998-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,30,'1997-12-14','2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `penjual`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penjual` (
  `id_penjual` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `nama_toko` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_toko` text COLLATE utf8mb4_unicode_ci,
  `tanggal_bergabung` date DEFAULT NULL,
  `rating_toko` decimal(3,2) NOT NULL DEFAULT '0.00',
  `alamat_toko` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_penjual`),
  KEY `penjual_id_user_foreign` (`id_user`),
  CONSTRAINT `penjual_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `penjual` VALUES (1,11,'Rere Bakery','Kue rumahan dengan resep keluarga.','2025-12-14',3.00,'Jl. Manis No. 1, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(2,12,'Manis Lais','Spesialis donat empuk dan topping melimpah.','2026-01-14',4.50,'Jl. Manis No. 2, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(3,13,'Roti Andita','Roti sobek dan roti manis fresh setiap pagi.','2026-02-14',3.00,'Jl. Manis No. 3, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(4,14,'Pastry Corner','Cromboloni dan pastry butter premium.','2026-03-14',4.67,'Jl. Manis No. 4, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(5,15,'Dapur Bu Tini','Kue basah dan kue ulang tahun custom.','2026-04-14',3.50,'Jl. Manis No. 5, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(6,16,'Donat Ceria','Donat goreng aneka rasa untuk segala acara.','2026-05-14',4.00,'Jl. Manis No. 6, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(7,17,'Roti Bakar 88','Roti bakar manis dan gurih.','2026-06-14',0.00,'Jl. Manis No. 7, Bandung','2026-12-14 05:49:53','2026-12-14 05:49:55'),(8,18,'Sweet Pastry ID','Pastry prancis dengan bahan impor.','2026-07-14',0.00,'Jl. Manis No. 8, Bandung','2026-12-14 05:49:54','2026-12-14 05:49:55'),(9,19,'Kue Nusantara','Kue tradisional dengan sentuhan modern.','2026-08-14',0.00,'Jl. Manis No. 9, Bandung','2026-12-14 05:49:54','2026-12-14 05:49:55'),(10,20,'JoyBite Partner','Official partner store JoyBite.','2026-09-14',0.00,'Jl. Manis No. 10, Bandung','2026-12-14 05:49:54','2026-12-14 05:49:55');
DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id_pesanan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pembeli` int unsigned NOT NULL,
  `id_penjual` int unsigned NOT NULL,
  `id_alamat` int unsigned DEFAULT NULL,
  `label_alamat` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penerima` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp_penerima` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('pending','diproses','dikirim','selesai','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `alasan_penolakan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `pesanan_id_pembeli_foreign` (`id_pembeli`),
  KEY `pesanan_id_penjual_foreign` (`id_penjual`),
  KEY `pesanan_id_alamat_foreign` (`id_alamat`),
  CONSTRAINT `pesanan_id_alamat_foreign` FOREIGN KEY (`id_alamat`) REFERENCES `alamat_pembeli` (`id_alamat`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_id_pembeli_foreign` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`),
  CONSTRAINT `pesanan_id_penjual_foreign` FOREIGN KEY (`id_penjual`) REFERENCES `penjual` (`id_penjual`),
  CONSTRAINT `chk_pesanan_alasan` CHECK (((`status` <> _utf8mb4'ditolak') or (`alasan_penolakan` is not null)))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `pesanan` VALUES (1,1,1,1,'Rumah','Ayu Ningtyas','081400000001','Jl. Melati No. 1, Bandung','Tolong dikemas rapi.',22000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,1,1,1,'Rumah','Ayu Ningtyas','081400000001','Jl. Melati No. 1, Bandung',NULL,54000.00,'diproses',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,2,2,4,'Rumah','Bayu Setiawan','081400000002','Jl. Melati No. 2, Bandung','Tolong dikemas rapi.',64000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,2,2,4,'Rumah','Bayu Setiawan','081400000002','Jl. Melati No. 2, Bandung',NULL,111000.00,'pending',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,3,2,7,'Rumah','Cindy Amelia','081400000003','Jl. Melati No. 3, Bandung','Tolong dikemas rapi.',126000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,3,3,7,'Rumah','Cindy Amelia','081400000003','Jl. Melati No. 3, Bandung',NULL,52000.00,'ditolak','Stok habis saat pesanan masuk.','2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,4,3,10,'Rumah','Dewo Pratama','081400000004','Jl. Melati No. 4, Bandung','Tolong dikemas rapi.',57000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,4,3,10,'Rumah','Dewo Pratama','081400000004','Jl. Melati No. 4, Bandung',NULL,124000.00,'dikirim',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,5,4,13,'Rumah','Elsa Puspita','081400000005','Jl. Melati No. 5, Bandung','Tolong dikemas rapi.',24000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,5,4,13,'Rumah','Elsa Puspita','081400000005','Jl. Melati No. 5, Bandung',NULL,51000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(11,6,4,16,'Rumah','Farhan Maulana','081400000006','Jl. Melati No. 6, Bandung','Tolong dikemas rapi.',66000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(12,6,4,16,'Rumah','Farhan Maulana','081400000006','Jl. Melati No. 6, Bandung',NULL,27000.00,'diproses',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(13,7,5,19,'Rumah','Gina Rosalina','081400000007','Jl. Melati No. 7, Bandung','Tolong dikemas rapi.',32000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(14,7,5,19,'Rumah','Gina Rosalina','081400000007','Jl. Melati No. 7, Bandung',NULL,74000.00,'pending',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(15,8,5,22,'Rumah','Hafiz Ramadhan','081400000008','Jl. Melati No. 8, Bandung','Tolong dikemas rapi.',84000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(16,8,5,22,'Rumah','Hafiz Ramadhan','081400000008','Jl. Melati No. 8, Bandung',NULL,141000.00,'ditolak','Stok habis saat pesanan masuk.','2026-12-14 05:49:54','2026-12-14 05:49:54'),(17,9,6,25,'Rumah','Ika Permatasari','081400000009','Jl. Melati No. 9, Bandung','Tolong dikemas rapi.',156000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(18,9,6,25,'Rumah','Ika Permatasari','081400000009','Jl. Melati No. 9, Bandung',NULL,57000.00,'dikirim',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(19,10,6,28,'Rumah','Jefri Kurniawan','081400000010','Jl. Melati No. 10, Bandung','Tolong dikemas rapi.',62000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(20,10,6,28,'Rumah','Jefri Kurniawan','081400000010','Jl. Melati No. 10, Bandung',NULL,134000.00,'selesai',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id_produk` int unsigned NOT NULL AUTO_INCREMENT,
  `id_penjual` int unsigned NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `kategori` enum('Kue','Donat','Roti','Pastry') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kue',
  `harga` decimal(12,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_validasi` enum('pending','disetujui','ditolak','revisi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_produk`),
  KEY `produk_id_penjual_foreign` (`id_penjual`),
  CONSTRAINT `produk_id_penjual_foreign` FOREIGN KEY (`id_penjual`) REFERENCES `penjual` (`id_penjual`) ON DELETE CASCADE,
  CONSTRAINT `chk_produk_harga` CHECK ((`harga` > 0)),
  CONSTRAINT `chk_produk_stok` CHECK ((`stok` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `produk` VALUES (1,1,'Strawberry Cheesecake','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',12000.00,10,'strawberrycheesecake.jpg','pending',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,1,'Cromboloni Coklat','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',17000.00,11,'cromboloni.jpg','pending',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,1,'Donat Gula Halus','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',22000.00,12,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,1,'Roti Sobek Pandan','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',27000.00,13,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,2,'Tiramisu Cup','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',32000.00,14,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,2,'Donat Matcha','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',37000.00,15,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,2,'Roti Bakar Keju','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',42000.00,16,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,2,'Croissant Butter','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',47000.00,17,'cromboloni.jpg','revisi','Foto produk kurang jelas, mohon unggah ulang.','2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,3,'Kue Lapis Legit','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',52000.00,18,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,3,'Banana Bread','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',57000.00,19,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(11,3,'Choco Lava Cake','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',62000.00,20,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(12,3,'Donat Strawberry','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',67000.00,21,'cromboloni.jpg','ditolak','Gambar tidak sesuai dengan nama produk.','2026-12-14 05:49:54','2026-12-14 05:49:54'),(13,4,'Roti Sosis','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',12000.00,22,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(14,4,'Pain au Chocolat','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',17000.00,23,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(15,4,'Kue Lumpur','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',22000.00,24,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(16,4,'Cinnamon Roll','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',27000.00,25,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(17,5,'Blueberry Muffin','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',32000.00,26,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(18,5,'Donat Tiramisu','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',37000.00,27,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(19,5,'Roti Tawar Gandum','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',42000.00,28,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(20,5,'Eclair Vanilla','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',47000.00,29,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(21,6,'Red Velvet Slice','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',52000.00,30,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(22,6,'Donat Kacang','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',57000.00,31,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(23,6,'Roti Kismis','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',62000.00,32,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(24,6,'Palmier Sugar','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',67000.00,33,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(25,7,'Cheese Roll Cake','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',12000.00,34,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(26,7,'Donat Coklat Kacang','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',17000.00,10,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(27,7,'Roti Keju Manis','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',22000.00,11,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(28,7,'Kouign Amann','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',27000.00,12,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(29,8,'Kue Mangkok','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',32000.00,13,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(30,8,'Brownies Fudge','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',37000.00,14,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(31,8,'Donat Vanilla','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',42000.00,15,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(32,8,'Roti Abon Mayo','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',47000.00,16,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(33,9,'Apple Turnover','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',52000.00,17,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(34,9,'Kue Putri Salju','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',57000.00,18,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(35,9,'Donat Blueberry','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',62000.00,19,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(36,9,'Roti Coklat','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',67000.00,20,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(37,10,'Choux Cream','Dibuat fresh setiap hari dengan bahan pilihan.','Kue',12000.00,21,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(38,10,'Donat Red Velvet','Dibuat fresh setiap hari dengan bahan pilihan.','Donat',17000.00,22,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(39,10,'Roti Pisang','Dibuat fresh setiap hari dengan bahan pilihan.','Roti',22000.00,23,'strawberrycheesecake.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54'),(40,10,'Mille Feuille','Dibuat fresh setiap hari dengan bahan pilihan.','Pastry',27000.00,24,'cromboloni.jpg','disetujui',NULL,'2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `promo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promo` (
  `id_promo` int unsigned NOT NULL AUTO_INCREMENT,
  `id_penjual` int unsigned NOT NULL,
  `id_produk` int unsigned DEFAULT NULL,
  `kode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diskon` decimal(12,2) NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_promo`),
  KEY `promo_id_penjual_foreign` (`id_penjual`),
  KEY `promo_id_produk_foreign` (`id_produk`),
  CONSTRAINT `promo_id_penjual_foreign` FOREIGN KEY (`id_penjual`) REFERENCES `penjual` (`id_penjual`) ON DELETE CASCADE,
  CONSTRAINT `promo_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `promo` VALUES (1,1,4,'HEMAT1',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,2,8,'HEMAT2',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,3,12,'HEMAT3',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,4,16,'HEMAT4',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,5,20,'HEMAT5',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,6,24,'HEMAT6',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,7,28,'HEMAT7',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,8,32,'HEMAT8',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,9,36,'HEMAT9',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,10,40,'HEMAT10',5000.00,'2027-01-14','2026-12-14 05:49:54','2026-12-14 05:49:54');
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `ulasan_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasan_produk` (
  `id_ulasan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_produk` int unsigned NOT NULL,
  `id_pembeli` int unsigned NOT NULL,
  `rating` int NOT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_ulasan`),
  UNIQUE KEY `ulasan_produk_id_produk_id_pembeli_unique` (`id_produk`,`id_pembeli`),
  KEY `ulasan_produk_id_pembeli_foreign` (`id_pembeli`),
  CONSTRAINT `ulasan_produk_id_pembeli_foreign` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_produk_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  CONSTRAINT `chk_ulasan_rating` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `ulasan_produk` VALUES (1,3,1,3,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(2,5,2,4,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(3,7,3,5,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(4,10,4,3,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(5,13,5,4,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(6,14,5,5,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(7,15,6,5,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(8,17,7,3,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(9,19,8,4,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(10,21,9,5,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(11,23,10,3,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54'),(12,24,10,4,'Produk manis dan pengiriman cepat. Recommended!','2026-12-14 05:49:54','2026-12-14 05:49:54');
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_ulasan_insert` AFTER INSERT ON `ulasan_produk` FOR EACH ROW BEGIN
    DECLARE v_id_penjual INT UNSIGNED;
    SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = NEW.id_produk;
    UPDATE penjual
SET rating_toko = (
    SELECT IFNULL(ROUND(AVG(u.rating), 2), 0)
    FROM ulasan_produk u
    JOIN produk p ON p.id_produk = u.id_produk
    WHERE p.id_penjual = v_id_penjual
)
WHERE id_penjual = v_id_penjual;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_ulasan_update` AFTER UPDATE ON `ulasan_produk` FOR EACH ROW BEGIN
    DECLARE v_id_penjual INT UNSIGNED;
    SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = OLD.id_produk;
    UPDATE penjual
SET rating_toko = (
    SELECT IFNULL(ROUND(AVG(u.rating), 2), 0)
    FROM ulasan_produk u
    JOIN produk p ON p.id_produk = u.id_produk
    WHERE p.id_penjual = v_id_penjual
)
WHERE id_penjual = v_id_penjual;
    SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = NEW.id_produk;
    UPDATE penjual
SET rating_toko = (
    SELECT IFNULL(ROUND(AVG(u.rating), 2), 0)
    FROM ulasan_produk u
    JOIN produk p ON p.id_produk = u.id_produk
    WHERE p.id_penjual = v_id_penjual
)
WHERE id_penjual = v_id_penjual;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_ulasan_delete` AFTER DELETE ON `ulasan_produk` FOR EACH ROW BEGIN
    DECLARE v_id_penjual INT UNSIGNED;
    SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = OLD.id_produk;
    UPDATE penjual
SET rating_toko = (
    SELECT IFNULL(ROUND(AVG(u.rating), 2), 0)
    FROM ulasan_produk u
    JOIN produk p ON p.id_produk = u.id_produk
    WHERE p.id_penjual = v_id_penjual
)
WHERE id_penjual = v_id_penjual;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','penjual','pembeli') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `users` VALUES (1,'Andita Putri','admin1@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000001','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(2,'Bagas Prakoso','admin2@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000002','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(3,'Citra Lestari','admin3@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000003','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(4,'Dimas Saputra','admin4@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000004','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(5,'Eka Wulandari','admin5@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000005','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(6,'Fajar Nugroho','admin6@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000006','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(7,'Gita Maharani','admin7@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000007','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(8,'Hendra Wijaya','admin8@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000008','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(9,'Intan Safitri','admin9@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000009','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(10,'Joko Susilo','admin10@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081200000010','admin','2026-12-14 05:49:53','2026-12-14 05:49:53'),(11,'Rere Ayu','penjual1@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000001','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(12,'Laisa Nur','penjual2@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000002','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(13,'Andita Sari','penjual3@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000003','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(14,'Bima Arya','penjual4@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000004','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(15,'Tini Rahayu','penjual5@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000005','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(16,'Cahyo Dono','penjual6@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000006','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(17,'Rizky 88','penjual7@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000007','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(18,'Salsa Pastry','penjual8@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000008','penjual','2026-12-14 05:49:53','2026-12-14 05:49:53'),(19,'Nusa Kue','penjual9@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000009','penjual','2026-12-14 05:49:54','2026-12-14 05:49:54'),(20,'Partner Joy','penjual10@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081300000010','penjual','2026-12-14 05:49:54','2026-12-14 05:49:54'),(21,'Ayu Ningtyas','pembeli1@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000001','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(22,'Bayu Setiawan','pembeli2@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000002','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(23,'Cindy Amelia','pembeli3@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000003','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(24,'Dewo Pratama','pembeli4@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000004','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(25,'Elsa Puspita','pembeli5@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000005','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(26,'Farhan Maulana','pembeli6@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000006','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(27,'Gina Rosalina','pembeli7@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000007','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(28,'Hafiz Ramadhan','pembeli8@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000008','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(29,'Ika Permatasari','pembeli9@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000009','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54'),(30,'Jefri Kurniawan','pembeli10@joybite.test','$2y$12$sW1rcICVsVXMY2zk3eKr8.3ro9cvC1fey1or93byQFDD.uxwCgERa','081400000010','pembeli','2026-12-14 05:49:54','2026-12-14 05:49:54');

SET FOREIGN_KEY_CHECKS = 1;
