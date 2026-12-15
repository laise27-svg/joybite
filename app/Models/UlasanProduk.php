<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UlasanProduk extends Model
{
    protected $table = 'ulasan_produk';

    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'id_produk',
        'id_pembeli',
        'rating',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        $refresh = function (UlasanProduk $ulasan): void {
            $ulasan->produk?->penjual?->refreshRatingToko();
        };

        static::saved($refresh);
        static::deleted($refresh);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id_pembeli');
    }
}
