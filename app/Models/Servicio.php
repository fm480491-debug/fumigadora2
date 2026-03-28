<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'tipo_servicio',
        'fecha',
        'hora'
    ];
}