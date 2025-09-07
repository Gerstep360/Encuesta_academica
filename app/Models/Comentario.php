<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    protected $table = 'comentarios';

    protected $fillable = [
        'encuesta_id', 'usuario_id', 'comentario'
    ];

    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
