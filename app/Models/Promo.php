<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promo extends Model
{
    protected $table = 'promo';

    protected $primaryKey = 'id_promo';

    protected $fillable = [
        'id_penjual',
        'id_produk',
        'kode',
        'diskon',
        'berlaku_sampai',
    ];

    protected function casts(): array
    {
        return [
            'diskon' => 'decimal:2',
            'berlaku_sampai' => 'date',
        ];
    }

    public function scopeAvailable(Builder $query): void
    {
        $query
            ->whereNotNull('id_produk')
            ->where('diskon', '>', 0)
            ->where('diskon', '<=', 100)
            ->where(function (Builder $query): void {
                $query->whereNull('berlaku_sampai')
                    ->orWhereDate('berlaku_sampai', '>=', today());
            })
            ->whereHas('produk', function (Builder $query): void {
                $query->whereColumn('produk.id_penjual', 'promo.id_penjual')
                    ->where('status_validasi', 'disetujui');
            });
    }

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
