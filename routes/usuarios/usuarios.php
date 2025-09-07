<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::middleware('auth')->group(function () {
    Route::resource('usuarios', UsuarioController::class)->only(['index','create','store']);
});
