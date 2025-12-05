<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('Id_Siswa');

            $table->string('NIS')->unique();
            $table->string('Nama');

            $table->enum('Gender', ['Laki-Laki', 'Perempuan']);
            $table->enum('Agama', ['Islam', 'Katolik', 'Protestan', 'Hindu', 'Budha', 'Konghucu']);

            // ✅ Tambah foreign key relasi ke kelas
            $table->unsignedBigInteger('Id_Kelas')->nullable();
            $table->foreign('Id_Kelas')->references('Id_Kelas')->on('kelas')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
