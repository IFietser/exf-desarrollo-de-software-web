<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔹 Métodos obligatorios de JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey(); // devuelve el ID del usuario
    }

    public function getJWTCustomClaims()
    {
        return []; // aquí puedes meter claims extra si quieres
    }
}
