<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const PESAN = [
        'required' => ':attribute wajib diisi.',
        'email' => 'Format email tidak benar.',
        'unique' => 'Email ini sudah terdaftar. Silakan masuk.',
        'confirmed' => 'Ulangi kata sandi tidak sama.',
        'password.min' => 'Kata sandi minimal :min karakter.',
        'max' => ':attribute maksimal :max karakter.',
    ];

    private const NAMA = ['name' => 'Nama', 'email' => 'Email', 'password' => 'Kata sandi'];

    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->rapikanEmail($request);
        $akun = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], self::PESAN, self::NAMA);

        // Maksimal 5 kali salah per menit untuk tiap email dan alamat IP.
        $kunci = 'login:'.$akun['email'].'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.',
            ]);
        }

        if (! Auth::attempt($akun)) {
            RateLimiter::hit($kunci);
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request): RedirectResponse
    {
        $this->rapikanEmail($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], self::PESAN, self::NAMA);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('pesan', 'Anda sudah keluar.');
    }

    private function rapikanEmail(Request $request): void
    {
        $this->buangArray($request);
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
    }
}
