<?php

namespace App\Models;

<<<<<<< HEAD
=======
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
<<<<<<< HEAD
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'foto',
        'password',
        'role',
        'status',
        'last_login_at',
    ];

=======
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
    protected $hidden = [
        'password',
        'remember_token',
    ];
<<<<<<< HEAD
}
=======

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
>>>>>>> b5f53bc857b4b3bd93a3347a185752fdb8da528a
