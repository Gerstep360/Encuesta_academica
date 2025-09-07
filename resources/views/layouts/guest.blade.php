<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Encuestas U')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    /* barra superior minimal */
    .guest-top{display:flex;justify-content:space-between;align-items:center;padding:10px 16px}
    .brand{font-weight:800;color:#2d8659}
    .guest-actions a{margin-left:8px}
    /* fondo sutil de la landing */
    body.landing{background:linear-gradient(180deg,#f5faf8 0%, #f7f9fc 60%, #ffffff 100%)}
    .container-narrow{max-width:1100px;margin:24px auto;padding:0 16px}
  </style>
</head>
<body class="landing">
  <header class="guest-top">
    <div class="brand">Encuestas U</div>
    <div class="guest-actions">
      @auth
        <a class="btn btn-green" href="{{ route('dashboard') }}">Ir al muro</a>
      @else
        <a class="btn btn-light" href="{{ route('login') }}">Iniciar sesión</a>
      @endauth
    </div>
  </header>

  <main class="container-narrow">
    @yield('content')
  </main>
</body>
</html>
