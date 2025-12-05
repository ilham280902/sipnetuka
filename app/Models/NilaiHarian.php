<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiHarian extends Model
{
    protected $table = 'nilai_harian';
    protected $primaryKey = 'Id_NH';

    protected $fillable = [
        'Id_Jadwal',
        'Id_Siswa',
        'Id_CP',
        'Jenis',
        'Keterangan',
        'Nilai',
        'Tanggal',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'Id_Jadwal', 'Id_Jadwal');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'Id_Siswa', 'Id_Siswa');
    }

    public function cp()
    {
        return $this->belongsTo(CpMapel::class, 'Id_CP', 'Id_CP');
    }
}
