<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuarios';

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relación: usuario pertenece a un rol
    |--------------------------------------------------------------------------
    */

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relación: usuario proveedor
    |--------------------------------------------------------------------------
    */

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Nombre visible
    |--------------------------------------------------------------------------
    */

    public function getNombreVisibleAttribute()
    {
        return $this->nombre ?? $this->name ?? $this->email;
    }
}
