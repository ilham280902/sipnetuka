<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id('Id_Jadwal');

            $table->unsignedBigInteger('Id_Kelas');
            $table->unsignedBigInteger('Id_Mapel');
            $table->unsignedBigInteger('Id_Guru');
            $table->unsignedBigInteger('Id_TA');

            $table->enum('Hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->time('Jam_Mulai');
            $table->time('Jam_Selesai');

            // 🔗 Foreign key dengan cascadeOnUpdate + cascadeOnDelete/nullOnDelete
            $table->foreign('Id_Kelas')
                  ->references('Id_Kelas')
                  ->on('kelas')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreign('Id_Mapel')
                  ->references('Id_Mapel')
                  ->on('mapel')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreign('Id_Guru')
                  ->references('Id_Guru')
                  ->on('guru')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreign('Id_TA')
                  ->references('Id_TA')
                  ->on('tahun_ajaran')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
