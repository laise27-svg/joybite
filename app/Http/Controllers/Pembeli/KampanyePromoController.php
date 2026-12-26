<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\KampanyePromo;
use Illuminate\Http\JsonResponse;

class KampanyePromoController extends Controller
{
    public function apiAvailable(): JsonResponse
    {
        $campaigns = KampanyePromo::available()
            ->orderBy('mulai_pada')
            ->orderBy('id_kampanye_promo')
            ->get([
                'id_kampanye_promo',
                'judul',
                'deskripsi',
                'kode',
                'diskon',
                'mulai_pada',
                'berakhir_pada',
            ]);

        return response()->json($campaigns);
    }
}
