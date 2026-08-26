<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{   
     protected $table = 'detail_transaksis';
    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'harga',
        'satuan',
        'subtotal',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE PRODUK
    |--------------------------------------------------------------------------
    */

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}