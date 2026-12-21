<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\AlamatPembeli;
use App\Models\DetailPesanan;
use App\Models\KampanyePromo;
use App\Models\Keranjang;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the buyer order history page.
     */
    public function ordersPage(): View
    {
        return view('pembeli.pesanan');
    }

    /**
     * API: Turn the buyer cart into one order per seller, locking product prices.
     */
    public function apiCheckout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pembeli' => ['required', 'integer', 'exists:pembeli,id_pembeli'],
            'id_alamat' => ['required', 'integer', 'exists:alamat_pembeli,id_alamat'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'promos' => ['sometimes', 'array'],
            'promos.*' => ['required', 'integer', 'distinct', 'exists:promo,id_promo'],
            'id_kampanye_promo' => ['nullable', 'integer', 'exists:kampanye_promo,id_kampanye_promo'],
        ]);

        $alamat = AlamatPembeli::where('id_alamat', $validated['id_alamat'])
            ->where('id_pembeli', $validated['id_pembeli'])
            ->first();

        if (! $alamat) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alamat pengiriman tidak valid untuk pembeli ini',
            ], 422);
        }

        $cartExists = Keranjang::where('id_pembeli', $validated['id_pembeli'])->exists();

        if (! $cartExists) {
            return response()->json([
                'status' => 'error',
                'message' => 'Keranjang masih kosong',
            ], 422);
        }

        $orders = DB::transaction(function () use ($validated, $alamat): array {
            $cart = Keranjang::with('produk')
                ->where('id_pembeli', $validated['id_pembeli'])
                ->lockForUpdate()
                ->get();

            $products = Produk::whereIn('id_produk', $cart->pluck('id_produk')->all())
                ->lockForUpdate()
                ->get()
                ->keyBy('id_produk');

            foreach ($cart as $item) {
                $produk = $products[$item->id_produk] ?? null;

                if (! $produk || $produk->status_validasi !== 'disetujui' || $produk->stok < $item->jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok produk '.($produk?->nama_produk ?? 'tidak dikenal').' tidak mencukupi',
                    ]);
                }

                $item->setRelation('produk', $produk);
            }

            $groups = $cart->groupBy(fn (Keranjang $item): int => $item->produk->id_penjual);
            $selectedPromoIds = $validated['promos'] ?? [];
            $selectedPromos = Promo::available()
                ->whereIn('id_promo', array_values($selectedPromoIds))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_promo');

            if ($selectedPromos->count() !== count($selectedPromoIds)) {
                throw ValidationException::withMessages([
                    'promos' => 'Salah satu promo sudah tidak tersedia atau sudah kedaluwarsa.',
                ]);
            }

            $campaign = null;

            if (! empty($validated['id_kampanye_promo'])) {
                $campaign = KampanyePromo::available()
                    ->whereKey($validated['id_kampanye_promo'])
                    ->lockForUpdate()
                    ->first();

                if (! $campaign) {
                    throw ValidationException::withMessages([
                        'id_kampanye_promo' => 'Kampanye promo sudah tidak tersedia atau sudah kedaluwarsa.',
                    ]);
                }
            }

            foreach ($selectedPromoIds as $idPenjual => $idPromo) {
                $sellerItems = $groups->get((int) $idPenjual);
                $promo = $selectedPromos->get((int) $idPromo);

                if (
                    ! $sellerItems
                    || ! $promo
                    || (int) $promo->id_penjual !== (int) $idPenjual
                    || ! $sellerItems->contains(fn (Keranjang $item): bool => (int) $item->id_produk === (int) $promo->id_produk)
                ) {
                    throw ValidationException::withMessages([
                        'promos' => 'Promo hanya dapat digunakan untuk produk yang sesuai di toko terkait.',
                    ]);
                }
            }

            $created = [];

            foreach ($groups as $idPenjual => $items) {
                $subtotal = $items->sum(fn (Keranjang $item): float => (float) $item->produk->harga * $item->jumlah);
                $promo = isset($selectedPromoIds[$idPenjual])
                    ? $selectedPromos->get((int) $selectedPromoIds[$idPenjual])
                    : null;
                $discountSubtotal = $promo
                    ? $items->filter(fn (Keranjang $item): bool => (int) $item->id_produk === (int) $promo->id_produk)
                        ->sum(fn (Keranjang $item): float => (float) $item->produk->harga * $item->jumlah)
                    : 0;
                $discount = $promo
                    ? min($discountSubtotal, round($discountSubtotal * (float) $promo->diskon / 100, 2))
                    : 0;
                $campaignDiscount = $campaign
                    ? min($subtotal - $discount, round($subtotal * (float) $campaign->diskon / 100, 2))
                    : 0;
                $total = $subtotal - $discount - $campaignDiscount;

                $order = Pesanan::create([
                    'id_pembeli' => $validated['id_pembeli'],
                    'id_penjual' => (int) $idPenjual,
                    'id_alamat' => $alamat->id_alamat,
                    'label_alamat' => $alamat->label_alamat,
                    'nama_penerima' => $alamat->nama_penerima,
                    'no_hp_penerima' => $alamat->no_hp_penerima,
                    'alamat_lengkap' => $alamat->alamat_lengkap,
                    'catatan' => $validated['catatan'] ?? null,
                    'total_harga' => $total,
                    'id_promo' => $promo?->id_promo,
                    'kode_promo' => $promo?->kode,
                    'diskon_promo' => $discount,
                    'id_kampanye_promo' => $campaign?->id_kampanye_promo,
                    'kode_kampanye_promo' => $campaign?->kode,
                    'diskon_kampanye' => $campaignDiscount,
                    'status' => 'pending',
                ]);

                foreach ($items as $item) {
                    $harga = (float) $item->produk->harga;

                    $affected = Produk::where('id_produk', $item->produk->id_produk)
                        ->where('stok', '>=', $item->jumlah)
                        ->decrement('stok', $item->jumlah);

                    if ($affected === 0) {
                        throw ValidationException::withMessages([
                            'stok' => 'Stok produk '.$item->produk->nama_produk.' tidak mencukupi',
                        ]);
                    }

                    DetailPesanan::create([
                        'id_pesanan' => $order->id_pesanan,
                        'id_produk' => $item->produk->id_produk,
                        'jumlah' => $item->jumlah,
                        'harga_saat_transaksi' => $harga,
                        'subtotal' => $harga * $item->jumlah,
                    ]);
                }

                $idUserPenjual = $order->penjual?->id_user;
                if ($idUserPenjual) {
                    Notifikasi::create([
                        'id_user' => $idUserPenjual,
                        'judul' => 'Pesanan baru masuk',
                        'pesan' => sprintf('Pesanan #%d dengan total Rp %s menunggu diproses.', $order->id_pesanan, number_format($total, 0, ',', '.')),
                    ]);
                }

                $created[] = $order->id_pesanan;
            }

            Keranjang::where('id_pembeli', $validated['id_pembeli'])->delete();

            return $created;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibuat',
            'data' => ['id_pesanan' => $orders],
        ]);
    }

    /**
     * API: List orders of one buyer, including rejection reason and items.
     */
    public function apiOrders(Request $request): JsonResponse
    {
        $idPembeli = $request->integer('id_pembeli');

        if (! $idPembeli) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $orders = Pesanan::with(['penjual', 'alamat', 'detail.produk'])
            ->where('id_pembeli', $idPembeli)
            ->orderByDesc('id_pesanan')
            ->get()
            ->map(fn (Pesanan $order): array => $this->serializeOrder($order))
            ->values();

        return response()->json(['status' => 'success', 'data' => $orders]);
    }

    /**
     * Serialize one buyer order for the API.
     *
     * @return array<string, mixed>
     */
    private function serializeOrder(Pesanan $order): array
    {
        return [
            'id_pesanan' => $order->id_pesanan,
            'nama_toko' => $order->penjual?->nama_toko,
            'total_harga' => (float) $order->total_harga,
            'kode_promo' => $order->kode_promo,
            'diskon_promo' => (float) $order->diskon_promo,
            'kode_kampanye_promo' => $order->kode_kampanye_promo,
            'diskon_kampanye' => (float) $order->diskon_kampanye,
            'status' => $order->status,
            'alasan_penolakan' => $order->alasan_penolakan,
            'catatan' => $order->catatan,
            'tanggal' => optional($order->created_at)->format('d-m-Y H:i'),
            'alamat' => $order->alamatSnapshot(),
            'items' => $order->detail->map(fn (DetailPesanan $detail): array => [
                'nama_produk' => $detail->produk?->nama_produk,
                'jumlah' => $detail->jumlah,
                'harga_saat_transaksi' => (float) $detail->harga_saat_transaksi,
                'subtotal' => (float) $detail->subtotal,
            ])->values(),
        ];
    }
}
