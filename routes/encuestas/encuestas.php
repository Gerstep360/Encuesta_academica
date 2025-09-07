<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\RespuestaController;
use App\Http\Controllers\ComentarioController;

Route::middleware('auth')->group(function () {
    Route::resource('encuestas', EncuestaController::class);

    // Ruta para guardar respuestas
    Route::post('encuestas/{encuesta}/respuestas', [RespuestaController::class, 'store'])
        ->name('respuestas.store');
    Route::post('encuestas/{encuesta}/comentarios', [ComentarioController::class, 'store'])
        ->name('comentarios.store');
});