@extends('layouts.app')
@section('title', 'Resultados: '.$encuesta->titulo)

@section('content')
<a id="top"></a>

{{-- ACTION BAR --}}
<div class="toolbar row-between card">
  <div>
    <a class="btn btn-light" href="{{ url()->previous() }}"
       onclick="if(history.length>1){history.back();return false;}">← Volver</a>
    <a class="btn btn-gray" href="{{ route('encuestas.show',$encuesta) }}">Ver encuesta</a>
    <button class="btn btn-outline" onclick="window.print()">Imprimir</button>
  </div>
  <div class="meta">
    por <b>{{ $encuesta->creador->nombre ?? '—' }}</b> • {{ $encuesta->created_at->format('d/m/Y') }}
  </div>
</div>

{{-- KPIs --}}
@php
  $totalRespuestas = $encuesta->preguntas->sum(fn($p) => $p->respuestas->count());
@endphp
<div class="kpis">
  <div class="kpi"><span>Total de preguntas</span><b>{{ $encuesta->preguntas->count() }}</b></div>
  <div class="kpi"><span>Total de respuestas</span><b>{{ $totalRespuestas }}</b></div>
  <div class="kpi"><span>Total de comentarios</span><b>{{ $encuesta->comentarios->count() }}</b></div>
</div>

{{-- ÍNDICE DE PREGUNTAS --}}
<div class="card toc">
  <b class="block mb-2">Navegar preguntas</b>
  <div class="toc-grid">
    @foreach($encuesta->preguntas as $p)
      <a href="#q{{ $p->id }}" class="toc-link">
        {{ Str::limit($p->texto, 60) }}
        <span class="badge">{{ $p->tipo }}</span>
      </a>
    @endforeach
  </div>
</div>

{{-- DETALLE --}}
<h3 class="section-title">Detalle por pregunta</h3>

@foreach($encuesta->preguntas as $p)
  @php
    $respuestas = $p->respuestas;
    $totalResp  = $respuestas->count(); // personas que respondieron esta pregunta
  @endphp

  <div id="q{{ $p->id }}" class="card question">
    <div class="row-between">
      <div class="q-title">
        <strong>{{ $p->texto }}</strong>
        <span class="badge">{{ $p->tipo }}</span>
      </div>
      <a href="#top" class="btn btn-light sm">↑ Arriba</a>
    </div>

    {{-- RESUMEN POR TIPO --}}
    @if($p->tipo === 'escala')
      @php
        $vals = $respuestas->pluck('respuesta')->filter()->map(fn($v)=>(int)$v);
        $avg  = $vals->count() ? round($vals->avg(), 2) : null;
        $scaleCounts = [1=>0,2=>0,3=>0,4=>0,5=>0];
        foreach($vals as $v){ if(isset($scaleCounts[$v])) $scaleCounts[$v]++; }
      @endphp
      <p class="meta">Respuestas: {{ $totalResp }} @if(!is_null($avg)) • Promedio: <b>{{ $avg }}</b> / 5 @endif</p>

      <div class="bars">
        @for($i=1; $i<=5; $i++)
          @php
            $c   = $scaleCounts[$i] ?? 0;
            $pct = $totalResp ? round($c * 100 / $totalResp) : 0;
          @endphp
          <div class="bar-row">
            <div class="bar-label">Valor {{ $i }}</div>
            <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
            <div class="bar-meta">{{ $c }} ({{ $pct }}%)</div>
          </div>
        @endfor
      </div>

    @elseif($p->tipo === 'opcion')
      @php
        // % sobre personas (una sola opción por persona)
        $counts = [];
        foreach($p->opciones as $op){ $counts[$op->id] = 0; }
        foreach($respuestas as $r){
          foreach($r->opciones as $op){
            if(isset($counts[$op->id])) $counts[$op->id]++;
          }
        }
      @endphp

      <div class="bars">
        @foreach($p->opciones as $op)
          @php
            $c   = $counts[$op->id] ?? 0;
            $pct = $totalResp ? round($c * 100 / $totalResp) : 0;
          @endphp
          <div class="bar-row">
            <div class="bar-label">{{ $op->texto }}</div>
            <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
            <div class="bar-meta">{{ $c }} ({{ $pct }}%)</div>
          </div>
        @endforeach
        <p class="meta">Personas que respondieron: {{ $totalResp }}</p>
      </div>

    @elseif($p->tipo === 'multiple')
      @php
        // % sobre total de selecciones
        $counts = [];
        foreach($p->opciones as $op){ $counts[$op->id] = 0; }
        foreach($respuestas as $r){
          foreach($r->opciones as $op){
            if(isset($counts[$op->id])) $counts[$op->id]++;
          }
        }
        $totalSelecciones = array_sum($counts);
      @endphp

      <div class="bars">
        @foreach($p->opciones as $op)
          @php
            $c   = $counts[$op->id] ?? 0;
            $pct = $totalSelecciones ? round($c * 100 / $totalSelecciones) : 0;
          @endphp
          <div class="bar-row">
            <div class="bar-label">{{ $op->texto }}</div>
            <div class="progress"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
            <div class="bar-meta">{{ $c }} ({{ $pct }}%)</div>
          </div>
        @endforeach
        <p class="meta">
          Personas que respondieron: {{ $totalResp }} • Total de selecciones: {{ $totalSelecciones }}
        </p>
      </div>

    @else
      <p class="meta">Respuestas: {{ $totalResp }}</p>
    @endif

    {{-- DETALLE POR USUARIO --}}
    <div class="subcard">
      <div class="subcard-title">Quién dijo qué</div>
      <table class="table compact">
        <thead>
          <tr>
            <th>Estudiante</th>
            <th>Respuesta</th>
            <th>Fecha</th>
          </tr>
        </thead>
        <tbody>
          @forelse($respuestas as $r)
            <tr>
              <td>{{ $r->usuario->nombre ?? '—' }}</td>
              <td>
                @if($p->tipo === 'texto' || $p->tipo === 'escala')
                  {{ $r->respuesta }}
                @else
                  {{ $r->opciones->pluck('texto')->join(', ') }}
                @endif
              </td>
              <td>{{ optional($r->created_at)->format('d/m/Y H:i') }}</td>
            </tr>
          @empty
            <tr><td colspan="3">Sin respuestas aún.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endforeach

{{-- FOOTER ACTIONS --}}
<div class="row" style="gap:8px">
  <a class="btn btn-light" href="{{ url()->previous() }}"
     onclick="if(history.length>1){history.back();return false;}">← Volver</a>
  <a class="btn btn-gray" href="{{ route('reportes.general') }}">Ir a reporte general</a>
</div>
@endsection
