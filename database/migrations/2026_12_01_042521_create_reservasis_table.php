<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique(); // Format: TT-XXXXX
            $table->string('nama');
            $table->string('no_wa', 20);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->enum('jenis_kunjungan', ['Board Game', 'Mahjong', 'Nongkrong']);
            $table->integer('jumlah_orang');
            $table->enum('status', ['Pending', 'Diterima', 'Ditolak'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
