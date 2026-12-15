<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\UlasanProduk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Display reviews page.
     */
    public function index(): View
    {
        $products = Produk::where('status_validasi', 'disetujui')
            ->orderBy('nama_produk')
            ->get(['id_produk', 'nama_produk']);

        return view('pembeli.ulasan', compact('products'));
    }

    /**
     * API: Get reviews (optionally by product id).
     */
    public function apiGet(Request $request): JsonResponse
    {
        $idProduk = $request->query('id_produk');

        $reviews = UlasanProduk::with(['produk', 'pembeli.user'])
            ->when($idProduk, fn ($query) => $query->where('id_produk', $idProduk))
            ->orderByDesc('id_ulasan')
            ->get()
            ->map(fn (UlasanProduk $ulasan): array => [
                'id_ulasan' => $ulasan->id_ulasan,
                'id_produk' => $ulasan->id_produk,
                'nama_produk' => $ulasan->produk?->nama_produk,
                'id_pembeli' => $ulasan->id_pembeli,
                'nama_pembeli' => $ulasan->pembeli?->user?->nama ?? 'Pembeli',
                'rating' => $ulasan->rating,
                'komentar' => $ulasan->komentar,
            ])
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $reviews,
        ]);
    }

    /**
     * API: Add review. The seller rating is recalculated by the model event.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'komentar' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $sudahMengulas = UlasanProduk::where('id_produk', $validated['id_produk'])
            ->where('id_pembeli', $validated['id_pembeli'])
            ->exists();

        if ($sudahMengulas) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah mengulas produk ini. Silakan edit ulasan yang sudah ada.',
            ], 422);
        }

        $ulasan = UlasanProduk::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Ulasan berhasil dikirim',
            'data' => $ulasan,
        ]);
    }

    /**
     * API: Update review owned by the buyer.
     */
    public function apiUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_ulasan' => ['required', 'integer', 'exists:ulasan_produk,id_ulasan'],
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'komentar' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        $ulasan = UlasanProduk::where('id_ulasan', $validated['id_ulasan'])
            ->where('id_pembeli', $validated['id_pembeli'])
            ->first();

        if (! $ulasan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ulasan tidak ditemukan atau bukan milik Anda',
            ], 403);
        }

        $ulasan->update([
            'komentar' => $validated['komentar'],
            'rating' => $validated['rating'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Ulasan berhasil diperbarui',
        ]);
    }

    /**
     * API: Delete review owned by the buyer.
     */
    public function apiDestroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id_ulasan');
        $idPembeli = $request->integer('id_pembeli') ?: (int) $request->input('id_pembeli');

        if (! $delId) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID ulasan diperlukan',
            ], 422);
        }

        $deleted = UlasanProduk::where('id_ulasan', $delId)
            ->when($idPembeli, fn ($query) => $query->where('id_pembeli', $idPembeli))
            ->delete();

        if ($deleted) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ulasan berhasil dihapus',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Gagal menghapus ulasan',
        ], 403);
    }
}
