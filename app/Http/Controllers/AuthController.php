<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Process login request.
     */
    public function login(Request $request): JsonResponse
    {
        $identifier = (string) ($request->input('email') ?? $request->input('username') ?? '');
        $password = (string) $request->input('password', '');

        if ($identifier === '' || $password === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Email dan password harus diisi!',
            ]);
        }

        $user = User::where('email', $identifier)
            ->orWhere('nama', $identifier)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email atau password salah!',
            ]);
        }

        $user->load(['pembeli', 'penjual', 'admin']);
        $request->session()->regenerate();
        $request->session()->put([
            'id_user' => $user->id_user,
            'role' => $user->role,
            'id_pembeli' => $user->pembeli?->id_pembeli,
            'id_penjual' => $user->penjual?->id_penjual,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil!',
            'data' => [
                'id_user' => $user->id_user,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
                'id_pembeli' => $user->pembeli?->id_pembeli,
                'id_penjual' => $user->penjual?->id_penjual,
                'nama_toko' => $user->penjual?->nama_toko,
            ],
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
