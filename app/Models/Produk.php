<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_penjual',
        'nama_produk',
        'deskripsi',
        'kategori',
        'harga',
        'stok',
        'gambar',
        'status_validasi',
        'catatan_admin',
    ];

    public const KATEGORI = ['Kue', 'Donat', 'Roti', 'Pastry'];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function gambarUrl(): ?string
    {
        $gambar = $this->gambar;

        if (! is_string($gambar) || $gambar === '') {
            return null;
        }

        $scheme = parse_url($gambar, PHP_URL_SCHEME);

        if (
            filter_var($gambar, FILTER_VALIDATE_URL) !== false
            && is_string($scheme)
            && in_array(strtolower($scheme), ['http', 'https'], true)
        ) {
            return $gambar;
        }

        return asset('images/'.$gambar);
    }

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(UlasanProduk::class, 'id_produk', 'id_produk');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function promo(): HasMany
    {
        return $this->hasMany(Promo::class, 'id_produk', 'id_produk');
    }
}
