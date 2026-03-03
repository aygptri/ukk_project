<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'data_pengembalian';

    protected $fillable = [
        'peminjaman_id',
        'tanggal_kembali',
        'kondisi_kembali',
        'denda'
    ];
}

