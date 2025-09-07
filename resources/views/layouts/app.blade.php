<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Encuestas U')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    /* ===== Topbar base ===== */
    .topbar{
      position: sticky; top:0; z-index:50;
      display:flex; justify-content:space-between; align-items:center;
      padding:10px 16px;
      background:linear-gradient(90deg,#2d8659,#23734b);
      color:#fff;
      box-shadow:0 6px 20px rgba(0,0,0,.08);
    }
    .brand{font-size:18px;font-weight:800;color:#fff;text-decoration:none;letter-spacing:.2px}
    .nav{display:flex;gap:8px;align-items:center}
    /* ===== Nav buttons (pills) ===== */
    .navbtn{
      display:inline-flex; align-items:center; gap:8px;
      padding:8px 12px; border-radius:999px;
      background:rgba(255,255,255,.12);
      border:1px solid rgba(255,255,255,.24);
      color:#fff; text-decoration:none; font-weight:700;
      transition:background .15s ease, transform .15s ease, color .15s ease, box-shadow .15s ease;
    }
    .navbtn:hover{ background:rgba(255,255,255,.22); transform:translateY(-1px); }
    .navbtn:focus-visible{ outline:3px solid #bde6cf; outline-offset:2px; }
    .navbtn.active{
      background:#fff; color:#1f6a46; border-color:#fff;
      box-shadow:0 2px 0 rgba(0,0,0,.04);
    }
    /* ===== Right side ===== */
    .userchip{display:flex;align-items:center;gap:10px}
    .avatar{
      width:30px;height:30px;border-radius:50%;
      display:grid;place-items:center;font-weight:800;
      background:#fff;color:#2d8659;
      box-shadow:0 2px 8px rgba(0,0,0,.12);
    }
    .btn-ghost, .btn-cta{
      border-radius:10px;padding:8px 12px;font-weight:800;border:1px solid rgba(255,255,255,.26);
      background:rgba(255,255,255,.12); color:#fff; text-decoration:none; display:inline-flex; align-items:center; gap:8px;
      transition:filter .15s ease, transform .15s ease, background .15s ease, color .15s ease;
    }
    .btn-ghost:hover{ filter:brightness(1.05); transform:translateY(-1px); }
    .btn-cta{ background:#fff; color:#1f6a46; border-color:#fff; }
    .btn-cta:hover{ filter:brightness(.98); transform:translateY(-1px); }

    /* ===== Mobile ===== */
    .hamburger{
      display:none; border:0; color:#fff; background:rgba(255,255,255,.14);
      padding:8px 10px; border-radius:10px; font-weight:800;
    }
    @media (max-width: 920px){
      .topbar{flex-wrap:wrap;gap:10px}
      .hamburger{display:block}
      .nav{display:none; width:100%}
      .nav.open{
        display:flex; flex-wrap:wrap; gap:8px;
        background:rgba(0,0,0,.06); padding:8px; border-radius:12px;
      }
      .navbtn{flex:1 1 auto; justify-content:center}
    }
  </style>
</head>
<body>
  @php
    $rol = auth()->user()->rol ?? null;
    $isStaff = in_array($rol, ['direccion','secretaria','docente']);
  @endphp

  <header class="topbar">
    <div class="row" style="align-items:center;gap:12px;">
      <a href="{{ route('home') }}" class="brand">Encuestas U</a>
      <button class="hamburger" type="button" onclick="document.getElementById('mainnav').classList.toggle('open')">☰ Menú</button>

      <nav id="mainnav" class="nav">
        @auth
          @if($isStaff)
            <a class="navbtn {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">🏠 Inicio</a>
            <a class="navbtn {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">📰 Muro</a>
            <a class="navbtn {{ request()->routeIs('encuestas.*') ? 'active' : '' }}" href="{{ route('encuestas.index') }}">🗂️ Encuestas</a>
            <a class="navbtn {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.general') }}">📊 Reportes</a>
            <a class="navbtn {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">👥 Usuarios</a>
          @else
            <a class="navbtn {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">🏠 Inicio</a>
            <a class="navbtn {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">📰 Muro</a>
          @endif
        @endauth

        @guest
          <a class="navbtn {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">🏠 Inicio</a>
        @endguest
      </nav>
    </div>

    <div class="row" style="align-items:center;gap:10px;">
      @auth
        @if($isStaff)
          <a href="{{ route('encuestas.create') }}" class="btn-cta">+ Nueva encuesta</a>
        @endif

        <div class="userchip">
          <div class="avatar">{{ strtoupper(mb_substr(Auth::user()->nombre, 0, 1)) }}</div>
          <div>
            <div style="line-height:1">{{ Auth::user()->nombre }}</div>
            <small style="opacity:.85">{{ strtoupper($rol) }}</small>
          </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn-ghost" type="submit">Salir</button>
        </form>
      @else
        <a class="btn-cta" href="{{ route('login') }}">Iniciar sesión</a>
      @endauth
    </div>
  </header>

  <main class="container">
    @if(session('ok')) <div class="alert alert-ok">{{ session('ok') }}</div> @endif
    @yield('content')
  </main>

  <script>
    // Cierra el menú móvil al hacer click fuera
    document.addEventListener('click', (e) => {
      const nav = document.getElementById('mainnav');
      const btn = document.querySelector('.hamburger');
      if (!nav || !btn) return;
      if (!nav.contains(e.target) && !btn.contains(e.target)) nav.classList.remove('open');
    });
  </script>
</body>
</html>
