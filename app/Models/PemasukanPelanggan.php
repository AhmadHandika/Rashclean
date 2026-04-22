<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemasukanPelanggan extends Model
{
    protected $table = 'pemasukan_pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'tanggal',
        'jumlah_pemasukan',
        'keterangan',
    ];
}