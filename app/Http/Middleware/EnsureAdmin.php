<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $idUser = $request->session()->get('id_user');

        if (
            $request->session()->get('role') !== 'admin'
            || ! is_numeric($idUser)
            || ! User::where('id_user', (int) $idUser)->where('role', 'admin')->exists()
        ) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
