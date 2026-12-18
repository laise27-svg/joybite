<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class DessertController extends Controller
{
    /**
     * API: Get the product list of one seller.
     */
    public function index(Request $request): JsonResponse
    {
        $idPenjual = $request->integer('id_penjual');

        $products = Produk::withAvg('ulasan as rating_rata', 'rating')
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->orderByDesc('id_produk')
            ->get()
            ->map(fn (Produk $product): array => [
                'id_produk' => $product->id_produk,
                'nama_produk' => $product->nama_produk,
                'nama_dessert' => $product->nama_produk,
                'deskripsi' => $product->deskripsi,
                'kategori' => $product->kategori,
                'harga' => (float) $product->harga,
                'stok' => $product->stok,
                'gambar' => $product->gambar,
                'gambar_url' => $product->gambarUrl(),
                'status_validasi' => $product->status_validasi,
                'catatan_admin' => $product->catatan_admin,
                'rating' => round((float) ($product->rating_rata ?? 0), 1),
            ])
            ->values();

        if ($products->isEmpty()) {
            return response()->json([
                'status' => 'empty',
                'message' => 'Produk belum ada',
                'data' => [],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ]);
    }

    /**
     * API: Create a new product. Always submitted as pending validation.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProduct($request, true);
        $gambar = $this->storeImage($request);

        $product = Produk::create([
            'id_penjual' => $validated['id_penjual'],
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $gambar,
            'status_validasi' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diajukan dan menunggu validasi admin',
            'data' => $product,
        ]);
    }

    /**
     * API: Update a product owned by the seller.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $this->validateProduct($request, false);

        $product = Produk::where('id_produk', $validated['id_produk'])
            ->where('id_penjual', $validated['id_penjual'])
            ->first();

        if (! $product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan atau bukan milik Anda',
            ], 403);
        }

        $gambar = $this->storeImage($request);

        $product->update([
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $gambar ?? $product->gambar,
            'status_validasi' => 'pending',
            'catatan_admin' => null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diperbarui dan menunggu validasi ulang admin!',
            'data' => $product,
        ]);
    }

    /**
     * API: Delete a product owned by the seller.
     */
    public function destroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id_produk');
        $idPenjual = (int) ($request->input('id_penjual') ?? $request->query('id_penjual', 0));

        $product = Produk::where('id_produk', $delId)
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->first();

        if (! $product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus produk',
            ], 403);
        }

        if ($product->detailPesanan()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat pesanan. Ubah stok menjadi 0 untuk menonaktifkannya.',
            ], 422);
        }

        $idPenjualProduk = $product->id_penjual;
        $product->delete();

        Penjual::find($idPenjualProduk)?->refreshRatingToko();

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus!',
        ]);
    }

    /**
     * Validate the product payload shared by store and update.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, bool $creating): array
    {
        $rules = [
            'id_penjual' => ['required', 'integer', 'exists:penjual,id_penjual'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'kategori' => ['required', Rule::in(Produk::KATEGORI)],
            'harga' => ['required', 'numeric', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if (! $creating) {
            $rules['id_produk'] = ['required', 'integer', 'exists:produk,id_produk'];
        }

        return $request->validate($rules);
    }

    /**
     * Store an uploaded product image in the public images folder.
     */
    private function storeImage(Request $request): ?string
    {
        $file = $request->file('gambar');

        if (! $file instanceof UploadedFile) {
            return null;
        }

        $file->move(public_path('images'), $file->hashName());

        return $file->hashName();
    }
}
