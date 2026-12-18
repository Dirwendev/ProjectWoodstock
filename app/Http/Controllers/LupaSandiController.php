<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class LupaSandiController extends Controller
{
    public function formLupa()
    {
        return view('auth.lupa-sandi');
    }

    public function kirim(Request $request): RedirectResponse
    {
        $this->rapikanEmail($request);
        $data = $request->validate(['email' => ['required', 'string', 'email', 'max:191']], self::PESAN, self::NAMA);

        Password::sendResetLink($data);

        // Jawaban selalu sama supaya orang lain tidak tahu email mana yang terdaftar.
        return back()->with('pesan', 'Jika email itu terdaftar, tautan untuk mengganti kata sandi akan dikirim.');
    }

    public function formReset(Request $request, string $token)
    {
        $email = $request->query('email');

        return view('auth.reset-sandi', ['token' => $token, 'email' => is_string($email) ? $email : '']);
    }

    public function reset(Request $request): RedirectResponse
    {
        $this->rapikanEmail($request);
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:191'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], self::PESAN, self::NAMA);

        $status = Password::reset($data, function (User $user, string $sandi) {
            $user->password = $sandi;
            $user->setRememberToken(Str::random(60));
            $user->save();

            // Keluarkan akun ini dari semua perangkat yang masih login, termasuk aplikasi Android.
            $user->tokens()->delete();
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))->table(config('session.table'))
                    ->where('user_id', $user->id)->delete();
            }
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan tidak berlaku atau sudah kedaluwarsa. Minta tautan baru.']);
        }

        return redirect()->route('login')->with('pesan', 'Kata sandi sudah diganti. Silakan masuk.');
    }
}
