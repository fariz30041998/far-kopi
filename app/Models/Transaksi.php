<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'tanggal',
        'member_id',
        'total',
        'metode_pembayaran',
        'status',
        'kasir_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE DETAIL TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function detailTransaksi()
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE MEMBER
    |--------------------------------------------------------------------------
    */

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE KASIR / USER
    |--------------------------------------------------------------------------
    */

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}