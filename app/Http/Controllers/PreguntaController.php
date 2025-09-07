<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use App\Models\Opcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreguntaController extends Controller
{
    // Añadir UNA pregunta a una encuesta (desde edit/show)
    public function store(Request $request, Encuesta $encuesta)
    {
        $data = $request->validate([
            'texto'    => 'required|string|max:200',
            'tipo'     => 'required|in:texto,opcion,multiple,escala',
            'opciones' => 'nullable|string',
        ]);

        $splitLines = function (?string $raw): array {
            if ($raw === null) return [];
            $normalized = preg_replace('/(?<!\\\\)rn/', "\n", $raw);
            $parts = preg_split("/\r\n|\n|\r/", (string) $normalized);
            return array_values(array_filter(array_map('trim', $parts), fn($v) => $v !== ''));
        };

        if (in_array($data['tipo'], ['opcion','multiple'])) {
            $ops = $splitLines($data['opciones'] ?? '');
            if (empty($ops)) {
                throw ValidationException::withMessages([
                    "opciones" => "Debes ingresar opciones para esta pregunta (tipo selección).",
                ])->redirectTo(route('encuestas.edit', $encuesta))->status(422);
            }
        }

        DB::transaction(function () use ($encuesta, $data, $splitLines) {
            $preg = Pregunta::create([
                'encuesta_id' => $encuesta->id,
                'texto'       => $data['texto'],
                'tipo'        => $data['tipo'],
            ]);

            if (in_array($data['tipo'], ['opcion','multiple'])) {
                foreach ($splitLines($data['opciones'] ?? '') as $textoOp) {
                    Opcion::create(['pregunta_id' => $preg->id, 'texto' => $textoOp]);
                }
            }
        });

        return back()->with('ok', 'Pregunta agregada');
    }

    public function destroy(Pregunta $pregunta)
    {
        $pregunta->delete();
        return back()->with('ok', 'Pregunta eliminada');
    }
}
