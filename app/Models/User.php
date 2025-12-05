<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'Id_User';

    protected $fillable = [
        'Id_Guru',
        'NIP',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function guru()
    {
        // users.Id_Guru -> guru.Id_Guru
        return $this->belongsTo(Guru::class, 'Id_Guru', 'Id_Guru');
    }

}
