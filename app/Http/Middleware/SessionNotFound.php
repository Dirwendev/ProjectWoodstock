<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Browser tidak menyimpan halaman, jadi tombol back setelah logout tidak menampilkan data lama. */
class SessionNotFound
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        // Halaman tidak boleh ditempel di situs lain (clickjacking) dan tipe file tidak ditebak browser.
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }
}
