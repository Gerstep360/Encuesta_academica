@extends('layouts.app')
@section('title','Usuarios')

@section('content')
  {{-- Toolbar --}}
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('dashboard') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">Usuarios</h2>
    </div>
    <div class="row" style="gap:8px">
      <form method="GET" action="{{ route('usuarios.index') }}" class="searchbox" style="flex-wrap:wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre o email…">
        <select name="rol" class="sel">
          <option value="">Todos los roles</option>
          @foreach(['direccion'=>'Dirección','secretaria'=>'Secretaría','docente'=>'Docente','estudiante'=>'Estudiante'] as $val => $label)
            <option value="{{ $val }}" @selected(request('rol')===$val)>{{ $label }}</option>
          @endforeach
        </select>
        <button class="btn btn-gray" type="submit">Buscar</button>
      </form>

      <a class="btn btn-green" href="{{ route('usuarios.create') }}">+ Registrar usuario</a>
    </div>
  </div>

  <div class="card" style="padding:0">
    <div class="table-responsive">
      <table class="table table-clean">
        <thead>
          <tr>
            <th style="width:40%">Nombre</th>
            <th style="width:32%">Email</th>
            <th style="width:16%">Rol</th>
            <th style="width:12%">Registro</th>
          </tr>
        </thead>
        <tbody>
        @forelse($usuarios as $u)
          @php
            $rol = $u->rol;
            $map = [
              'direccion' => 'badge-role badge-role--direccion',
              'secretaria'=> 'badge-role badge-role--secretaria',
              'docente'   => 'badge-role badge-role--docente',
              'estudiante'=> 'badge-role badge-role--estudiante',
            ];
          @endphp
          <tr>
            <td>
              <div class="row" style="gap:10px;align-items:center">
                <div class="avatar lg">{{ strtoupper(mb_substr($u->nombre,0,1)) }}</div>
                <div>
                  <div style="font-weight:700">{{ $u->nombre }}</div>
                  <div class="mini muted">ID #{{ $u->id }}</div>
                </div>
              </div>
            </td>
            <td>{{ $u->email }}</td>
            <td><span class="{{ $map[$rol] ?? 'badge-role' }}">{{ ucfirst($rol) }}</span></td>
            <td class="mini">{{ optional($u->created_at)->format('d/m/Y') }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="mini muted" style="text-align:center;padding:18px">No se encontraron usuarios.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Si usas paginación en el controlador: $usuarios = Usuario::query()->paginate(12); --}}
  @if(method_exists($usuarios,'links'))
    <div style="margin-top:10px">{{ $usuarios->withQueryString()->links() }}</div>
  @endif
@endsection
