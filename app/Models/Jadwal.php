<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'Id_Jadwal';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'Id_Kelas',
        'Id_Mapel',
        'Id_Guru',
        'Id_TA',
        'Hari',
        'Jam_Mulai',
        'Jam_Selesai'
    ];

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'Id_Kelas', 'Id_Kelas');
    }

    // Relasi ke mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'Id_Mapel', 'Id_Mapel');
    }

    // Relasi ke guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'Id_Guru', 'Id_Guru');
    }

    // Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'Id_TA', 'Id_TA');
    }
}
