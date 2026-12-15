<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('nama', 255);
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->string('no_hp', 20)->nullable();
            $table->enum('role', ['admin', 'penjual', 'pembeli']);
            $table->timestamps();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id_admin');
            $table->unsignedInteger('id_user');
            $table->string('level_akses', 50)->default('admin');
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });

        Schema::create('penjual', function (Blueprint $table) {
            $table->increments('id_penjual');
            $table->unsignedInteger('id_user');
            $table->string('nama_toko', 255);
            $table->text('deskripsi_toko')->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->decimal('rating_toko', 3, 2)->default(0);
            $table->text('alamat_toko')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });

        Schema::create('pembeli', function (Blueprint $table) {
            $table->increments('id_pembeli');
            $table->unsignedInteger('id_user');
            $table->date('tanggal_lahir')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });

        Schema::create('alamat_pembeli', function (Blueprint $table) {
            $table->increments('id_alamat');
            $table->unsignedInteger('id_pembeli');
            $table->string('label_alamat', 50)->default('Rumah');
            $table->string('nama_penerima', 255);
            $table->string('no_hp_penerima', 20);
            $table->text('alamat_lengkap');
            $table->boolean('is_utama')->default(false);
            $table->timestamps();

            $table->foreign('id_pembeli')->references('id_pembeli')->on('pembeli')->cascadeOnDelete();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->unsignedInteger('id_penjual');
            $table->string('nama_produk', 255);
            $table->text('deskripsi')->nullable();
            $table->enum('kategori', ['Kue', 'Donat', 'Roti', 'Pastry'])->default('Kue');
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->string('gambar', 255)->nullable();
            $table->enum('status_validasi', ['pending', 'disetujui', 'ditolak', 'revisi'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->foreign('id_penjual')->references('id_penjual')->on('penjual')->cascadeOnDelete();
        });

        Schema::create('promo', function (Blueprint $table) {
            $table->increments('id_promo');
            $table->unsignedInteger('id_penjual');
            $table->unsignedInteger('id_produk')->nullable();
            $table->string('kode', 50);
            $table->decimal('diskon', 12, 2);
            $table->date('berlaku_sampai')->nullable();
            $table->timestamps();

            $table->foreign('id_penjual')->references('id_penjual')->on('penjual')->cascadeOnDelete();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->nullOnDelete();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_pembeli');
            $table->unsignedInteger('id_penjual');
            $table->unsignedInteger('id_alamat')->nullable();
            $table->string('label_alamat', 50)->nullable();
            $table->string('nama_penerima', 255)->nullable();
            $table->string('no_hp_penerima', 20)->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'ditolak'])->default('pending');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();

            $table->foreign('id_pembeli')->references('id_pembeli')->on('pembeli');
            $table->foreign('id_penjual')->references('id_penjual')->on('penjual');
            $table->foreign('id_alamat')->references('id_alamat')->on('alamat_pembeli')->nullOnDelete();
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_produk');
            $table->integer('jumlah');
            $table->decimal('harga_saat_transaksi', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_produk')->references('id_produk')->on('produk');
        });

        Schema::create('ulasan_produk', function (Blueprint $table) {
            $table->increments('id_ulasan');
            $table->unsignedInteger('id_produk');
            $table->unsignedInteger('id_pembeli');
            $table->integer('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['id_produk', 'id_pembeli']);
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete();
            $table->foreign('id_pembeli')->references('id_pembeli')->on('pembeli')->cascadeOnDelete();
        });

        Schema::create('keranjang', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_pembeli');
            $table->unsignedInteger('id_produk');
            $table->integer('jumlah')->default(1);
            $table->timestamps();

            $table->unique(['id_pembeli', 'id_produk']);
            $table->foreign('id_pembeli')->references('id_pembeli')->on('pembeli')->cascadeOnDelete();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->increments('id_notifikasi');
            $table->unsignedInteger('id_user');
            $table->string('judul', 255);
            $table->text('pesan');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();

            $table->index(['id_user', 'dibaca']);
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `produk` ADD CONSTRAINT `chk_produk_harga` CHECK (`harga` > 0)');
            DB::statement('ALTER TABLE `produk` ADD CONSTRAINT `chk_produk_stok` CHECK (`stok` >= 0)');
            DB::statement('ALTER TABLE `ulasan_produk` ADD CONSTRAINT `chk_ulasan_rating` CHECK (`rating` BETWEEN 1 AND 5)');
            DB::statement("ALTER TABLE `pesanan` ADD CONSTRAINT `chk_pesanan_alasan` CHECK (`status` <> 'ditolak' OR `alasan_penolakan` IS NOT NULL)");

            $this->createRatingTriggers();
        }
    }

    /**
     * Keep penjual.rating_toko in sync with ulasan_produk for direct SQL writes.
     * The Eloquent observer covers SQLite tests, where triggers are unavailable.
     */
    private function createRatingTriggers(): void
    {
        $recalc = <<<'SQL'
        UPDATE penjual
        SET rating_toko = (
            SELECT IFNULL(ROUND(AVG(u.rating), 2), 0)
            FROM ulasan_produk u
            JOIN produk p ON p.id_produk = u.id_produk
            WHERE p.id_penjual = v_id_penjual
        )
        WHERE id_penjual = v_id_penjual
        SQL;

        DB::unprepared('DROP TRIGGER IF EXISTS `trg_ulasan_insert`');
        DB::unprepared(<<<SQL
        CREATE TRIGGER `trg_ulasan_insert` AFTER INSERT ON `ulasan_produk`
        FOR EACH ROW
        BEGIN
            DECLARE v_id_penjual INT UNSIGNED;
            SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = NEW.id_produk;
            {$recalc};
        END
        SQL);

        DB::unprepared('DROP TRIGGER IF EXISTS `trg_ulasan_update`');
        DB::unprepared(<<<SQL
        CREATE TRIGGER `trg_ulasan_update` AFTER UPDATE ON `ulasan_produk`
        FOR EACH ROW
        BEGIN
            DECLARE v_id_penjual INT UNSIGNED;
            SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = OLD.id_produk;
            {$recalc};
            SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = NEW.id_produk;
            {$recalc};
        END
        SQL);

        DB::unprepared('DROP TRIGGER IF EXISTS `trg_ulasan_delete`');
        DB::unprepared(<<<SQL
        CREATE TRIGGER `trg_ulasan_delete` AFTER DELETE ON `ulasan_produk`
        FOR EACH ROW
        BEGIN
            DECLARE v_id_penjual INT UNSIGNED;
            SELECT id_penjual INTO v_id_penjual FROM produk WHERE id_produk = OLD.id_produk;
            {$recalc};
        END
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('keranjang');
        Schema::dropIfExists('ulasan_produk');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('promo');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('alamat_pembeli');
        Schema::dropIfExists('pembeli');
        Schema::dropIfExists('penjual');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('users');
    }
};
