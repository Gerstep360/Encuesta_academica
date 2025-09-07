<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class MuroController extends Controller
{
    public function __invoke()
    {
        $encuestas = Encuesta::with(['creador','comentarios.usuario'])
            ->withCount(['preguntas','respuestas','comentarios'])
            ->latest()
            ->paginate(8);

        // IDs de encuestas ya respondidas por el usuario (solo estudiantes)
        $respondidas = [];
        if (Auth::check() && Auth::user()->rol === 'estudiante') {
            $respondidas = DB::table('respuestas')
                ->join('preguntas','preguntas.id','=','respuestas.pregunta_id')
                ->where('respuestas.usuario_id', Auth::id())
                ->distinct()
                ->pluck('preguntas.encuesta_id')
                ->toArray();
        }

        return view('muro', compact('encuestas','respondidas'));
    }
}
