<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display cart and checkout page.
     */
    public function index(Request $request): View
    {
        return view('pembeli.keranjang');
    }

    /**
     * API: Get cart items of one buyer.
     */
    public function apiGet(Request $request): JsonResponse
    {
        $idPembeli = $request->integer('id_pembeli');

        if (! $idPembeli) {
            return response()->json([]);
        }

        $items = Keranjang::with(['produk.penjual'])
            ->where('id_pembeli', $idPembeli)
            ->get()
            ->map(function (Keranjang $item): array {
                $harga = (float) ($item->produk?->harga ?? 0);

                return [
                    'id' => $item->id,
                    'id_produk' => $item->id_produk,
                    'id_penjual' => $item->produk?->id_penjual,
                    'nama_produk' => $item->produk?->nama_produk,
                    'nama_toko' => $item->produk?->penjual?->nama_toko,
                    'harga' => $harga,
                    'gambar' => $item->produk?->gambar,
                    'gambar_url' => $item->produk?->gambarUrl(),
                    'jumlah' => $item->jumlah,
                    'subtotal' => $harga * $item->jumlah,
                ];
            })
            ->values();

        return response()->json($items);
    }

    /**
     * API: Add a product to the cart.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Produk::findOrFail($validated['id_produk']);

        if ($product->status_validasi !== 'disetujui') {
            return response()->json(['message' => 'Produk belum disetujui admin'], 422);
        }

        $jumlah = (int) ($validated['jumlah'] ?? 1);

        $existing = Keranjang::where('id_pembeli', $validated['id_pembeli'])
            ->where('id_produk', $product->id_produk)
            ->first();

        if ($existing) {
            $existing->increment('jumlah', $jumlah);
            $message = 'Jumlah produk berhasil ditambah';
        } else {
            Keranjang::create([
                'id_pembeli' => $validated['id_pembeli'],
                'id_produk' => $product->id_produk,
                'jumlah' => $jumlah,
            ]);
            $message = 'Produk baru berhasil dimasukkan ke keranjang';
        }

        return response()->json(['message' => $message]);
    }

    /**
     * API: Update item quantity in the cart.
     */
    public function apiUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:keranjang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        Keranjang::where('id', $validated['id'])->update(['jumlah' => $validated['jumlah']]);

        return response()->json(['message' => 'Jumlah berhasil diperbarui']);
    }

    /**
     * API: Delete an item from the cart.
     */
    public function apiDestroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id');

        if (! $delId) {
            return response()->json(['message' => 'ID item diperlukan'], 422);
        }

        Keranjang::where('id', $delId)->delete();

        return response()->json(['message' => 'Item berhasil dihapus']);
    }
}
