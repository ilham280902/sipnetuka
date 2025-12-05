<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'Id_TA';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['Tahun', 'Semester', 'status'];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'Id_TA');
    }

}
