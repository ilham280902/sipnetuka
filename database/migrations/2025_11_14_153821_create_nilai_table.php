<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id('Id_Nilai');

            $table->unsignedBigInteger('Id_Jadwal');
            $table->unsignedBigInteger('Id_Siswa');

            $table->integer('Nilai_UTS');
            $table->integer('Nilai_UAS');

            $table->foreign('Id_Jadwal')->references('Id_Jadwal')->on('jadwal')->cascadeOnDelete();
            $table->foreign('Id_Siswa')->references('Id_Siswa')->on('siswa')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
