<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'Id_Guru';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'NIP',
        'Nama',
        'Jabatan',
    ];

    public function scopeGuruMapel($query)
    {
        return $query->where('Jabatan', 'Guru');
    }


    public function user()
    {
        return $this->hasOne(User::class, 'Id_Guru', 'Id_Guru');
    }

    // ✅ relasi ke kelas
    public function kelas()
    {
        return $this->hasOne(Kelas::class, 'Id_Guru', 'Id_Guru');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'Id_Guru');
    }

}
