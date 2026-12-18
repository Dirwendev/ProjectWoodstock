<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Kayu extends Model
{
    /** Nama cache rekap dashboard. */
    public const REKAP = 'rekap-kayu';

    protected $table = 'tb_kayu';
    protected $primaryKey = 'id_kayu';
    public $timestamps = false;

    protected $fillable = ['jeniskayu', 'medilin', 'panjang', 'volume'];

    /** Rekap dihitung ulang setiap kali data ditambah, diubah, atau dihapus. */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::REKAP));
        static::deleted(fn () => Cache::forget(self::REKAP));
    }

    /**
     * Segar 60 detik; sampai 5 menit data lama dipakai sambil satu permintaan memperbaruinya (cache_locks).
     * Perubahan data lewat aplikasi langsung menghapus cache ini.
     */
    public static function rekap(): array
    {
        return Cache::flexible(self::REKAP, [60, 300], fn () => self::hitungRekap());
    }

    private static function hitungRekap(): array
    {
        $perJenis = self::query()->toBase()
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
            'rataMedilin' => (float) self::avg('medilin'),
            'rataPanjang' => (float) self::avg('panjang'),
        ];
    }

    /** Volume (m³) = π/4 × d² × panjang, dengan d dari cm ke meter. */
    public static function hitungVolume(float $medilin, float $panjang): float
    {
        return round(pi() / 4 * ($medilin / 100) ** 2 * $panjang, 6);
    }
}
