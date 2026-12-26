<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoreProfileController extends Controller
{
    /**
     * API: Get store profiles (optionally filtered by id_penjual or id_user).
     */
    public function index(Request $request): JsonResponse
    {
        $idPenjual = $request->integer('id_penjual');
        $idUser = $request->integer('id_user');

        $profiles = Penjual::with('user:id_user,nama,email,no_hp')
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->when($idUser, fn ($query) => $query->where('id_user', $idUser))
            ->orderByDesc('id_penjual')
            ->get()
            ->map(fn (Penjual $seller): array => [
                'id_penjual' => $seller->id_penjual,
                'id_user' => $seller->id_user,
                'nama_pemilik' => $seller->user?->nama,
                'email' => $seller->user?->email,
                'no_hp' => $seller->user?->no_hp,
                'nama_toko' => $seller->nama_toko,
                'deskripsi_toko' => $seller->deskripsi_toko,
                'alamat_toko' => $seller->alamat_toko,
                'tanggal_bergabung' => $seller->tanggal_bergabung?->toDateString(),
                'rating_toko' => (float) $seller->rating_toko,
            ])
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $profiles,
        ]);
    }

    /**
     * API: Create a store profile for a user who does not have one yet.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_user' => ['required', 'integer', 'exists:users,id_user'],
            'nama_toko' => ['required', 'string', 'max:255'],
            'deskripsi_toko' => ['nullable', 'string', 'max:2000'],
            'alamat_toko' => ['nullable', 'string', 'max:1000'],
            'tanggal_bergabung' => ['nullable', 'date'],
        ]);

        if (Penjual::where('id_user', $validated['id_user'])->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profil toko untuk user ini sudah ada.',
            ], 422);
        }

        $seller = Penjual::create([
            'id_user' => $validated['id_user'],
            'nama_toko' => $validated['nama_toko'],
            'deskripsi_toko' => $validated['deskripsi_toko'] ?? null,
            'alamat_toko' => $validated['alamat_toko'] ?? null,
            'tanggal_bergabung' => $validated['tanggal_bergabung'] ?? now()->toDateString(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Profil toko berhasil dibuat',
            'data' => $seller,
        ]);
    }

    /**
     * API: Update a store profile owned by the user.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_penjual' => ['required', 'integer', 'exists:penjual,id_penjual'],
            'id_user' => ['required', 'integer', 'exists:users,id_user'],
            'nama_toko' => ['required', 'string', 'max:255'],
            'deskripsi_toko' => ['nullable', 'string', 'max:2000'],
            'alamat_toko' => ['nullable', 'string', 'max:1000'],
        ]);

        $seller = Penjual::where('id_penjual', $validated['id_penjual'])
            ->where('id_user', $validated['id_user'])
            ->first();

        if (! $seller) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profil toko tidak ditemukan atau bukan milik Anda',
            ], 403);
        }

        $seller->update([
            'nama_toko' => $validated['nama_toko'],
            'deskripsi_toko' => $validated['deskripsi_toko'] ?? null,
            'alamat_toko' => $validated['alamat_toko'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Profil toko berhasil diperbarui',
            'data' => $seller,
        ]);
    }

    /**
     * API: Delete a store profile when it has no order history.
     */
    public function destroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id_penjual');
        $idUser = (int) ($request->input('id_user') ?? $request->query('id_user', 0));

        if (! $delId) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID penjual diperlukan',
            ], 422);
        }

        if ($idUser <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'ID user pemilik toko diperlukan',
            ], 422);
        }

        $seller = Penjual::where('id_penjual', $delId)
            ->where('id_user', $idUser)
            ->first();

        if (! $seller) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profil toko tidak ditemukan atau bukan milik Anda',
            ], 403);
        }

        if ($seller->pesanan()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profil toko tidak dapat dihapus karena sudah memiliki riwayat pesanan.',
            ], 422);
        }

        $seller->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Profil toko berhasil dihapus',
        ]);
    }
}
