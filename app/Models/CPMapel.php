<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CPMapel extends Model
{
    protected $table = 'cp_mapel';
    protected $primaryKey = 'Id_CP';

    protected $fillable = [
        'Id_Mapel',
        'Kode_CP',
        'Deskripsi_CP',
    ];

    // Relasi ke Mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'Id_Mapel', 'Id_Mapel');
    }
}
