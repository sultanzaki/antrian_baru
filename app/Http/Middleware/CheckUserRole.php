<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserRole
{
    public function handle($request, Closure $next)
    {
        // Cek apakah ada user yang sedang login
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user->getRoleNames()->first(); // Asumsi user hanya punya satu role

            // Simpan role di session
            session(['role' => $role]);
        } else {
            // Hapus role dari session jika user tidak terautentikasi
            session()->forget('role');
        }

        return $next($request);
    }

}
