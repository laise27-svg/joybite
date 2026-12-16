<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    /**
     * API: List incoming orders with item details and shipping address.
     */
    public function index(Request $request): JsonResponse
    {
        $idPenjual = $request->integer('id_penjual');

        $orders = Pesanan::with(['pembeli.user', 'alamat', 'detail.produk'])
            ->when($idPenjual, fn ($query) => $query->where('id_penjual', $idPenjual))
            ->orderByDesc('id_pesanan')
            ->get()
            ->map(fn (Pesanan $order): array => [
                'id_pesanan' => $order->id_pesanan,
                'nama_pembeli' => $order->pembeli?->user?->nama ?? 'Pembeli',
                'no_hp_pembeli' => $order->pembeli?->user?->no_hp,
                'total_harga' => (float) $order->total_harga,
                'kode_promo' => $order->kode_promo,
                'diskon_promo' => (float) $order->diskon_promo,
                'status' => $order->status,
                'alasan_penolakan' => $order->alasan_penolakan,
                'catatan' => $order->catatan,
                'tanggal' => optional($order->created_at)->format('d-m-Y H:i'),
                'alamat' => $order->alamatSnapshot(),
                'items' => $order->detail->map(fn (DetailPesanan $detail): array => [
                    'nama_produk' => $detail->produk?->nama_produk,
                    'jumlah' => $detail->jumlah,
                    'harga_satuan' => (float) $detail->harga_saat_transaksi,
                    'subtotal' => (float) $detail->subtotal,
                ])->values(),
            ])
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    /**
     * API: Update order status. Rejection requires a reason.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pesanan' => ['required', 'integer', 'exists:pesanan,id_pesanan'],
            'id_penjual' => ['required', 'integer', 'exists:penjual,id_penjual'],
            'status' => ['required', Rule::in(Pesanan::STATUS)],
            'alasan_penolakan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'ditolak' && empty($validated['alasan_penolakan'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alasan penolakan wajib diisi',
            ], 422);
        }

        $order = Pesanan::where('id_pesanan', $validated['id_pesanan'])
            ->where('id_penjual', $validated['id_penjual'])
            ->first();

        if (! $order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan atau bukan milik toko Anda',
            ], 403);
        }

        $order->update([
            'status' => $validated['status'],
            'alasan_penolakan' => $validated['status'] === 'ditolak'
                ? $validated['alasan_penolakan']
                : null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status pesanan diperbarui',
            'data' => $order,
        ]);
    }

    /**
     * API: Deleting orders is not allowed. History must stay intact.
     */
    public function destroy(Request $request, $id = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Pesanan tidak boleh dihapus. Ubah status menjadi ditolak beserta alasannya.',
        ], 422);
    }

    /**
     * API: Create an order (kept for legacy compatibility, normally created by checkout).
     */
    public function store(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Pesanan dibuat melalui checkout pembeli',
        ], 422);
    }
}
