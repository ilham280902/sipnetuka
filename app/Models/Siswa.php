<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'Id_Siswa';   // primary key auto increment
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'NIS',
        'Nama',
        'Gender',
        'Agama',
        'Id_Kelas',   // foreign key ke tabel kelas
    ];

    /**
     * Relasi ke tabel kelas (one siswa belongs to one kelas)
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'Id_Kelas', 'Id_Kelas');
    }


    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'nis', 'nis');
    }

    public function nilaiHarian()
    {
        return $this->hasMany(NilaiHarian::class, 'nis', 'nis');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'nis', 'nis');
    }
}
