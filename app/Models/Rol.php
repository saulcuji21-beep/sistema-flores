<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $guarded = [];

    /*
    |--------------------------------------------------------------------------
    | Relación: un rol tiene muchos usuarios
    |--------------------------------------------------------------------------
    | Tu modelo se llama Usuario, no User.
    */

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relación: un rol tiene muchos permisos
    |--------------------------------------------------------------------------
    | Tabla pivote esperada:
    | rol_permiso
    |
    | Columnas esperadas:
    | rol_id
    | permiso_id
    */

    public function permisos()
    {
        return $this->belongsToMany(
            Permiso::class,
            'rol_permiso',
            'rol_id',
            'permiso_id'
        );
    }
}
