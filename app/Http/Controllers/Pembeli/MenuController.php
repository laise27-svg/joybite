<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Penjual;
use App\Models\Produk;
use App\Models\Promo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Display approved product details for buyers.
     */
    public function show(int $id): View
    {
        $product = Produk::query()
            ->with([
                'penjual',
                'promo' => function ($query): void {
                    $query->available()
                        ->orderByDesc('id_promo');
                },
                'ulasan' => function ($query): void {
                    $query->with('pembeli.user')->latest();
                },
            ])
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('status_validasi', 'disetujui')
            ->findOrFail($id);

        $averageRating = $product->ulasan_avg_rating !== null
            ? round((float) $product->ulasan_avg_rating, 1)
            : 0.0;

        return view('pembeli.detail_produk', [
            'product' => $product,
            'activePromo' => $product->promo->first(),
            'averageRating' => $averageRating,
        ]);
    }

    /**
     * Display buyer menu page, optionally scoped to one store preview.
     */
    public function index(Request $request): View
    {
        $previewSellerId = $request->integer('toko');

        return view('pembeli.menu', [
            'previewSellerId' => $previewSellerId ?: null,
            'previewSeller' => $previewSellerId ? Penjual::find($previewSellerId) : null,
            'isPreviewMode' => $previewSellerId > 0 && $request->boolean('preview'),
            'promoBanner' => $this->promoBanner($previewSellerId ?: null),
            'banners' => $previewSellerId
                ? collect()
                : Banner::available()->orderBy('urutan')->orderBy('id_banner')->get(),
        ]);
    }

    /**
     * Display one seller storefront from the buyer point of view.
     */
    public function storefront(Request $request, int $idPenjual): View
    {
        return view('pembeli.menu', [
            'previewSellerId' => $idPenjual,
            'previewSeller' => Penjual::with('user')->findOrFail($idPenjual),
            'isPreviewMode' => $request->boolean('preview') || $request->is('penjual/*'),
            'promoBanner' => $this->promoBanner($idPenjual),
            'banners' => collect(),
        ]);
    }

    private function promoBanner(?int $idPenjual): ?Promo
    {
        return Promo::available()
            ->with(['penjual:id_penjual,nama_toko', 'produk:id_produk,nama_produk,gambar'])
            ->when($idPenjual, fn (Builder $query) => $query->where('id_penjual', $idPenjual))
            ->orderBy('id_promo')
            ->first();
    }

    /**
     * API: Get or search approved products, filtered by category, price, store, or keyword.
     */
    public function apiGetOrSearch(Request $request): JsonResponse
    {
        $keyword = trim((string) ($request->input('keyword') ?? $request->query('keyword', '')));
        $kategori = (string) ($request->input('kategori') ?? $request->query('kategori', ''));
        $isAllCategories = $kategori === '' || in_array(strtolower($kategori), ['all', 'semua'], true);
        $maxHarga = $request->input('max_harga') ?? $request->query('max_harga');
        $idPenjual = $request->input('id_penjual') ?? $request->query('id_penjual');

        $products = Produk::query()
            ->with('penjual')
            ->withAvg('ulasan as rating_rata', 'rating')
            ->where('status_validasi', 'disetujui')
            ->when(! $isAllCategories, function (Builder $query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->when(is_numeric($maxHarga), function (Builder $query) use ($maxHarga): void {
                $query->where('harga', '<=', (float) $maxHarga);
            })
            ->when(is_numeric($idPenjual), function (Builder $query) use ($idPenjual): void {
                $query->where('id_penjual', (int) $idPenjual);
            })
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $query->where(function (Builder $sub) use ($keyword): void {
                    $sub->where('nama_produk', 'like', "%{$keyword}%")
                        ->orWhere('deskripsi', 'like', "%{$keyword}%")
                        ->orWhere('kategori', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('id_produk')
            ->get()
            ->map(function (Produk $product): array {
                $ratingProduk = $product->rating_rata !== null
                    ? round((float) $product->rating_rata, 1)
                    : (float) ($product->penjual?->rating_toko ?? 0);

                return [
                    'id_produk' => $product->id_produk,
                    'id_penjual' => $product->id_penjual,
                    'nama_produk' => $product->nama_produk,
                    'deskripsi' => $product->deskripsi,
                    'kategori' => $product->kategori,
                    'harga' => (float) $product->harga,
                    'stok' => $product->stok,
                    'gambar' => $product->gambar,
                    'gambar_url' => $product->gambarUrl(),
                    'status_validasi' => $product->status_validasi,
                    'rating' => $ratingProduk,
                    'penjual' => [
                        'id_penjual' => $product->penjual?->id_penjual,
                        'nama_toko' => $product->penjual?->nama_toko,
                        'deskripsi_toko' => $product->penjual?->deskripsi_toko,
                        'alamat_toko' => $product->penjual?->alamat_toko,
                        'rating_toko' => (float) ($product->penjual?->rating_toko ?? 0),
                    ],
                ];
            })
            ->values();

        return response()->json($products);
    }
}
