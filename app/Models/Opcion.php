<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opcion extends Model
{
    protected $table = 'opciones'; // ← MUY IMPORTANTE
    protected $fillable = ['pregunta_id','texto'];

    public function pregunta(){ return $this->belongsTo(Pregunta::class); }
    public function respuestas(){
        return $this->belongsToMany(Respuesta::class, 'respuesta_opcion');
    }
}
