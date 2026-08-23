<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;

// Route::get('/admin', function () {
//     return view('admin/dashboard');
// })->name('dashboard');

// Route::get('/transaksi', function () {
//     return view('admin/transaksi');
// })->name('transaksi');

// Route::get('/member', function () {
//     return view('admin/member');
// })->name('member');

// Route::get('/rekap', function () {
//     return view('admin/rekap');
// })->name('rekap');

// Route::get('/login', function () {
//     return view('login');
// })->name('login');

// Route::get('/login2', function () {
//     return view('login2');
// });

// Route::get('/member2', function () {
//     return view('member/dashboard');
// })->name('member2');

// Route::get('/profil', function () {
//     return view('member/profil');
// })->name('profil');

// Route::get('/reward', function () {
//     return view('member/reward');
// })->name('reward');

// Route::get('/card', function () {
//     return view('member/card');
// })->name('card');




Route::prefix('admin')->group(function () 
{

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/transaksi', [AdminController::class, 'transaksi'])
        ->name('admin.transaksi');

    Route::get('/member', [AdminController::class, 'member'])
        ->name('admin.member');
    
    Route::get('/produk', [AdminController::class, 'produk'])
        ->name('admin.produk');
        

    Route::get('/rekap', [AdminController::class, 'rekap'])
        ->name('admin.rekap');
        
    Route::post('/member', [AdminController::class, 'storeMember'])
        ->name('admin.member.store');

    Route::post('/produk', [AdminController::class, 'storeProduk'])
    ->name('admin.produk.store');

    
    Route::post('/transaksi', [AdminController::class, 'storeTransaksi'])
    ->name('admin.transaksi.store');

    Route::delete('/transaksi/{id}', 
    [AdminController::class, 'destroyTransaksi']
    )->name('admin.transaksi.destroy');
   
});

Route::get('/login', [AdminController::class, 'login'])
        ->name('login');
