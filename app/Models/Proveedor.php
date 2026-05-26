<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'empresa',
        'email',
        'telefono',
        'direccion',
        'finca',
        'ciudad',
        'estado',
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'proveedor_id');
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'proveedor_id');
    }

    public function reclamos()
    {
        return $this->hasMany(ReclamoProveedor::class, 'proveedor_id');
    }
}
