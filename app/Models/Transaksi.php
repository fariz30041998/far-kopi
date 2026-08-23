<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\Member;
use App\Models\User;
class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal',
        'produk_id',
        'member_id',
        'harga',
        'satuan',
        'total',
        'metode_pembayaran',
        'status',
        'kasir_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Produk
    |--------------------------------------------------------------------------
    */

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi ke Member
    |--------------------------------------------------------------------------
    */

    public function member()
    {
        return $this->belongsTo(Member::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi ke User / Kasir
    |--------------------------------------------------------------------------
    */

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}