<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('loyaltys', function (Blueprint $table) {
            $table->id();
            $table->string('no_wa', 20)->unique();
            $table->integer('stamps')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('loyaltys');
    }
};