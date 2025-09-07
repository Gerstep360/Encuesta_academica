<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    protected $table = 'respuestas';

    protected $fillable = [
        'pregunta_id', 'usuario_id', 'respuesta'
    ];
    public function opciones(){ return $this->belongsToMany(Opcion::class,'respuesta_opcion'); }

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
