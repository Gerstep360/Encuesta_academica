{{-- resources/views/muro.blade.php --}}
@extends('layouts.app')
@section('title','Muro de encuestas')

@section('content')

{{-- TOP BAR (volver + crear + buscador) --}}
<div class="card row-between" style="align-items:center">
  <div class="row" style="gap:8px">
    <a href="{{ route('dashboard') }}" class="btn btn-light">← Volver</a>
    @if(in_array(auth()->user()->rol, ['direccion','secretaria','docente']))
      <a href="{{ route('encuestas.create') }}" class="btn btn-green">+ Nueva encuesta</a>
    @endif
  </div>
  <form method="GET" action="{{ url()->current() }}" class="feed-search">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar encuestas..." />
    <button class="btn btn-blue" type="submit">Buscar</button>
  </form>
</div>

{{-- FEED --}}
@forelse($encuestas as $e)
  <article class="post card">
    {{-- Header --}}
    <header class="post-header">
      <div class="avatar">{{ strtoupper(mb_substr($e->creador->nombre,0,1)) }}</div>
      <div class="post-meta">
        <div class="post-title">{{ $e->titulo }}</div>
        <div class="post-sub">
          por <b>{{ $e->creador->nombre }}</b> • {{ $e->created_at->diffForHumans() }}
        </div>
      </div>
      <div class="post-actions-right">
        @if(in_array(Auth::user()->rol, ['direccion','secretaria','docente']))
          <a class="icon-btn" title="Editar" href="{{ route('encuestas.edit',$e) }}">✏️</a>
          <form method="POST" action="{{ route('encuestas.destroy',$e) }}"
                onsubmit="return confirm('¿Eliminar esta encuesta?')">
            @csrf @method('DELETE')
            <button class="icon-btn" title="Eliminar">🗑️</button>
          </form>
        @endif
      </div>
    </header>

    {{-- Cuerpo --}}
    @if($e->descripcion)
      <p class="post-text">{{ $e->descripcion }}</p>
    @endif

    {{-- Métricas rápidas --}}
    <div class="post-metrics">
      <span class="pill">Preguntas: <b>{{ $e->preguntas_count }}</b></span>
      <span class="pill">Respuestas: <b>{{ $e->respuestas_count }}</b></span>
      <span class="pill">Comentarios: <b>{{ $e->comentarios_count }}</b></span>
      @if(isset($respondidas) && in_array($e->id, $respondidas))
        <span class="pill pill-ok">✔ Ya respondiste</span>
      @endif
    </div>

    {{-- Acciones principales --}}
    <div class="post-cta">
      <a class="btn btn-blue" href="{{ route('encuestas.show',$e) }}">Responder / Comentar</a>
      <a class="btn btn-gray" href="{{ route('reportes.encuesta',$e) }}">Ver resultados</a>
    </div>

    {{-- Vista previa de comentarios (máx 2) --}}
    @php $prev = $e->comentarios->take(2); @endphp
    @if($prev->count())
      <div class="comments">
        @foreach($prev as $c)
          <div class="comment">
            <div class="avatar sm">{{ strtoupper(mb_substr($c->usuario->nombre,0,1)) }}</div>
            <div class="comment-body">
              <div class="comment-head">
                <b>{{ $c->usuario->nombre }}</b>
                <span class="mini">{{ $c->created_at->diffForHumans() }}</span>
              </div>
              <div class="comment-text">{{ $c->comentario }}</div>
            </div>
          </div>
        @endforeach

        @if($e->comentarios_count > 2)
          <a class="btn-link" href="{{ route('encuestas.show',$e) }}#comentarios">
            Ver todos los comentarios ({{ $e->comentarios_count }})
          </a>
        @endif
      </div>
    @endif

    {{-- Caja rápida de comentario (estudiante) --}}
    @if(auth()->user()->rol === 'estudiante')
      <form method="POST" action="{{ route('comentarios.store',$e) }}" class="comment-form">
        @csrf
        <input type="text" name="comentario" placeholder="Escribe un comentario…" oninput="autoGrow(this)">
        <button class="btn btn-dark">Publicar</button>
      </form>
    @endif
  </article>
@empty
  <div class="card"><i>No hay encuestas publicadas aún.</i></div>
@endforelse

{{-- Paginación --}}
<div class="pagination">
  {{ $encuestas->withQueryString()->links() }}
</div>

@endsection
