<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('kategori_game_id')->constrained('kategori_games')->onDelete('cascade');
            $table->integer('min_pemain');
            $table->integer('max_pemain');
            $table->integer('durasi_menit');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable(); // nama file gambar
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('games');
    }
};