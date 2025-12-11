<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $fillable = [
        'nombre',
        'tipo_id', 
        'ubicacion', 
        'estado'
    ];

    public function tipo(){
        return $this->belongsTo(TipoDeCancha::class);
    }
    public function reservas(){
        return $this->hasMany(Reserva::class);
    }
}
