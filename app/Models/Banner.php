<?php

namespace App\Models;

use Database\Factories\BannerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    /** @use HasFactory<BannerFactory> */
    use HasFactory;

    protected $table = 'banner';

    protected $primaryKey = 'id_banner';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'link_url',
        'urutan',
        'mulai_pada',
        'berakhir_pada',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'mulai_pada' => 'date',
            'berakhir_pada' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public function scopeAvailable(Builder $query): void
    {
        $query
            ->where('aktif', true)
            ->where(function (Builder $query): void {
                $query->whereNull('mulai_pada')
                    ->orWhereDate('mulai_pada', '<=', today());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('berakhir_pada')
                    ->orWhereDate('berakhir_pada', '>=', today());
            });
    }

    public function gambarUrl(): string
    {
        return asset('images/'.$this->gambar);
    }
}
