<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ValidationController extends Controller
{
    private const STATUS_VALIDASI = ['pending', 'disetujui', 'ditolak', 'revisi'];

    /**
     * Monolithic Web: List seller products waiting for admin validation.
     */
    public function index(): View
    {
        $products = Produk::with(['penjual.user'])
            ->orderByRaw("CASE status_validasi WHEN 'pending' THEN 0 WHEN 'revisi' THEN 1 WHEN 'ditolak' THEN 2 ELSE 3 END")
            ->orderByDesc('id_produk')
            ->get();

        return view('admin.validasi', [
            'products' => $products,
            'statusOptions' => self::STATUS_VALIDASI,
        ]);
    }

    /**
     * Monolithic Web: Approve, reject, or send a product back for revision.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'status_validasi' => ['required', Rule::in(self::STATUS_VALIDASI)],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->applyValidation(
            (int) $validated['id_produk'],
            $validated['status_validasi'],
            $validated['catatan_admin'] ?? null,
        );

        return redirect()->back();
    }

    /**
     * Delete a submitted product is no longer allowed. This keeps the route alive.
     */
    public function destroy(Request $request, $id = null): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * API: Get all products with validation status.
     */
    public function apiGet(): JsonResponse
    {
        $products = Produk::with('penjual.user')->orderByDesc('id_produk')->get();

        return response()->json($products);
    }

    /**
     * API: Submit a validation decision.
     */
    public function apiStore(Request $request): JsonResponse
    {
        return $this->apiUpdate($request);
    }

    /**
     * API: Update validation status and admin note.
     */
    public function apiUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'status_validasi' => ['required', Rule::in(self::STATUS_VALIDASI)],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);

        $product = $this->applyValidation(
            (int) $validated['id_produk'],
            $validated['status_validasi'],
            $validated['catatan_admin'] ?? null,
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Status validasi diperbarui',
            'data' => $product,
        ]);
    }

    /**
     * API: Delete is not permitted for validation records.
     */
    public function apiDestroy(Request $request, $id = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Produk penjual tidak boleh dihapus dari menu validasi',
        ], 422);
    }

    /**
     * Persist the validation result and notify the seller.
     */
    private function applyValidation(int $idProduk, string $status, ?string $catatan): Produk
    {
        $product = Produk::with('penjual.user')->findOrFail($idProduk);

        $product->update([
            'status_validasi' => $status,
            'catatan_admin' => $catatan,
        ]);

        $idUserPenjual = $product->penjual?->id_user;

        if ($idUserPenjual && $status !== 'disetujui') {
            Notifikasi::create([
                'id_user' => $idUserPenjual,
                'judul' => $status === 'ditolak' ? 'Produk ditolak' : 'Produk perlu revisi',
                'pesan' => sprintf(
                    'Produk "%s" berstatus %s. Catatan admin: %s',
                    $product->nama_produk,
                    $status,
                    $catatan ?: '-',
                ),
            ]);
        }

        if ($idUserPenjual && $status === 'disetujui') {
            Notifikasi::create([
                'id_user' => $idUserPenjual,
                'judul' => 'Produk disetujui',
                'pesan' => sprintf('Produk "%s" sudah tampil di etalase.', $product->nama_produk),
            ]);
        }

        return $product;
    }
}
