<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';

    public $timestamps = false;

    protected $fillable = [
        'pedido_id',
        'flor_id',
        'cantidad',
        'precio_unitario',
        'observacion',
    ];

    protected $appends = [
        'subtotal_calculado',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function flor()
    {
        return $this->belongsTo(Flor::class, 'flor_id');
    }

    public function getSubtotalCalculadoAttribute()
    {
        return floatval($this->cantidad ?? 0) * floatval($this->precio_unitario ?? 0);
    }
}
