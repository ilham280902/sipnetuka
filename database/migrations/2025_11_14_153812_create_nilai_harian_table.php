<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_harian', function (Blueprint $table) {
            $table->id('Id_NH');

            $table->unsignedBigInteger('Id_Jadwal');
            $table->unsignedBigInteger('Id_Siswa');
            $table->unsignedBigInteger('Id_CP'); // CP Mapel

            // Jenis nilai: Harian, Tugas, Kuis, Remedial, dll
            $table->enum('Jenis', ['Tugas', 'PR', 'Kuis', 'Remedial', 'Ulangan Harian']);

            // Keterangan bebas: "Remedial halaman 30", "Tugas bab 2", dll
            $table->string('Keterangan')->nullable();

            $table->integer('Nilai');
            $table->date('Tanggal')->nullable();

            // Foreign keys
            $table->foreign('Id_Jadwal')->references('Id_Jadwal')->on('jadwal')->cascadeOnDelete();
            $table->foreign('Id_Siswa')->references('Id_Siswa')->on('siswa')->cascadeOnDelete();
            $table->foreign('Id_CP')->references('Id_CP')->on('cp_mapel')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_harian');
    }
};
