@extends('layouts.app')
@section('title',$encuesta->titulo)

@section('content')
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('dashboard') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">{{ $encuesta->titulo }}</h2>
    </div>
    <div class="row" style="gap:8px">
      @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
        <a class="btn btn-gray" href="{{ route('encuestas.edit',$encuesta) }}">Editar</a>
        <a class="btn btn-green" href="{{ route('reportes.encuesta',$encuesta) }}">Ver resultados</a>
      @endif
    </div>
  </div>

  <div class="card">
    <div class="mini">Por {{ $encuesta->creador->nombre ?? 'N/D' }} • {{ $encuesta->created_at->format('d/m/Y') }}</div>
    @if($encuesta->descripcion)
      <p style="margin-top:8px">{{ $encuesta->descripcion }}</p>
    @endif>
  </div>

  @if(auth()->user()->rol === 'estudiante' && $encuesta->preguntas->count())
    <form method="POST" action="{{ route('respuestas.store',$encuesta) }}" class="form">
      @csrf
      @foreach($encuesta->preguntas as $p)
        <div class="card">
          <div class="row-between" style="align-items:center">
            <strong>{{ $p->texto }}</strong>
            <span class="badge-soft">{{ $p->tipo }}</span>
          </div>

          @if($p->tipo === 'texto')
            <textarea name="respuestas[{{ $p->id }}][texto]" rows="3" placeholder="Escribe tu respuesta…">{{ old('respuestas.'.$p->id.'.texto') }}</textarea>

          @elseif($p->tipo === 'escala')
            <div class="row" style="gap:8px;flex-wrap:wrap">
              @for($i=1;$i<=5;$i++)
                <label class="radiochip">
                  <input type="radio" name="respuestas[{{ $p->id }}][escala]" value="{{ $i }}"
                         @checked(old('respuestas.'.$p->id.'.escala')==$i)>
                  <span> {{ $i }} </span>
                </label>
              @endfor
            </div>

          @elseif($p->tipo === 'opcion')
            <div class="list-slim">
              @foreach($p->opciones as $op)
                <label class="radioline">
                  <input type="radio" name="respuestas[{{ $p->id }}][opcion]" value="{{ $op->id }}"
                         @checked(old('respuestas.'.$p->id.'.opcion')==$op->id)>
                  <span>{{ $op->texto }}</span>
                </label>
              @endforeach
            </div>

          @elseif($p->tipo === 'multiple')
            <div class="list-slim">
              @foreach($p->opciones as $op)
                <label class="checkline">
                  <input type="checkbox" name="respuestas[{{ $p->id }}][opciones][]" value="{{ $op->id }}"
                         @checked(collect(old('respuestas.'.$p->id.'.opciones', []))->contains($op->id))>
                  <span>{{ $op->texto }}</span>
                </label>
              @endforeach
            </div>
          @endif
        </div>
      @endforeach

      <div class="sticky-actions">
        <button class="btn btn-green" type="submit">Enviar respuestas</button>
      </div>
    </form>
  @endif

  <h3 class="section-title">Comentarios</h3>
  <div class="stack">
    @forelse($encuesta->comentarios as $c)
      <div class="card">
        <div class="row-between">
          <b>{{ $c->usuario->nombre }}</b>
          <small class="mini">{{ $c->created_at->diffForHumans() }}</small>
        </div>
        <p style="margin-top:6px">{{ $c->comentario }}</p>
      </div>
    @empty
      <div class="empty mini">No hay comentarios.</div>
    @endforelse
  </div>

  @if(auth()->user()->rol === 'estudiante')
    <form method="POST" action="{{ route('comentarios.store',$encuesta) }}" class="form" style="margin-top:12px;">
      @csrf
      <label>Nuevo comentario</label>
      <textarea name="comentario" rows="3" placeholder="Escribe algo…" required></textarea>
      <button class="btn btn-gray" type="submit">Publicar</button>
    </form>
  @endif
@endsection
