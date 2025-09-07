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
        Schema::create('opciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pregunta_id')->constrained('preguntas')->cascadeOnDelete();
            $t->string('texto', 200);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('opciones'); }
};
