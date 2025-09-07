<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MuroController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', MuroController::class)->name('dashboard');
});
