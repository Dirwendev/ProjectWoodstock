<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kayu extends Model
{
    protected $table = 'tb_kayu';
    protected $primaryKey = 'id_kayu';
    public $timestamps = false;

    protected $fillable = ['jeniskayu', 'medilin', 'panjang', 'volume'];

    /** Volume (m³) = π/4 × d² × panjang, dengan d dari cm ke meter. */
    public static function hitungVolume(float $medilin, float $panjang): float
    {
        return round(pi() / 4 * ($medilin / 100) ** 2 * $panjang, 6);
    }
}
