<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cp_mapel', function (Blueprint $table) {
            $table->id('Id_CP');

            // Relasi ke tabel mapel
            $table->unsignedBigInteger('Id_Mapel');

            $table->string('Kode_CP')->nullable();      // contoh: CP1, CP2
            $table->text('Deskripsi_CP')->nullable();   // penjelasan CP

            $table->foreign('Id_Mapel')
                ->references('Id_Mapel')
                ->on('mapel')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cp_mapel');
    }
};
