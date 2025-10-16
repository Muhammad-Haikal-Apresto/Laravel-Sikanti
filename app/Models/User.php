<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nip', 
        'name', 
        'email', 
        'foto', 
        'password', 
        'role'
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthIdentifierName()
    {
        return 'nip';
    }
    /**
 * Validasi kegiatan yang dilakukan user ini.
 */
 public function validasiKegiatan()
    {
        return $this->hasMany(\App\Models\ValidasiKegiatan::class, 'user_id', 'id');
    }


}
