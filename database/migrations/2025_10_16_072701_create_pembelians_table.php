<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('pembelians', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->string('nama', 100);          // nama pembeli
            $table->string('telepon', 20);        // nomor telepon
            $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending'); // status transaksi
            $table->decimal('diskon', 5, 2)->default(0); // diskon dalam persen (contoh: 10.00 = 10%)
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
