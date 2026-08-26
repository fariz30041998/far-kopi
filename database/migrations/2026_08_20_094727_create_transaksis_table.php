<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {

    $table->id();

    $table->string('kode_transaksi')->unique();

    $table->date('tanggal');

    $table->foreignId('member_id')
        ->nullable()
        ->constrained('members');

    $table->decimal('total', 12, 2);

    $table->string('metode_pembayaran');

    $table->string('status');

    $table->foreignId('kasir_id')
        ->nullable()
        ->constrained('users');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
