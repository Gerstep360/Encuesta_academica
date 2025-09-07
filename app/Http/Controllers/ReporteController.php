<?php
// app/Http/Controllers/ReporteController.php
namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Respuesta;
use App\Models\Comentario;

class ReporteController extends Controller
{
    // CU9 – Reporte por encuesta (con desglose y nombres)
    public function encuesta(Encuesta $encuesta)
    {
        $encuesta->load([
            'creador',
            'comentarios', // si quieres contar comentarios
            'preguntas.opciones',
            'preguntas.respuestas.usuario',
            'preguntas.respuestas.opciones',
        ]);

        return view('reportes.encuesta', compact('encuesta'));
    }

    // CU10 – Reporte general
    public function general()
    {
        $totales = [
            'encuestas'   => Encuesta::count(),
            'respuestas'  => Respuesta::count(),
            'comentarios' => Comentario::count(),
        ];

        $recientes = Encuesta::withCount(['preguntas','respuestas'])
            ->latest()->take(5)->get();

        return view('reportes.general', compact('totales', 'recientes'));
    }
}
