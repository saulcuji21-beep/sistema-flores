<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    protected $table = 'detalle_compra';

    public $timestamps = false;

    protected $fillable = [
        'compra_id',
        'flor_id',
        'cantidad',
        'precio_unitario',
    ];

    protected $appends = [
        'subtotal_calculado',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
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
