<?php

namespace App\Models;

use Database\Factories\KampanyePromoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KampanyePromo extends Model
{
    /** @use HasFactory<KampanyePromoFactory> */
    use HasFactory;

    protected $table = 'kampanye_promo';

    protected $primaryKey = 'id_kampanye_promo';

    protected $fillable = [
        'judul',
        'deskripsi',
        'kode',
        'diskon',
        'mulai_pada',
        'berakhir_pada',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'diskon' => 'decimal:2',
            'mulai_pada' => 'date',
            'berakhir_pada' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAvailable(Builder $query): void
    {
        $query
            ->where('aktif', true)
            ->where('diskon', '>', 0)
            ->where('diskon', '<=', 100)
            ->whereDate('mulai_pada', '<=', today())
            ->whereDate('berakhir_pada', '>=', today());
    }
}
