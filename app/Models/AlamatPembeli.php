<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlamatPembeli extends Model
{
    protected $table = 'alamat_pembeli';

    protected $primaryKey = 'id_alamat';

    protected $fillable = [
        'id_pembeli',
        'label_alamat',
        'nama_penerima',
        'no_hp_penerima',
        'alamat_lengkap',
        'is_utama',
    ];

    protected function casts(): array
    {
        return [
            'is_utama' => 'boolean',
        ];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id_pembeli');
    }
}
