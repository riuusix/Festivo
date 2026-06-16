<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleCheck
{
    // Kita tambahkan ...$roles agar bisa terima banyak role (misal: admin & gatekeeper)
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userRole = Auth::user()->role; // admin, user, atau gatekeeper

        // Cek apakah role user ada di daftar yang dibolehkan
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Kalau dilarang, lempar 403 (Forbidden)
        abort(403, 'ANDA TIDAK MEMILIKI AKSES KE HALAMAN INI.');
    }
}
