<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\KampanyePromo;
use App\Models\Keranjang;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::available()
            ->with(['penjual:id_penjual,nama_toko', 'produk:id_produk,id_penjual,nama_produk,gambar'])
            ->orderBy('id_penjual')
            ->orderBy('id_produk')
            ->get();
        $campaigns = KampanyePromo::available()
            ->orderBy('mulai_pada')
            ->orderBy('id_kampanye_promo')
            ->get();

        return view('pembeli.promo', compact('campaigns', 'promos'));
    }

    public function apiAvailable(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
        ]);

        $cart = Keranjang::with('produk.penjual')
            ->where('id_pembeli', $validated['id_pembeli'])
            ->get()
            ->filter(fn (Keranjang $item): bool => $item->produk?->status_validasi === 'disetujui');

        $itemsBySeller = $cart->groupBy(fn (Keranjang $item): int => (int) $item->produk->id_penjual);

        $promos = Promo::available()
            ->with(['penjual:id_penjual,nama_toko', 'produk:id_produk,id_penjual,nama_produk'])
            ->whereIn('id_penjual', $itemsBySeller->keys())
            ->whereIn('id_produk', $cart->pluck('id_produk')->unique())
            ->orderBy('id_promo')
            ->get();

        $groups = $itemsBySeller->map(function ($items, int|string $idPenjual) use ($promos): array {
            $sellerPromos = $promos
                ->where('id_penjual', (int) $idPenjual)
                ->map(function (Promo $promo) use ($items): array {
                    $eligibleSubtotal = $items
                        ->filter(fn (Keranjang $item): bool => (int) $item->id_produk === (int) $promo->id_produk)
                        ->sum(fn (Keranjang $item): float => (float) $item->produk->harga * $item->jumlah);

                    return [
                        'id_promo' => $promo->id_promo,
                        'id_produk' => $promo->id_produk,
                        'nama_produk' => $promo->produk?->nama_produk,
                        'kode' => $promo->kode,
                        'diskon' => (float) $promo->diskon,
                        'perkiraan_potongan' => round($eligibleSubtotal * (float) $promo->diskon / 100, 2),
                        'berlaku_sampai' => $promo->berlaku_sampai?->toDateString(),
                    ];
                })
                ->values();

            return [
                'id_penjual' => (int) $idPenjual,
                'nama_toko' => $items->first()->produk->penjual?->nama_toko ?? 'Toko',
                'promos' => $sellerPromos,
            ];
        })->values();

        return response()->json($groups);
    }
}
