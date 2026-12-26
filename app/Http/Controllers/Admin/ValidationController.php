<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ValidationController extends Controller
{
    private const STATUS_VALIDASI = ['pending', 'disetujui', 'ditolak', 'revisi'];

    private const STATUS_MENUNGGU_VALIDASI = ['pending', 'revisi'];

    /**
     * List seller products for admin validation.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $searchQuery = trim($validated['q'] ?? '');

        $productsQuery = Produk::with(['penjual.user']);

        if ($searchQuery !== '') {
            $productsQuery->where(function (Builder $query) use ($searchQuery): void {
                $query->where('nama_produk', 'like', '%'.$searchQuery.'%')
                    ->orWhere('kategori', 'like', '%'.$searchQuery.'%')
                    ->orWhereHas('penjual', function (Builder $sellerQuery) use ($searchQuery): void {
                        $sellerQuery->where('nama_toko', 'like', '%'.$searchQuery.'%')
                            ->orWhereHas('user', function (Builder $userQuery) use ($searchQuery): void {
                                $userQuery->where('nama', 'like', '%'.$searchQuery.'%');
                            });
                    });
            });
        }

        $products = $productsQuery
            ->orderByRaw("CASE status_validasi WHEN 'pending' THEN 0 WHEN 'revisi' THEN 1 WHEN 'ditolak' THEN 2 ELSE 3 END")
            ->orderByDesc('id_produk')
            ->get();
        $pendingCountsByStore = Produk::whereIn('status_validasi', self::STATUS_MENUNGGU_VALIDASI)
            ->select('id_penjual')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('id_penjual')
            ->pluck('total', 'id_penjual');

        return view('admin.validasi', [
            'products' => $products,
            'productGroups' => $products->groupBy('id_penjual')->sortBy(
                fn ($storeProducts): string => mb_strtolower(
                    $storeProducts->first()->penjual?->nama_toko ?? 'Toko tidak diketahui',
                ),
            ),
            'searchQuery' => $searchQuery,
            'pendingCountsByStore' => $pendingCountsByStore,
            'statusOptions' => self::STATUS_VALIDASI,
        ]);
    }

    /**
     * Approve products waiting for validation in one store.
     */
    public function approveStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_penjual' => ['required', 'integer', 'exists:penjual,id_penjual'],
        ]);
        $idPenjual = (int) $validated['id_penjual'];

        $approvedCount = DB::transaction(function () use ($idPenjual): int {
            $products = Produk::with('penjual')
                ->where('id_penjual', $idPenjual)
                ->whereIn('status_validasi', self::STATUS_MENUNGGU_VALIDASI)
                ->lockForUpdate()
                ->get();

            foreach ($products as $product) {
                $this->persistValidation($product, 'disetujui', null);
            }

            return $products->count();
        });

        if ($approvedCount === 0) {
            return redirect()->back()->with('status', 'Tidak ada produk toko ini yang menunggu validasi.');
        }

        return redirect()->back()->with('status', $approvedCount.' produk dari toko ini berhasil disetujui.');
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

        return $this->persistValidation($product, $status, $catatan);
    }

    /**
     * Persist the validation result and notify the seller.
     */
    private function persistValidation(Produk $product, string $status, ?string $catatan): Produk
    {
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
