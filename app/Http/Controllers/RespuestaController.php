<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Respuesta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RespuestaController extends Controller
{
    public function store(Request $request, Encuesta $encuesta)
    {
        $payload = $request->validate([
            'respuestas' => 'required|array'
        ]);

        DB::transaction(function () use ($payload, $encuesta) {
            $userId = Auth::id();

            foreach ($encuesta->preguntas as $p) {
                $r = $payload['respuestas'][$p->id] ?? null;
                if (!$r) continue;

                // Base de respuesta (para texto/escala o vínculo con opciones)
                $resp = Respuesta::updateOrCreate(
                    ['pregunta_id' => $p->id, 'usuario_id' => $userId],
                    ['respuesta'   => null]
                );

                // Limpia selección previa (si existía)
                $resp->opciones()->detach(); // many-to-many. 

                switch ($p->tipo) {
                    case 'texto':
                        $resp->update(['respuesta' => $r['texto'] ?? null]);
                        break;

                    case 'escala':
                        $valor = isset($r['escala']) ? (string)intval($r['escala']) : null;
                        $resp->update(['respuesta' => $valor]);
                        break;

                    case 'opcion':
                        if (!empty($r['opcion'])) {
                            $resp->opciones()->attach($r['opcion']); // single
                        }
                        break;

                    case 'multiple':
                        if (!empty($r['opciones']) && is_array($r['opciones'])) {
                            $resp->opciones()->attach($r['opciones']); // varias
                        }
                        break;
                }
            }
        });

        return redirect()->route('encuestas.show', $encuesta)->with('ok', 'Respuestas guardadas');
    }
}
