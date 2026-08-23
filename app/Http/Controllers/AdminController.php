<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
    // Jumlah seluruh member
    $jumlahMember = Member::count();

    // Jumlah transaksi hari ini
    $jumlahTransaksiHariIni = Transaksi::whereDate('tanggal',
        Carbon::today())->count();

    // Total pendapatan hari ini
    $pendapatanHariIni = Transaksi::whereDate(
        'tanggal',
        Carbon::today())->sum('total');

    return view('admin.dashboard', compact(
        'jumlahMember',
        'jumlahTransaksiHariIni',
        'pendapatanHariIni'
    ));
    }

        public function produk()
    {
        $produks = Produk::all();
        return view('admin.produk', compact('produks'));
    }

    public function transaksi()
    {
    $produks = Produk::all();
    $members = Member::all();

    $transaksis = Transaksi::with([
        'produk',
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

    public function member()
    {
        $members = Member::all();

        return view('admin.member', compact('members'));
        
    // return 'Method member berhasil dipanggil';

    }

    

    public function rekap()
    {
    
        return view('admin.rekap');
    }

    public function login()
    {
        return view('login');
    }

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
            ->with('success', 'Member berhasil ditambahkan.');
    }

    public function storeProduk(Request $request)
    {
    $request->validate([
        'nama' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
    ]);

    Produk::create([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'stok' => $request->stok,
    ]);

    return redirect()
        ->route('admin.produk')
        ->with('success', 'Produk berhasil ditambahkan.');

    }


public function storeTransaksi(Request $request)
{
    $request->validate([
        'produk_id' => 'required|exists:produks,id',
        'satuan' => 'required|integer|min:1',
        'member_id' => 'nullable|exists:members,id',
        'metode_pembayaran' => 'required|in:Tunai,QRIS,Debit',
    ]);

    DB::transaction(function () use ($request) {

        // Ambil produk
        $produk = Produk::findOrFail($request->produk_id);

        // Cek stok
        if ($produk->stok < $request->satuan) {
            throw new \Exception('Stok produk tidak mencukupi.');
        }

        // Harga dari database
        $harga = $produk->harga;

        // Hitung total
        $total = $harga * $request->satuan;

        // Buat kode transaksi
        $kodeTransaksi = 'TRX-' .
            Carbon::now()->format('Ymd') .
            '-' .
            str_pad(
                Transaksi::whereDate(
                    'tanggal',
                    Carbon::today()
                )->count() + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

        // Simpan transaksi
        Transaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'tanggal' => Carbon::now()->toDateString(),
            'produk_id' => $produk->id,
            'member_id' => $request->member_id,
            'harga' => $harga,
            'satuan' => $request->satuan,
            'total' => $total,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'Lunas',
            'kasir_id' => null,
        ]);

        // Kurangi stok
        $produk->stok = $produk->stok - $request->satuan;
        $produk->save();
    });

    return redirect()
        ->back()
        ->with(
            'success',
            'Transaksi berhasil disimpan dan stok berhasil dikurangi.'
        );
}

public function destroyTransaksi($id)
{
    // Cari transaksi
    $transaksi = Transaksi::findOrFail($id);

    // Cari produk yang digunakan transaksi
    $produk = Produk::findOrFail($transaksi->produk_id);

    // Kembalikan stok
    $produk->stok = $produk->stok + $transaksi->satuan;
    $produk->save();

    // Hapus transaksi
    $transaksi->delete();

    return redirect()
        ->back()
        ->with(
            'success',
            'Transaksi berhasil dihapus dan stok dikembalikan.'
        );
}
}