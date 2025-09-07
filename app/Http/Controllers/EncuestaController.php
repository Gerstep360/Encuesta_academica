<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use App\Models\Opcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EncuestaController extends Controller
{
    // Listado (puedes usar esto para "encuestas.index")
    public function index()
    {
        $encuestas = Encuesta::with('creador')->latest()->get();
        return view('encuestas.index', compact('encuestas'));
    }

    // Form de creación
    public function create()
    {
        return view('encuestas.create');
    }

    // Guarda encuesta + preguntas (+ opciones) de forma atómica
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'                 => 'required|string|max:200',
            'descripcion'            => 'nullable|string',
            'questions'              => 'required|array|min:1',
            'questions.*.texto'      => 'required|string|max:200',
            'questions.*.tipo'       => 'required|in:texto,opcion,multiple,escala',
            'questions.*.opciones'   => 'nullable|string',
        ]);

        // helper para partir opciones: soporta CRLF, LF, CR y el edge-case "rn"
        $splitLines = function (?string $raw): array {
            if ($raw === null) return [];
            // normaliza "rn" literal a salto real (por si el navegador/inspector te lo mandó así)
            $normalized = preg_replace('/(?<!\\\\)rn/', "\n", $raw);
            // split por \r\n | \n | \r
            $parts = preg_split("/\r\n|\n|\r/", (string) $normalized);
            // limpia espacios y vacíos
            $parts = array_values(array_filter(array_map('trim', $parts), fn($v) => $v !== ''));
            return $parts;
        };

        // valida que las que son de selección traigan opciones
        foreach ($data['questions'] as $idx => $q) {
            if (in_array($q['tipo'], ['opcion','multiple'])) {
                $ops = $splitLines($q['opciones'] ?? '');
                if (empty($ops)) {
                    throw ValidationException::withMessages([
                        "questions.$idx.opciones" => "Debes ingresar opciones para la pregunta #".($idx+1)." (tipo selección).",
                    ])->redirectTo(route('encuestas.create'))->status(422);
                }
            }
        }

        DB::transaction(function () use ($data, $splitLines) {
            $encuesta = Encuesta::create([
                'titulo'     => $data['titulo'],
                'descripcion'=> $data['descripcion'] ?? null,
                'creado_por' => Auth::id(),
            ]);

            foreach ($data['questions'] as $q) {
                $preg = Pregunta::create([
                    'encuesta_id' => $encuesta->id,
                    'texto'       => $q['texto'],
                    'tipo'        => $q['tipo'],
                ]);

                if (in_array($q['tipo'], ['opcion','multiple'])) {
                    foreach ($splitLines($q['opciones'] ?? '') as $textoOp) {
                        Opcion::create(['pregunta_id' => $preg->id, 'texto' => $textoOp]);
                    }
                }
            }
        });

        return redirect()->route('encuestas.index')->with('ok', 'Encuesta creada');
    }

    // Ver encuesta para responder
    public function show(Encuesta $encuesta)
    {
        $encuesta->load([
            'creador',
            'preguntas.opciones',
            'comentarios.usuario',
        ]);
        return view('encuestas.show', compact('encuesta'));
    }

    // Editar título/desc y (opcional) añadir preguntas nuevas simples
    public function edit(Encuesta $encuesta)
    {
        $encuesta->load('preguntas.opciones');
        return view('encuestas.edit', compact('encuesta'));
    }

    public function update(Request $request, Encuesta $encuesta)
    {
        $data = $request->validate([
            'titulo'      => 'required|string|max:200',
            'descripcion' => 'nullable|string',
        ]);

        $encuesta->update($data);

        return back()->with('ok', 'Encuesta actualizada');
    }

    public function destroy(Encuesta $encuesta)
    {
        $encuesta->delete();
        return redirect()->route('encuestas.index')->with('ok', 'Encuesta eliminada');
    }
}
