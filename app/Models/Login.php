<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Login extends Authenticatable
{
    use Notifiable;

    protected $table = 'logins';

    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'email',
        'password',
        'nomor_tlp',
        'alamat',
        'no_kk',
        'banner',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}