<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MemberMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            abort(403, 'Halaman ini hanya untuk anggota perpustakaan.');
        }

        // Pastikan member punya data member yang aktif
        if (!$user->member || $user->member->status !== 'active') {
            abort(403, 'Akun anggota Anda tidak aktif. Hubungi petugas perpustakaan.');
        }

        return $next($request);
    }
}
