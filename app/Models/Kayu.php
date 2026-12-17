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

    /** Volume (m³) = π/4 × d² × panjang, dengan d dari cm ke meter. */
    public static function hitungVolume(float $medilin, float $panjang): float
    {
        return round(pi() / 4 * ($medilin / 100) ** 2 * $panjang, 6);
    }
}
