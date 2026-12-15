<?php

namespace App\Models;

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

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
