<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Encuesta,Pregunta,Opcion,Usuario};

class EncuestaSeeder extends Seeder
{
    public function run(): void
    {
        $docente = Usuario::firstWhere('rol','docente') ?? Usuario::factory()->create([
            'nombre'=>'Docente Demo','email'=>'docente@demo.com','password'=>bcrypt('123456'),'rol'=>'docente'
        ]);

        $e = Encuesta::create([
            'titulo'=>'Satisfacción con la asignatura',
            'descripcion'=>'Cuéntanos tu experiencia.',
            'creado_por'=>$docente->id,
        ]);

        // texto
        Pregunta::create(['encuesta_id'=>$e->id,'texto'=>'¿Qué te gustó más?','tipo'=>'texto']);

        // opción única
        $p1 = Pregunta::create(['encuesta_id'=>$e->id,'texto'=>'Dificultad percibida','tipo'=>'opcion']);
        foreach (['Baja','Media','Alta'] as $op) Opcion::create(['pregunta_id'=>$p1->id,'texto'=>$op]);

        // múltiple
        $p2 = Pregunta::create(['encuesta_id'=>$e->id,'texto'=>'Recursos usados','tipo'=>'multiple']);
        foreach (['Diapositivas','Foro','Laboratorios','Tutorías'] as $op) Opcion::create(['pregunta_id'=>$p2->id,'texto'=>$op]);

        // escala
        Pregunta::create(['encuesta_id'=>$e->id,'texto'=>'Valora al docente (1-5)','tipo'=>'escala']);
    }
}
