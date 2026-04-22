<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = ['nama_pelanggan','no_hp','alamat','foto','status','points'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
