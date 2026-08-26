<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        // Jumlah seluruh member
        $jumlahMember = Member::count();

        // Jumlah transaksi hari ini
        $jumlahTransaksiHariIni = Transaksi::whereDate(
            'tanggal',
            Carbon::today()
        )->count();

        // Total pendapatan hari ini
        $pendapatanHariIni = Transaksi::whereDate(
            'tanggal',
            Carbon::today()
        )->sum('total');

        return view('admin.dashboard', compact(
            'jumlahMember',
            'jumlahTransaksiHariIni',
            'pendapatanHariIni'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUK
    |--------------------------------------------------------------------------
    */

    public function produk()
    {
        $produks = Produk::all();

        return view(
            'admin.produk',
            compact('produks')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function transaksi()
    {
        // Ambil semua produk untuk form transaksi
        $produks = Produk::all();

        // Ambil semua member untuk form transaksi
        $members = Member::all();

        /*
        |--------------------------------------------------------------------------
        | AMBIL TRANSAKSI
        |--------------------------------------------------------------------------
        |
        | Transaksi
        |    ↓
        | TransaksiDetail
        |    ↓
        | Produk
        |
        */

        $transaksis = Transaksi::with([
            'detailTransaksi.produk',
            'member',
            'kasir'
        ])
        ->latest()
        ->get();

        return view(
            'admin.transaksi',
            compact(
                'produks',
                'members',
                'transaksis'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MEMBER
    |--------------------------------------------------------------------------
    */

    public function member()
    {
        $members = Member::all();

        return view(
            'admin.member',
            compact('members')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | REKAP
    |--------------------------------------------------------------------------
    */

    public function rekap(Request $request)
    {
        $query = Transaksi::query();

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if (
            $request->tanggal_mulai &&
            $request->tanggal_selesai
        ) {

            $query->whereBetween('tanggal', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $transaksis = $query
            ->with([
                'detailTransaksi.produk',
                'member',
                'kasir'
            ])
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | HITUNG REKAP
        |--------------------------------------------------------------------------
        */

        $jumlahTransaksi = $transaksis->count();

        $totalPendapatan = $transaksis->sum('total');


        return view(
            'admin.rekap',
            compact(
                'transaksis',
                'jumlahTransaksi',
                'totalPendapatan'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        return view('login');
    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH MEMBER
    |--------------------------------------------------------------------------
    */

    public function storeMember(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required|unique:members,no_hp',
            'email' => 'nullable|email',
        ]);


        Member::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'point' => 0,
        ]);


        return redirect()
            ->route('admin.member')
            ->with(
                'success',
                'Member berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function storeProduk(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:0',
        ]);


        Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);


        return redirect()
            ->route('admin.produk')
            ->with(
                'success',
                'Produk berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function storeTransaksi(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'tanggal' => 'nullable|date',

            'produk_id' => 'required|array|min:1',

            'produk_id.*' => [
                'required',
                'exists:produks,id'
            ],

            'satuan' => 'required|array|min:1',

            'satuan.*' => [
                'required',
                'integer',
                'min:1'
            ],

            'member_id' => [
                'nullable',
                'exists:members,id'
            ],

            'metode_pembayaran' => [
                'required',
                'in:Tunai,QRIS,Debit'
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | DATABASE TRANSACTION
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($request) {

            /*
            |--------------------------------------------------------------------------
            | BUAT KODE TRANSAKSI
            |--------------------------------------------------------------------------
            */

            $kodeTransaksi =
                'TRX-' .
                Carbon::now()->format('Ymd-His');


            /*
            |--------------------------------------------------------------------------
            | BUAT TRANSAKSI UTAMA
            |--------------------------------------------------------------------------
            */

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,

                'tanggal' => $request->tanggal
                    ?? Carbon::now()->toDateString(),

                'member_id' => $request->member_id,

                'total' => 0,

                'metode_pembayaran' =>
                    $request->metode_pembayaran,

                'status' => 'Lunas',

                /*
                |--------------------------------------------------------------------------
                | UNTUK SEKARANG KASIR NULL
                |--------------------------------------------------------------------------
                |
                | Nanti kalau login sudah aktif,
                | bisa diganti menjadi auth()->id()
                |
                */

                'kasir_id' => null,
            ]);


            /*
            |--------------------------------------------------------------------------
            | TOTAL TRANSAKSI
            |--------------------------------------------------------------------------
            */

            $totalTransaksi = 0;


            /*
            |--------------------------------------------------------------------------
            | PROSES SETIAP PRODUK
            |--------------------------------------------------------------------------
            */

            foreach (
                $request->produk_id
                as $index => $produkId
            ) {

                /*
                |--------------------------------------------------------------------------
                | CARI PRODUK
                |--------------------------------------------------------------------------
                */

                $produk = Produk::findOrFail(
                    $produkId
                );


                /*
                |--------------------------------------------------------------------------
                | AMBIL JUMLAH
                |--------------------------------------------------------------------------
                */

                $jumlah =
                    $request->satuan[$index];


                /*
                |--------------------------------------------------------------------------
                | CEK STOK
                |--------------------------------------------------------------------------
                */

                if ($produk->stok < $jumlah) {

                    throw new \Exception(
                        "Stok {$produk->nama} tidak mencukupi."
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | AMBIL HARGA DARI DATABASE
                |--------------------------------------------------------------------------
                */

                $harga = $produk->harga;


                /*
                |--------------------------------------------------------------------------
                | HITUNG SUBTOTAL
                |--------------------------------------------------------------------------
                */

                $subtotal =
                    $harga * $jumlah;


                /*
                |--------------------------------------------------------------------------
                | SIMPAN DETAIL TRANSAKSI
                |--------------------------------------------------------------------------
                */

                TransaksiDetail::create([

                    'transaksi_id' =>
                        $transaksi->id,

                    'produk_id' =>
                        $produk->id,

                    'harga' =>
                        $harga,

                    'satuan' =>
                        $jumlah,

                    'subtotal' =>
                        $subtotal,
                ]);


                /*
                |--------------------------------------------------------------------------
                | KURANGI STOK
                |--------------------------------------------------------------------------
                */

                $produk->decrement(
                    'stok',
                    $jumlah
                );


                /*
                |--------------------------------------------------------------------------
                | TAMBAHKAN SUBTOTAL
                |--------------------------------------------------------------------------
                */

                $totalTransaksi += $subtotal;
            }


            /*
            |--------------------------------------------------------------------------
            | UPDATE TOTAL TRANSAKSI
            |--------------------------------------------------------------------------
            */

            $transaksi->update([
                'total' => $totalTransaksi,
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->back()
            ->with(
                'success',
                'Transaksi berhasil disimpan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function destroyTransaksi($id)
    {
        DB::transaction(function () use ($id) {

            /*
            |--------------------------------------------------------------------------
            | AMBIL TRANSAKSI BESERTA DETAIL
            |--------------------------------------------------------------------------
            */

            $transaksi = Transaksi::with(
                'detailTransaksi'
            )->findOrFail($id);


            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN SEMUA STOK
            |--------------------------------------------------------------------------
            */

            foreach (
                $transaksi->detailTransaksi
                as $detail
            ) {

                $produk = Produk::find(
                    $detail->produk_id
                );


                if ($produk) {

                    $produk->increment(
                        'stok',
                        $detail->satuan
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | HAPUS DETAIL
            |--------------------------------------------------------------------------
            */

            $transaksi
                ->detailTransaksi()
                ->delete();


            /*
            |--------------------------------------------------------------------------
            | HAPUS TRANSAKSI UTAMA
            |--------------------------------------------------------------------------
            */

            $transaksi->delete();
        });


        return redirect()
            ->back()
            ->with(
                'success',
                'Transaksi berhasil dihapus dan stok dikembalikan.'
            );
    }
}