<?php

namespace Database\Seeders;

use App\Models\Kayu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Data contoh untuk uji coba, bukan hasil pengukuran lapangan.
 * Jalankan: php artisan db:seed --class=KayuSeeder
 */
class KayuSeeder extends Seeder
{
    private const JUMLAH = 500;

    public function run(): void
    {
        if (Kayu::count() >= self::JUMLAH) {
            $this->command?->warn('Data contoh sudah ada, tidak ditambah lagi.');

            return;
        }

        mt_srand(2026); // hasilnya selalu sama
        $jenis = config('kayu.jenis');
        $baris = [];

        for ($i = 0; $i < self::JUMLAH; $i++) {
            $medilin = mt_rand(700, 6000) / 100;  // 7–60 cm
            $panjang = mt_rand(10, 120) / 10;     // 1–12 m
            $baris[] = [
                'jeniskayu' => $jenis[mt_rand(0, count($jenis) - 1)],
                'medilin' => $medilin,
                'panjang' => $panjang,
                'volume' => Kayu::hitungVolume($medilin, $panjang),
            ];
        }

        foreach (array_chunk($baris, 200) as $potongan) {
            Kayu::insert($potongan);
        }
        Cache::forget(Kayu::REKAP); // insert() tidak memicu event model
    }
}
