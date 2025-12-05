<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
    $table->id('Id_User');
    
    // Foreign key relasi ke guru
    $table->unsignedBigInteger('Id_Guru')->unique();

    // Simpan NIP juga untuk login, tapi bukan FK utama
    $table->string('NIP')->unique();

    $table->string('password');
    $table->enum('role', ['Admin', 'Guru', 'WaliKelas', 'KepalaSekolah']);

    // Relasi ke tabel guru
    $table->foreign('Id_Guru')
          ->references('Id_Guru')
          ->on('guru')
          ->onUpdate('cascade')
          ->onDelete('cascade');

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
