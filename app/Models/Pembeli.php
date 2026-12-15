<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembeli extends Model
{
    protected $table = 'pembeli';

    protected $primaryKey = 'id_pembeli';

    protected $fillable = [
        'id_user',
        'tanggal_lahir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function alamat(): HasMany
    {
        return $this->hasMany(AlamatPembeli::class, 'id_pembeli', 'id_pembeli');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pembeli', 'id_pembeli');
    }

    public function keranjang(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'id_pembeli', 'id_pembeli');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(UlasanProduk::class, 'id_pembeli', 'id_pembeli');
    }
}
