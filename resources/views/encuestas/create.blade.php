@extends('layouts.app')
@section('title','Crear encuesta')

@section('content')
  <div class="toolbar">
    <div class="row" style="gap:8px;align-items:center">
      <a href="{{ route('encuestas.index') }}" class="btn btn-light">← Volver</a>
      <h2 style="margin:0">Nueva encuesta</h2>
    </div>
    <div class="row" style="gap:8px">
      <button form="form-crear" class="btn btn-green">Crear</button>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-err">
      <ul style="margin:0; padding-left:18px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('encuestas.store') }}" class="form" id="form-crear">
    @csrf
    <label>Título</label>
    <input type="text" name="titulo" placeholder="Ej. Satisfacción con la asignatura" required>

    <label>Descripción (opcional)</label>
    <textarea name="descripcion" rows="3" placeholder="Contexto, instrucciones, objetivo…"></textarea>

    <h3 class="section-title">Constructor de preguntas</h3>

    {{-- Atajos de tipo --}}
    <div class="row" style="gap:6px;flex-wrap:wrap;margin-bottom:8px">
      <button type="button" class="btn btn-chip" onclick="agregarPregunta('texto')">+ Texto</button>
      <button type="button" class="btn btn-chip" onclick="agregarPregunta('opcion')">+ Selección única</button>
      <button type="button" class="btn btn-chip" onclick="agregarPregunta('multiple')">+ Selección múltiple</button>
      <button type="button" class="btn btn-chip" onclick="agregarPregunta('escala')">+ Escala 1–5</button>
    </div>

    <div id="preguntas"></div>

    <div class="sticky-actions">
      <button type="button" class="btn btn-blue" onclick="agregarPregunta()">+ Agregar pregunta</button>
      <button class="btn btn-green" type="submit">Crear encuesta</button>
    </div>
  </form>

  <script>
  let idx = 0;

  function plantillaPregunta(i, preset = 'texto'){
    const showOpts = (preset==='opcion' || preset==='multiple') ? '' : 'display:none;';
    return `
    <div class="card qcard" data-i="${i}">
      <div class="row-between" style="align-items:center">
        <div class="row" style="gap:8px;align-items:center">
          <strong>Pregunta #${i+1}</strong>
          <span class="badge-soft" data-role="tipoLabel">${preset}</span>
        </div>
        <div class="row" style="gap:6px">
          <button type="button" class="btn btn-light" onclick="duplicar(this)">Duplicar</button>
          <button type="button" class="btn btn-red" onclick="this.closest('.qcard').remove()">Quitar</button>
        </div>
      </div>

      <label>Texto</label>
      <input type="text" name="questions[${i}][texto]" placeholder="Escribe la pregunta…" required>

      <label>Tipo</label>
      <select name="questions[${i}][tipo]" onchange="toggleOpciones(this, ${i})" required>
        <option value="texto"   ${preset==='texto'?'selected':''}>Texto</option>
        <option value="opcion"  ${preset==='opcion'?'selected':''}>Selección única</option>
        <option value="multiple"${preset==='multiple'?'selected':''}>Selección múltiple</option>
        <option value="escala"  ${preset==='escala'?'selected':''}>Escala (1–5)</option>
      </select>

      <div class="opciones" id="opciones-${i}" style="${showOpts} margin-top:8px;">
        <label>Opciones (una por línea)</label>
        <textarea name="questions[${i}][opciones]" rows="4" placeholder="Opción A&#10;Opción B"></textarea>
        <div class="mini muted">Para selección única o múltiple.</div>
      </div>
    </div>`;
  }

  function agregarPregunta(preset='texto'){
    const cont = document.getElementById('preguntas');
    cont.insertAdjacentHTML('beforeend', plantillaPregunta(idx++, preset));
  }

  function toggleOpciones(sel,i){
    const card = sel.closest('.qcard');
    card.querySelector('[data-role="tipoLabel"]').innerText = sel.value;
    const box = document.getElementById('opciones-'+i);
    const needs = (sel.value === 'opcion' || sel.value === 'multiple');
    box.style.display = needs ? 'block' : 'none';
  }

  function duplicar(btn){
    const src = btn.closest('.qcard');
    const preset = src.querySelector('select[name*="[tipo]"]').value || 'texto';
    agregarPregunta(preset);
    const last = document.querySelector('#preguntas .qcard:last-child');
    last.querySelector('input[name*="[texto]"]').value = src.querySelector('input[name*="[texto]"]').value;
    if (preset==='opcion' || preset==='multiple'){
      last.querySelector('textarea[name*="[opciones]"]').value = src.querySelector('textarea[name*="[opciones]"]').value;
    }
  }

  // agrega una por defecto
  agregarPregunta();

  // Normaliza saltos de línea de opciones (rn -> \n)
  document.getElementById('form-crear').addEventListener('submit', () => {
    document.querySelectorAll('textarea[name^="questions"][name$="[opciones]"]').forEach(t => {
      let v = t.value || '';
      v = v.replace(/(?<!\\)rn/g, '\n').replace(/\r\n/g, '\n').replace(/\r/g, '\n');
      t.value = v;
      const sel = t.closest('.qcard').querySelector('select[name*="[tipo]"]').value;
      if ((sel==='opcion' || sel==='multiple') && !v.trim()){
        alert('Debes ingresar opciones en las preguntas de selección.');
        t.focus();
        event.preventDefault();
      }
    });
  });
  </script>
@endsection
