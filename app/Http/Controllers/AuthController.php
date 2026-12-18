<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemeriksaAkun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use MemeriksaAkun;

    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->periksaLogin($request, fn (array $akun) => Auth::attempt($akun));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request): RedirectResponse
    {
        Auth::login($this->buatAkun($request));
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
}
