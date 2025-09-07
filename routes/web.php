<?php

use Illuminate\Support\Facades\Route;

// Bienvenida / redirección simple (opcional)
require __DIR__.'/home.php';
// Incluir archivos de rutas (heredan el middleware "web")
require __DIR__.'/auth/login.php';
require __DIR__.'/muro.php';
require __DIR__.'/encuestas/encuestas.php';

// Opcionales, si ya tienes controladores y vistas:
require __DIR__.'/usuarios/usuarios.php';
require __DIR__.'/reportes/reportes.php';
