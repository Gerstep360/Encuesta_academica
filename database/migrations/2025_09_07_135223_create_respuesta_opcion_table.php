<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void {
    Schema::create('respuesta_opcion', function (Blueprint $t) {
        $t->id();
        $t->foreignId('respuesta_id')->constrained('respuestas')->cascadeOnDelete();
        $t->foreignId('opcion_id')->constrained('opciones')->cascadeOnDelete();
        $t->timestamps();
        $t->unique(['respuesta_id','opcion_id']);
    });
}
public function down(): void { Schema::dropIfExists('respuesta_opcion'); }
};
