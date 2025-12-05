<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'Id_Nilai';

    protected $fillable = [
        'Id_Jadwal',
        'Id_Siswa',
        'Nilai_UTS',
        'Nilai_UAS',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'Id_Siswa');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'Id_Jadwal');
    }

    // Relasi ke nilai harian
    public function nilaiHarian()
    {
        return $this->hasMany(NilaiHarian::class, 'Id_Siswa', 'Id_Siswa')
            ->whereColumn('Id_Jadwal', 'nilai.Id_Jadwal');
    }
}
