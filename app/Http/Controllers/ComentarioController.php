<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Encuesta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function store(Request $request, Encuesta $encuesta)
    {
        $data = $request->validate([
            'comentario' => 'required|string|max:2000'
        ]);

        Comentario::create([
            'encuesta_id' => $encuesta->id,
            'usuario_id'  => Auth::id(),
            'comentario'  => $data['comentario']
        ]);

        return back()->with('ok', 'Comentario publicado');
    }
}
