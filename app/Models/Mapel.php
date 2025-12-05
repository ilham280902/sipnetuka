<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel';
    protected $primaryKey = 'Id_Mapel';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['Nama_Mapel'];

    // Relasi ke jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'Id_Mapel', 'Id_Mapel');
    }

    // Relasi ke nilai harian
    public function nilaiHarian()
    {
        return $this->hasMany(NilaiHarian::class, 'Id_Mapel', 'Id_Mapel');
    }
    public function cp()
    {
        return $this->hasMany(CPMapel::class, 'Id_Mapel', 'Id_Mapel');
    }

}
