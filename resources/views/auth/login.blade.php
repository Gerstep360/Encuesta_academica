<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login | Encuestas U</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
  <div class="login-wrap">
    <!-- Panel de marca / beneficios -->
    <aside class="brand-pane">
      <div class="brand-inner">
        <div class="logo-circle">U</div>
        <h1>Encuestas <span>U</span></h1>
        <p class="lead">Participa, mide y decide con datos reales.</p>

        <ul class="benefits">
          <li>📝 Tipos de pregunta dinámicos</li>
          <li>📊 Resultados claros y porcentajes</li>
          <li>💬 Comentarios y muro tipo feed</li>
        </ul>
      </div>
      <div class="bg-shape"></div>
    </aside>

    <!-- Card de login -->
    <main class="card">
      <h2 class="title">Inicia sesión</h2>
      <p class="subtitle">Usa tu correo institucional y contraseña</p>

      @if (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-err">
          <ul>
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" id="login-form" novalidate>
        @csrf

        <label class="lbl" for="email">Email</label>
        <div class="input">
          <span class="i" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 
            2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4l-8 5L4 8V6l8 5l8-5z"/></svg>
          </span>
          <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="correo@dominio.com" required autofocus>
        </div>
        @error('email')<small class="err">{{ $message }}</small>@enderror

        <label class="lbl" for="password">Contraseña</label>
        <div class="input">
          <span class="i" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="currentColor" d="M12 17a2 2 0 1 0 0-4a2 2 0 0 0 0 4zm6-7h-1V7a5 5 0 0 0-10 0v3H6a2 2 0 0 0-2 2v8a2 
            2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zM8 7a4 4 0 1 1 8 0v3H8z"/></svg>
          </span>
          <input id="password" name="password" type="password" placeholder="********" required>
          <button type="button" class="peek" id="togglePass" aria-label="Mostrar u ocultar contraseña">👁️</button>
        </div>
        <div id="capsTip" class="caps-tip" hidden>Bloq Mayús activo</div>
        @error('password')<small class="err">{{ $message }}</small>@enderror

        <div class="row-between">
          <label class="remember">
            <input type="checkbox" name="remember"> Recordarme
          </label>
          @if (Route::has('password.request'))
            <a class="small-link" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
          @endif
        </div>

        <button class="btn-login" id="btnLogin" type="submit">
          <span class="btn-text">Entrar</span>
          <span class="spinner" aria-hidden="true"></span>
        </button>
      </form>

      <div class="foot-note">
        ¿Sin cuenta? Pide acceso a Dirección.
      </div>
    </main>
  </div>

  <script>
    // Toggle mostrar contraseña
    const pass = document.getElementById('password');
    const toggle = document.getElementById('togglePass');
    toggle.addEventListener('click', () => {
      const isPwd = pass.getAttribute('type') === 'password';
      pass.setAttribute('type', isPwd ? 'text' : 'password');
      toggle.textContent = isPwd ? '🙈' : '👁️';
    });

    // Aviso de Caps Lock
    const tip = document.getElementById('capsTip');
    ['keyup','keydown'].forEach(ev => {
      pass.addEventListener(ev, e => {
        const on = e.getModifierState && e.getModifierState('CapsLock');
        tip.hidden = !on;
      });
    });

    // Estado de carga del botón
    const form = document.getElementById('login-form');
    const btn = document.getElementById('btnLogin');
    form.addEventListener('submit', () => {
      btn.classList.add('loading');
      btn.disabled = true;
    });
  </script>
</body>
</html>
