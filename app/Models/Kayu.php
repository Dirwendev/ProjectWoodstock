<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kayu extends Model
{
    protected $table = 'tb_kayu';
    protected $primaryKey = 'id_kayu';
    public $timestamps = false;

    protected $fillable = ['jeniskayu', 'medilin', 'panjang', 'volume'];
}
