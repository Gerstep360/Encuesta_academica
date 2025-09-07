<nav class="topbar">
  <div class="brand">Encuestas U</div>
  @auth
  <div class="links">
    <a href="{{ route('dashboard') }}">Muro</a>
    <a href="{{ route('encuestas.index') }}">Encuestas</a>
    @if(in_array(auth()->user()->rol,['direccion','secretaria']))
      <a href="{{ route('usuarios.index') }}">Usuarios</a>
      <a href="{{ route('reportes.general') }}">Reportes</a>
    @endif
    <form method="POST" action="{{ route('logout') }}" class="inline">
      @csrf <button class="btn-link">Salir</button>
    </form>
  </div>
  @endauth
</nav>
