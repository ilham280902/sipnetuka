<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'Id_Kelas';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'Nama_Kelas',
        'Id_Guru',
    ];

    // 🔥 ini relasi ke model Guru sebagai Wali Kelas
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'Id_Guru', 'Id_Guru');
    }
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'Id_Kelas', 'Id_Kelas');
    }
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'Id_Kelas', 'Id_Kelas');
    }

}
