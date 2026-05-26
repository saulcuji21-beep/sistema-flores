<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvidenciaReclamo extends Model
{
    protected $table = 'evidencias_reclamos';

    protected $guarded = [];

    public function reclamo()
    {
        return $this->belongsTo(ReclamoProveedor::class, 'reclamo_id');
    }
}
