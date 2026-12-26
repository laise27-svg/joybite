<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\AlamatPembeli;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    /**
     * API: List saved addresses of one buyer.
     */
    public function apiGet(Request $request): JsonResponse
    {
        $idPembeli = $request->integer('id_pembeli');

        if (! $idPembeli) {
            return response()->json([]);
        }

        return response()->json(
            AlamatPembeli::where('id_pembeli', $idPembeli)
                ->orderByDesc('is_utama')
                ->orderBy('id_alamat')
                ->get()
        );
    }

    /**
     * API: Save a new delivery address for the buyer.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'label_alamat' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp_penerima' => ['required', 'string', 'max:20'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'is_utama' => ['nullable', 'boolean'],
        ]);

        $alamat = DB::transaction(function () use ($validated): AlamatPembeli {
            $isUtama = (bool) ($validated['is_utama'] ?? false);

            if ($isUtama) {
                AlamatPembeli::where('id_pembeli', $validated['id_pembeli'])->update(['is_utama' => false]);
            }

            return AlamatPembeli::create([
                'id_pembeli' => $validated['id_pembeli'],
                'label_alamat' => $validated['label_alamat'],
                'nama_penerima' => $validated['nama_penerima'],
                'no_hp_penerima' => $validated['no_hp_penerima'],
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'is_utama' => $isUtama,
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Alamat berhasil disimpan',
            'data' => $alamat,
        ]);
    }

    /**
     * API: Update an existing address.
     */
    public function apiUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_alamat' => ['required', 'integer', 'exists:alamat_pembeli,id_alamat'],
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'label_alamat' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp_penerima' => ['required', 'string', 'max:20'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'is_utama' => ['nullable', 'boolean'],
        ]);

        $alamat = AlamatPembeli::where('id_alamat', $validated['id_alamat'])
            ->where('id_pembeli', $validated['id_pembeli'])
            ->first();

        if (! $alamat) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alamat tidak ditemukan',
            ], 404);
        }

        DB::transaction(function () use ($alamat, $validated): void {
            $isUtama = (bool) ($validated['is_utama'] ?? false);

            if ($isUtama) {
                AlamatPembeli::where('id_pembeli', $alamat->id_pembeli)->update(['is_utama' => false]);
            }

            $alamat->update([
                'label_alamat' => $validated['label_alamat'],
                'nama_penerima' => $validated['nama_penerima'],
                'no_hp_penerima' => $validated['no_hp_penerima'],
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'is_utama' => $isUtama,
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Alamat berhasil diperbarui',
            'data' => $alamat,
        ]);
    }

    /**
     * API: Delete an address.
     */
    public function apiDestroy(Request $request, $id = null): JsonResponse
    {
        $delId = $id ?? $request->query('id') ?? $request->input('id_alamat');
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
        ]);

        if (! $delId) {
            return response()->json(['status' => 'error', 'message' => 'ID alamat diperlukan'], 422);
        }

        $deleted = AlamatPembeli::where('id_alamat', $delId)
            ->where('id_pembeli', $validated['id_pembeli'])
            ->delete();

        if (! $deleted) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alamat tidak ditemukan',
            ], 404);
        }

        return response()->json(['status' => 'success', 'message' => 'Alamat berhasil dihapus']);
    }
}
