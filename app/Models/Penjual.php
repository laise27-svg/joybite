<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Penjual extends Model
{
    protected $table = 'penjual';

    protected $primaryKey = 'id_penjual';

    protected $fillable = [
        'id_user',
        'nama_toko',
        'deskripsi_toko',
        'tanggal_bergabung',
        'rating_toko',
        'alamat_toko',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bergabung' => 'date',
            'rating_toko' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_penjual', 'id_penjual');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_penjual', 'id_penjual');
    }

    public function ulasan(): HasManyThrough
    {
        return $this->hasManyThrough(
            UlasanProduk::class,
            Produk::class,
            'id_penjual',
            'id_produk',
            'id_penjual',
            'id_produk'
        );
    }

    /**
     * Recalculate and persist the average review rating for this store.
     */
    public function refreshRatingToko(): void
    {
        $average = $this->ulasan()->avg('rating');

        $this->forceFill([
            'rating_toko' => round((float) ($average ?? 0), 2),
        ])->save();
    }
}
