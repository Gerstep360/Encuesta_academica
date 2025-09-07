<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteController;

Route::middleware('auth')->group(function () {
    Route::get('/reportes/encuesta/{encuesta}', [ReporteController::class,'encuesta'])->name('reportes.encuesta');
    Route::get('/reportes/general', [ReporteController::class,'general'])->name('reportes.general');
});
