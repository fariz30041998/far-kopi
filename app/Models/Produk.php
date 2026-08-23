<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Produk extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'stok',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}