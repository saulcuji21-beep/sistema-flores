<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flor extends Model
{
    protected $table = 'flores';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'variedad',
        'color',
        'tipo',
        'unidad',
        'precio_base',
        'estado',
    ];

    public function detallesPedido()
    {
        return $this->hasMany(DetallePedido::class, 'flor_id');
    }

    public function detallesCompra()
    {
        return $this->hasMany(DetalleCompra::class, 'flor_id');
    }

    public function reclamos()
    {
        return $this->hasMany(ReclamoProveedor::class, 'flor_id');
    }
}
