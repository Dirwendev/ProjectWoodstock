<?php

namespace App\Http\Controllers;

use App\Models\Kayu;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        // Segar 60 detik; sampai 5 menit data lama dipakai sambil satu permintaan memperbaruinya (cache_locks).
        // Perubahan data lewat aplikasi langsung menghapus cache ini, lihat model Kayu.
        return view('dashboard', Cache::flexible(Kayu::REKAP, [60, 300], fn () => $this->rekap()));
    }

    private function rekap(): array
    {
        $perJenis = Kayu::query()->toBase()
            ->selectRaw('jeniskayu, COUNT(*) AS batang, SUM(volume) AS volume, AVG(medilin) AS medilin, AVG(panjang) AS panjang')
            ->groupBy('jeniskayu')
            ->orderByDesc('volume')
            ->orderBy('jeniskayu')
            ->get();

        return [
            'perJenis' => $perJenis,
            'totalBatang' => (int) $perJenis->sum('batang'),
            'totalVolume' => (float) $perJenis->sum('volume'),
            // Rata-rata dari semua batang, bukan rata-rata antar jenis.
            'rataMedilin' => (float) Kayu::avg('medilin'),
            'rataPanjang' => (float) Kayu::avg('panjang'),
        ];
    }
}
