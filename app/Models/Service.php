<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_service',
        'harga_per_kilo',
        'estimasi',
        'deskripsi'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaksi::class);
    }

}
