<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('Id_Kelas');
            $table->string('Nama_Kelas');

            // Relasi ke tabel guru
            $table->unsignedBigInteger('Id_Guru')->nullable();

            $table->foreign('Id_Guru')
                  ->references('Id_Guru')
                  ->on('guru')
                  ->cascadeOnUpdate()   // kalau Id_Guru berubah, ikut berubah
                  ->nullOnDelete();     // kalau guru dihapus, jadikan null

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
