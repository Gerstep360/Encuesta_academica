<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Respuesta;
use App\Models\Comentario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __invoke()
    {
        $metrics = [
            'encuestas'   => Encuesta::count(),
            'respuestas'  => Respuesta::count(),
            'comentarios' => Comentario::count(),
        ];

        $userStats = null;
        if (Auth::check()) {
            $user = Auth::user();

            $respondidas = DB::table('respuestas')
                ->join('preguntas','preguntas.id','=','respuestas.pregunta_id')
                ->where('respuestas.usuario_id', $user->id)
                ->distinct()->count('preguntas.encuesta_id');

            $mias = Encuesta::where('creado_por', $user->id)->count();

            $userStats = ['respondidas' => $respondidas, 'mias' => $mias];
        }

        $recientes = Encuesta::with('creador')->latest()->take(6)->get();

        return view('home', compact('metrics','userStats','recientes'));
    }
}
