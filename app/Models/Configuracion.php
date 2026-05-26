<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    public $timestamps = false;

    protected $fillable = [
        'nombre_sistema',
        'nombre_empresa',
        'ruc',
        'representante',
        'email',
        'telefono',
        'ciudad',
        'pais',
        'direccion',
        'moneda',
        'simbolo_moneda',
        'formato_fecha',
        'logo',
    ];

    protected $appends = [
        'logo_url',
    ];

    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return null;
        }

        return asset('storage/' . $this->logo);
    }
}
