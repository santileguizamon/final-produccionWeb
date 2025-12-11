<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDeCancha extends Model
{
    /**
     * Nombre de la tabla (migration usa 'tipos_de_cancha')
     */
    protected $table = 'tipos_de_cancha';
     protected $fillable = [
        'nombre',
        'hora_inicio', 
        'hora_fin'
    ];

    public function canchas()
    {
        return $this->hasMany(Cancha::class, 'tipo_id');
    }
}
