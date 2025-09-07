<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    protected $table = 'encuestas';

    protected $fillable = [
        'titulo', 'descripcion', 'creado_por'
    ];

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }

    // Acceso a respuestas a través de preguntas
    public function respuestas()
    {
        return $this->hasManyThrough(Respuesta::class, Pregunta::class, 'encuesta_id', 'pregunta_id');
    }
}
