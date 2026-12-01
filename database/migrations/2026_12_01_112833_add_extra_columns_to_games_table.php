<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // Menambahkan kolom baru setelah kolom 'nama'
            $table->string('age')->nullable()->after('nama');
            $table->string('difficulty')->nullable()->after('age');
            $table->string('type')->nullable()->after('durasi_menit'); // Tipe game (Family, Party, dll)
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['age', 'difficulty', 'type']);
        });
    }
};