<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';

    protected $fillable = [
        'numero_compra',
        'codigo',
        'numero',
        'proveedor_id',
        'id_proveedor',
        'pedido_id',
        'id_pedido',
        'usuario_id',
        'user_id',
        'comprador_id',
        'fecha_compra',
        'fecha',
        'fecha_entrega',
        'estado',
        'total',
        'observaciones',
        'descripcion',
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'fecha' => 'date',
        'fecha_entrega' => 'date',
        'total' => 'decimal:2',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'compra_id');
    }

    public function getNumeroCompraFinalAttribute()
    {
        return $this->numero_compra
            ?? $this->codigo
            ?? $this->numero
            ?? 'COMP-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    public function getFechaCompraFinalAttribute()
    {
        return $this->fecha_compra
            ?? $this->fecha
            ?? $this->created_at;
    }

    public function getObservacionesFinalAttribute()
    {
        return $this->observaciones
            ?? $this->descripcion;
    }
}
