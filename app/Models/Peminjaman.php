<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'data_peminjaman';

    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'status'
    ];

    
}

