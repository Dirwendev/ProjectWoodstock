<?php

namespace App\Http\Controllers\Concerns;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Aturan login dan pendaftaran yang sama untuk web dan API. */
trait MemeriksaAkun
{
    /** @param callable(array): bool $coba mencocokkan email dan kata sandi */
    protected function periksaLogin(Request $request, callable $coba): void
    {
        $this->rapikanEmail($request);
        $akun = $request->validate([
            'email' => ['required', 'string', 'email', 'max:191'],
            'password' => ['required', 'string'],
        ], self::PESAN, self::NAMA);

        // Maksimal 5 kali salah per menit untuk tiap email dan alamat IP.
        $kunci = 'login:'.sha1($akun['email'].'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.',
            ]);
        }

        if (! $coba($akun)) {
            RateLimiter::hit($kunci);
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }

        RateLimiter::clear($kunci);
    }

    protected function buatAkun(Request $request): User
    {
        $this->rapikanEmail($request);

        return User::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], self::PESAN, self::NAMA));
    }
}
