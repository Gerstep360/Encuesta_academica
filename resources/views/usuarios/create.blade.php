@extends('layouts.app')
@section('title','Registrar usuario')

@section('content')
  {{-- Toolbar --}}
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('usuarios.index') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">Registrar usuario</h2>
    </div>
    <div class="row" style="gap:8px">
      <button form="form-usuario" class="btn btn-green">Guardar</button>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-err">
      <ul style="margin:0; padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('usuarios.store') }}" class="form card user-create" id="form-usuario" autocomplete="off">
    @csrf

    <div class="grid-2">
      {{-- Columna izquierda --}}
      <div>
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Nombre y apellido" required>
        @error('nombre')<div class="field-err">{{ $message }}</div>@enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="correo@dominio.com" required>
        @error('email')<div class="field-err">{{ $message }}</div>@enderror
      </div>

      {{-- Columna derecha --}}
      <div>
        <label>Contraseña</label>
        <div class="input-group">
          <input id="pwd" type="password" name="password" placeholder="Mínimo 6 caracteres" autocomplete="new-password" required>
          <button type="button" class="btn btn-light" onclick="togglePwd()" aria-label="Mostrar/ocultar contraseña">👁</button>
          <button type="button" class="btn btn-gray" onclick="genPwd()">Generar</button>
        </div>
        <div class="uc-pwd-meter" aria-live="polite">
          <div class="bar"><div id="pwdBar"></div></div>
          <div class="label" id="pwdLabel">Débil</div>
        </div>
        <div class="hint">Sugerencia: mezcla mayúsculas, minúsculas, números y símbolos. ≥ 10 caracteres.</div>
        @error('password')<div class="field-err">{{ $message }}</div>@enderror

        <label>Rol</label>
        <select name="rol" class="sel" required title="Rol del usuario">
          <option value="direccion"  @selected(old('rol')==='direccion')>Dirección</option>
          <option value="secretaria" @selected(old('rol')==='secretaria')>Secretaría</option>
          <option value="docente"    @selected(old('rol')==='docente')>Docente</option>
          <option value="estudiante" @selected(old('rol','estudiante')==='estudiante')>Estudiante</option>
        </select>
        @error('rol')<div class="field-err">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="sticky-actions">
      <a href="{{ route('usuarios.index') }}" class="btn btn-light">Cancelar</a>
      <button class="btn btn-green" type="submit">Guardar usuario</button>
    </div>
  </form>

  <script>
    function togglePwd(){
      const el = document.getElementById('pwd');
      el.type = el.type === 'password' ? 'text' : 'password';
    }
    function genPwd(){
      const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789@$!';
      let out = '';
      for(let i=0;i<12;i++) out += chars[Math.floor(Math.random()*chars.length)];
      const input = document.getElementById('pwd');
      input.value = out;
      updateStrength(out);
    }
    const pwd = document.getElementById('pwd');
    const bar = document.getElementById('pwdBar');
    const lab = document.getElementById('pwdLabel');

    pwd.addEventListener('input', e => updateStrength(e.target.value));

    function updateStrength(v) {
      const score = scorePassword(v); // 0..100
      bar.style.width = score + '%';
      let label = 'Débil'; let color = '#ef4444';
      if (score >= 35) { label = 'Media'; color = '#f59e0b'; }
      if (score >= 65) { label = 'Buena'; color = '#10b981'; }
      if (score >= 85) { label = 'Fuerte'; color = '#059669'; }
      bar.style.backgroundColor = color;
      lab.textContent = label;
    }
    function scorePassword(p) {
      if (!p) return 0;
      let score = 0;
      const hasLower = /[a-z]/.test(p);
      const hasUpper = /[A-Z]/.test(p);
      const hasNum   = /[0-9]/.test(p);
      const hasSym   = /[^A-Za-z0-9]/.test(p);
      const variety  = [hasLower, hasUpper, hasNum, hasSym].filter(Boolean).length;

      score += Math.min(60, p.length * 6);         // largo
      score += (variety - 1) * 10;                 // variedad
      if (p.length >= 10 && variety >= 3) score += 15; // bonus
      return Math.max(0, Math.min(100, score));
    }
  </script>
@endsection
