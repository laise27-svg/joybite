<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /**
     * API: List promos created by one seller (or all when unfiltered).
     */
    public function index(Request $request): JsonResponse
    {
        $idPenjual = $request->integer('id_penjual');

        $promos = Promo::with('produk:id_produk,id_penjual,nama_produk,status_validasi')
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->orderByDesc('id_promo')
            ->get()
            ->map(fn (Promo $promo): array => [
                'id_promo' => $promo->id_promo,
                'id_penjual' => $promo->id_penjual,
                'id_produk' => $promo->id_produk,
                'nama_produk' => $promo->produk?->nama_produk,
                'status_validasi_produk' => $promo->produk?->status_validasi,
                'kode' => $promo->kode,
                'diskon' => (float) $promo->diskon,
                'berlaku_sampai' => $promo->berlaku_sampai?->toDateString(),
            ])
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $promos,
        ]);
    }

    /**
     * API: Create a new promo for a product owned by the seller.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePromo($request, true);

        $productExistsForSeller = Produk::where('id_produk', $validated['id_produk'])
            ->where('id_penjual', $validated['id_penjual'])
            ->exists();

        if (! $productExistsForSeller) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan atau bukan milik toko Anda',
            ], 403);
        }

        $promo = Promo::create([
            'id_penjual' => $validated['id_penjual'],
            'id_produk' => $validated['id_produk'],
            'kode' => strtoupper(trim($validated['kode'])),
            'diskon' => $validated['diskon'],
            'berlaku_sampai' => $validated['berlaku_sampai'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Promo berhasil ditambahkan',
            'data' => $promo,
        ]);
    }

    /**
     * API: Update a promo owned by the seller.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $this->validatePromo($request, false);

        $promo = Promo::where('id_promo', $validated['id_promo'])
            ->where('id_penjual', $validated['id_penjual'])
            ->first();

        if (! $promo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Promo tidak ditemukan atau bukan milik toko Anda',
            ], 403);
        }

        $productExistsForSeller = Produk::where('id_produk', $validated['id_produk'])
            ->where('id_penjual', $validated['id_penjual'])
            ->exists();

        if (! $productExistsForSeller) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan atau bukan milik toko Anda',
            ], 403);
        }

        $promo->update([
            'id_produk' => $validated['id_produk'],
            'kode' => strtoupper(trim($validated['kode'])),
            'diskon' => $validated['diskon'],
            'berlaku_sampai' => $validated['berlaku_sampai'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Promo berhasil diperbarui',
            'data' => $promo,
        ]);
    }

    /**
     * API: Delete a promo owned by the seller.
     */
    public function destroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id_promo');
        $idPenjual = (int) ($request->input('id_penjual') ?? $request->query('id_penjual', 0));

        if (! $delId) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID promo diperlukan',
            ], 422);
        }

        $promo = Promo::where('id_promo', $delId)
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->first();

        if (! $promo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Promo tidak ditemukan atau bukan milik toko Anda',
            ], 403);
        }

        $promo->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Promo berhasil dihapus',
        ]);
    }

    /**
     * Validate the promo payload shared by store and update.
     *
     * @return array<string, mixed>
     */
    private function validatePromo(Request $request, bool $creating): array
    {
        $rules = [
            'id_penjual' => ['required', 'integer', 'exists:penjual,id_penjual'],
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'kode' => ['required', 'string', 'max:50'],
            'diskon' => ['required', 'numeric', 'gt:0', 'max:100'],
            'berlaku_sampai' => ['nullable', 'date'],
        ];

        if (! $creating) {
            $rules['id_promo'] = ['required', 'integer', 'exists:promo,id_promo'];
        }

        return $request->validate($rules);
    }
}
