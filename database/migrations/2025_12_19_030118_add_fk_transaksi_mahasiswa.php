<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            // pastikan tipe sama
            $table->string('nomor_induk')->change();

            // hapus FK lama jika ada
            $table->dropForeign(['nomor_induk']);

            // TAMBAH FK CASCADE
            $table->foreign('nomor_induk')
                ->references('nomor_induk')
                ->on('mahasiswa')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropForeign(['nomor_induk']);
        });
    }
};
