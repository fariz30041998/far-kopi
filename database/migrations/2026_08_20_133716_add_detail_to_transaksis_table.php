<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {

            $table->string('kode_transaksi')
                  ->unique()
                  ->after('id');

            $table->foreignId('member_id')
                  ->nullable()
                  ->after('produk_id')
                  ->constrained('members')
                  ->nullOnDelete();

            $table->enum('metode_pembayaran', [
                'Tunai',
                'QRIS',
                'Debit'
            ])
            ->default('Tunai')
            ->after('total');

            $table->enum('status', [
                'Lunas',
                'Pending',
                'Batal'
            ])
            ->default('Lunas')
            ->after('metode_pembayaran');

            $table->foreignId('kasir_id')
                  ->nullable()
                  ->after('status')
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {

            $table->dropForeign(['member_id']);
            $table->dropForeign(['kasir_id']);

            $table->dropColumn([
                'kode_transaksi',
                'member_id',
                'metode_pembayaran',
                'status',
                'kasir_id',
            ]);
        });
    }
};