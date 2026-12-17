<?php

namespace App\Http\Controllers;

use App\Models\Kayu;

class DashboardController extends Controller
{
    public function index()
    {
        $perJenis = Kayu::query()->toBase()
            ->selectRaw('jeniskayu, COUNT(*) AS batang, SUM(volume) AS volume, AVG(medilin) AS medilin, AVG(panjang) AS panjang')
            ->groupBy('jeniskayu')
            ->orderByDesc('volume')
            ->orderBy('jeniskayu')
            ->get();

        return view('dashboard', [
            'perJenis' => $perJenis,
            'totalBatang' => (int) $perJenis->sum('batang'),
            'totalVolume' => (float) $perJenis->sum('volume'),
            // Rata-rata dari semua batang, bukan rata-rata antar jenis.
            'rataMedilin' => (float) Kayu::avg('medilin'),
            'rataPanjang' => (float) Kayu::avg('panjang'),
        ]);
    }
}
