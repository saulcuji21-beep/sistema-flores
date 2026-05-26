<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReclamoProveedor extends Model
{
    protected $table = 'reclamos_proveedores';

    protected $guarded = [];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function flor()
    {
        return $this->belongsTo(Flor::class, 'flor_id');
    }

    public function evidencias()
    {
        return $this->hasMany(EvidenciaReclamo::class, 'reclamo_id');
    }
}
