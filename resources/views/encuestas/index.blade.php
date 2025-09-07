@extends('layouts.app')
@section('title','Mis encuestas')

@section('content')
  {{-- Toolbar superior --}}
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('dashboard') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">Encuestas</h2>
    </div>

    <div class="row" style="gap:8px">
      <form method="GET" action="{{ route('encuestas.index') }}" class="searchbox">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar encuestas…">
        <button class="btn btn-gray" type="submit">Buscar</button>
      </form>

      @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
        <a class="btn btn-green" href="{{ route('encuestas.create') }}">+ Crear encuesta</a>
      @endif
    </div>
  </div>

  @forelse($encuestas as $e)
    <div class="card">
      <div class="row-between">
        <div>
          <h4 class="h4-no-mt">{{ $e->titulo }}</h4>
          <div class="mini">
            por {{ $e->creador->nombre ?? 'N/D' }} • {{ $e->created_at->format('d/m/Y') }}
          </div>
          @if($e->descripcion)
            <p class="muted" style="margin-top:6px">{{ Str::limit($e->descripcion,120) }}</p>
          @endif

          <div class="chips" style="margin-top:6px">
            <span class="chip">📝 {{ $e->preguntas->count() }} preguntas</span>
            <span class="chip">✅ {{ $e->respuestas->count() }} respuestas</span>
            <span class="chip">💬 {{ $e->comentarios->count() }} comentarios</span>
          </div>
        </div>

        <div class="row" style="gap:8px;align-items:flex-start">
          <a class="btn btn-blue" href="{{ route('encuestas.show',$e) }}">Ver / Responder</a>

          @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
            <a class="btn btn-gray" href="{{ route('reportes.encuesta',$e) }}">Resultados</a>
            <a class="btn btn-light" href="{{ route('encuestas.edit',$e) }}">Editar</a>
            <form method="POST" action="{{ route('encuestas.destroy',$e) }}"
                  onsubmit="return confirm('¿Eliminar encuesta?')">
              @csrf @method('DELETE')
              <button class="btn btn-red" type="submit">Eliminar</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  @empty
    <div class="empty">
      <div class="empty-title">Sin encuestas aún</div>
      @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
        <a href="{{ route('encuestas.create') }}" class="btn btn-green">Crear la primera</a>
      @endif
    </div>
  @endforelse
@endsection
