<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /** Isian palsu berbentuk array (mis. email[]=x) dianggap kosong agar form tidak error. */
    protected function buangArray(Request $request): void
    {
        $request->merge(array_map(fn ($nilai) => is_array($nilai) ? null : $nilai, $request->post()));
    }
}
