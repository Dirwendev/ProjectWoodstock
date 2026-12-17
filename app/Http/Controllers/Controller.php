<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class Controller
{
    protected const PESAN = [
        'required' => ':attribute wajib diisi.',
        'email' => 'Format email tidak benar.',
        'unique' => 'Email ini sudah terdaftar. Silakan masuk.',
        'confirmed' => 'Ulangi kata sandi tidak sama.',
        'password.min' => 'Kata sandi minimal :min karakter.',
        'max' => ':attribute maksimal :max karakter.',
    ];

    protected const NAMA = ['name' => 'Nama', 'email' => 'Email', 'password' => 'Kata sandi'];

    /** Isian palsu berbentuk array (mis. email[]=x) dianggap kosong agar form tidak error. */
    protected function buangArray(Request $request): void
    {
        $request->merge(array_map(fn ($nilai) => is_array($nilai) ? null : $nilai, $request->post()));
    }

    protected function rapikanEmail(Request $request): void
    {
        $this->buangArray($request);
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
    }
}
