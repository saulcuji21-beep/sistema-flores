<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    public $timestamps = false;

    protected $fillable = [
        'numero_po',
        'cliente_id',
        'vendedor_id',
        'fecha_pedido',
        'fecha_entrega',
        'estado',
        'observaciones',
        'total'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function vendedor()
    {
        return $this->belongsTo(Usuario::class, 'vendedor_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'pedido_id');
    }
}
