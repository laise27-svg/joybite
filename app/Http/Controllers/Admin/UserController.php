<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\UlasanProduk;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Monolithic Web: List all users with their role profile.
     */
    public function index(): View
    {
        $users = User::with(['penjual', 'pembeli', 'admin'])->orderBy('id_user')->get();

        return view('admin.user_admin', compact('users'));
    }

    /**
     * Monolithic Web: Create or update user and its role profile.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:admin,penjual,pembeli'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
            'alamat_toko' => ['nullable', 'string'],
            'level_akses' => ['nullable', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $editId = $request->input('edit_id');
            $attributes = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
                'role' => $validated['role'],
            ];

            if ($request->filled('password')) {
                $attributes['password'] = $validated['password'];
            }

            if ($editId) {
                $user = User::where('id_user', $editId)->firstOrFail();
                $user->update($attributes);
            } else {
                $attributes['password'] = $attributes['password'] ?? 'joybite123';
                $user = User::create($attributes);
            }

            $this->syncProfile($user, $validated);
        });

        return redirect()->back();
    }

    /**
     * Monolithic Web: Delete user.
     */
    public function destroy(Request $request, $id = null): RedirectResponse
    {
        $deleteId = $id ?? $request->query('delete_id');

        if (! $deleteId) {
            return redirect()->back();
        }

        $user = User::with(['pembeli', 'penjual'])->where('id_user', $deleteId)->first();

        if (! $user) {
            return redirect()->back();
        }

        $punyaPesanan = ($user->pembeli && $user->pembeli->pesanan()->exists())
            || ($user->penjual && $user->penjual->pesanan()->exists());

        if ($punyaPesanan) {
            return redirect()->back()->withErrors([
                'delete' => 'User tidak dapat dihapus karena memiliki riwayat pesanan.',
            ]);
        }

        $idPenjualTerdampak = [];

        if ($user->pembeli) {
            $idPenjualTerdampak = UlasanProduk::query()
                ->join('produk', 'produk.id_produk', '=', 'ulasan_produk.id_produk')
                ->where('ulasan_produk.id_pembeli', $user->pembeli->id_pembeli)
                ->distinct()
                ->pluck('produk.id_penjual')
                ->all();
        }

        $user->delete();

        foreach ($idPenjualTerdampak as $idPenjual) {
            Penjual::find($idPenjual)?->refreshRatingToko();
        }

        return redirect()->back();
    }

    /**
     * API: Get pembeli users.
     */
    public function apiGet(): JsonResponse
    {
        $pembeli = User::where('role', 'pembeli')
            ->select('id_user', 'nama', 'email')
            ->get();

        if ($pembeli->count() > 0) {
            return response()->json([
                'status' => 'success',
                'data' => $pembeli,
            ]);
        }

        return response()->json([
            'status' => 'empty',
            'message' => 'Tidak ada data pembeli',
        ]);
    }

    /**
     * API: Pembeli auth login.
     */
    public function apiLogin(Request $request): JsonResponse
    {
        $identifier = (string) ($request->input('email') ?? $request->input('username') ?? '');
        $password = (string) $request->input('password', '');

        if ($identifier === '' || $password === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Email dan Password tidak boleh kosong',
            ]);
        }

        $user = User::where('role', 'pembeli')
            ->where(function ($query) use ($identifier): void {
                $query->where('email', $identifier)->orWhere('nama', $identifier);
            })
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Login Berhasil',
                'data' => [
                    'id_user' => $user->id_user,
                    'nama' => $user->nama,
                    'email' => $user->email,
                ],
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Email atau Password salah',
        ]);
    }

    /**
     * Create or update the specialization row that matches the user role.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncProfile(User $user, array $validated): void
    {
        Pembeli::where('id_user', $user->id_user)->delete();
        Penjual::where('id_user', $user->id_user)->delete();
        Admin::where('id_user', $user->id_user)->delete();

        if ($user->role === 'pembeli') {
            Pembeli::create(['id_user' => $user->id_user]);
        } elseif ($user->role === 'penjual') {
            Penjual::create([
                'id_user' => $user->id_user,
                'nama_toko' => $validated['nama_toko'] ?? $user->nama,
                'alamat_toko' => $validated['alamat_toko'] ?? null,
                'tanggal_bergabung' => now()->toDateString(),
            ]);
        } else {
            Admin::create([
                'id_user' => $user->id_user,
                'level_akses' => $validated['level_akses'] ?? 'admin',
            ]);
        }
    }
}
