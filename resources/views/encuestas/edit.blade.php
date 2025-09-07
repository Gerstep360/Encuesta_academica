@extends('layouts.app')
@section('title','Editar encuesta')

@section('content')
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('encuestas.index') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">Editar encuesta</h2>
    </div>
    <div class="row" style="gap:8px">
      <button form="form-encuesta" class="btn btn-blue">Guardar cambios</button>
    </div>
  </div>

  @if(session('ok'))<div class="alert alert-ok">{{ session('ok') }}</div>@endif
  @if ($errors->any())
    <div class="alert alert-err"><ul style="margin:0; padding-left:18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="grid-2">
    <div>
      <form id="form-encuesta" method="POST" action="{{ route('encuestas.update',$encuesta) }}" class="form">
        @csrf @method('PUT')
        <label>Título</label>
        <input type="text" name="titulo" value="{{ old('titulo',$encuesta->titulo) }}" required>

        <label>Descripción</label>
        <textarea name="descripcion" rows="4" placeholder="Opcional…">{{ old('descripcion',$encuesta->descripcion) }}</textarea>

        <div class="sticky-actions">
          <button class="btn btn-blue" type="submit">Guardar</button>
        </div>
      </form>
    </div>

    <div>
      <h3 class="section-title">Preguntas actuales</h3>
      @forelse($encuesta->preguntas as $p)
        <div class="card row-between">
          <div>
            <strong>{{ $p->texto }}</strong>
            <div class="mini">Tipo: <span class="badge-soft">{{ $p->tipo }}</span></div>
            @if($p->opciones && $p->opciones->count())
              <div class="muted mini">Opciones: {{ $p->opciones->pluck('texto')->join(', ') }}</div>
            @endif
          </div>
          <form method="POST" action="{{ route('preguntas.destroy',$p) }}"
                onsubmit="return confirm('¿Quitar esta pregunta?')">
            @csrf @method('DELETE')
            <button class="btn btn-red">Eliminar</button>
          </form>
        </div>
      @empty
        <div class="empty mini">No hay preguntas aún.</div>
      @endforelse

      <h3 class="section-title">Agregar nueva pregunta</h3>
      <form method="POST" action="{{ route('preguntas.store',$encuesta) }}" class="form">
        @csrf
        <label>Texto</label>
        <input type="text" name="texto" required>

        <label>Tipo</label>
        <select name="tipo" id="tipo" onchange="document.getElementById('box-opciones').style.display = (this.value==='opcion' || this.value==='multiple') ? 'block' : 'none';" required>
          <option value="texto">Texto</option>
          <option value="opcion">Selección única</option>
          <option value="multiple">Selección múltiple</option>
          <option value="escala">Escala (1–5)</option>
        </select>

        <div id="box-opciones" style="display:none;">
          <label>Opciones (una por línea)</label>
          <textarea name="opciones" rows="4" placeholder="Opción A&#10;Opción B"></textarea>
        </div>

        <div class="sticky-actions">
          <button class="btn btn-green" type="submit">Agregar pregunta</button>
        </div>
      </form>
    </div>
  </div>
@endsection
