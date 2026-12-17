<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Batas per menit untuk menahan bot: akun massal, tebak sandi, dan banjir data.
        $this->batasi('daftar', 5, fn (Request $r) => $r->ip());
        $this->batasi('login', 20, fn (Request $r) => $r->ip());
        $this->batasi('lupa-sandi', 5, fn (Request $r) => $r->ip());
        $this->batasi('ubah-data', 60, fn (Request $r) => $r->user()?->id ?? $r->ip());
    }

    private function batasi(string $nama, int $maksimal, callable $kunci): void
    {
        RateLimiter::for($nama, fn (Request $request) => Limit::perMinute($maksimal)
            ->by($kunci($request))
            ->response(fn (Request $request) => back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['batas' => 'Terlalu banyak permintaan. Tunggu 1 menit lalu coba lagi.'])));
    }
}
