<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public const STATUS = ['pending', 'diproses', 'dikirim', 'selesai', 'ditolak'];

    protected $fillable = [
        'id_pembeli',
        'id_penjual',
        'id_alamat',
        'label_alamat',
        'nama_penerima',
        'no_hp_penerima',
        'alamat_lengkap',
        'catatan',
        'total_harga',
        'id_promo',
        'kode_promo',
        'diskon_promo',
        'id_kampanye_promo',
        'kode_kampanye_promo',
        'diskon_kampanye',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'decimal:2',
            'diskon_promo' => 'decimal:2',
            'diskon_kampanye' => 'decimal:2',
        ];
    }

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pembeli::class, 'id_pembeli', 'id_pembeli');
    }

    public function penjual(): BelongsTo
    {
        return $this->belongsTo(Penjual::class, 'id_penjual', 'id_penjual');
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class, 'id_promo', 'id_promo');
    }

    public function kampanyePromo(): BelongsTo
    {
        return $this->belongsTo(KampanyePromo::class, 'id_kampanye_promo', 'id_kampanye_promo');
    }

    public function alamat(): BelongsTo
    {
        return $this->belongsTo(AlamatPembeli::class, 'id_alamat', 'id_alamat');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    /**
     * Shipping address as it was at checkout time.
     *
     * @return array<string, string|null>|null
     */
    public function alamatSnapshot(): ?array
    {
        if ($this->nama_penerima !== null || $this->alamat_lengkap !== null) {
            return [
                'label_alamat' => $this->label_alamat,
                'nama_penerima' => $this->nama_penerima,
                'no_hp_penerima' => $this->no_hp_penerima,
                'alamat_lengkap' => $this->alamat_lengkap,
            ];
        }

        if (! $this->alamat) {
            return null;
        }

        return [
            'label_alamat' => $this->alamat->label_alamat,
            'nama_penerima' => $this->alamat->nama_penerima,
            'no_hp_penerima' => $this->alamat->no_hp_penerima,
            'alamat_lengkap' => $this->alamat->alamat_lengkap,
        ];
    }
}
