@extends('layouts.app')
@section('title','Reporte general')

@section('content')
{{-- ACTION BAR --}}
<div class="toolbar row-between card">
  <div class="row" style="gap:8px">
    <a class="btn btn-light" href="{{ route('dashboard') }}">← Volver</a>
    @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
      <a class="btn btn-green" href="{{ route('encuestas.create') }}">+ Nueva encuesta</a>
    @endif
  </div>
  <div class="meta">Resumen global del sistema</div>
</div>

{{-- KPIs --}}
<div class="kpis">
  <div class="kpi"><span>Total encuestas</span><b>{{ $totales['encuestas'] }}</b></div>
  <div class="kpi"><span>Total respuestas</span><b>{{ $totales['respuestas'] }}</b></div>
  <div class="kpi"><span>Total comentarios</span><b>{{ $totales['comentarios'] }}</b></div>
</div>

<h3 class="section-title">Últimas encuestas</h3>

@forelse($recientes as $e)
  <div class="card survey-card">
    <div class="row-between">
      <div>
        <b class="survey-title">{{ $e->titulo }}</b>
        <div class="mini-meta">Creada el {{ $e->created_at->format('d/m/Y') }}</div>
      </div>
      <div class="row" style="gap:6px">
        <a class="btn btn-gray" href="{{ route('encuestas.show',$e) }}">Ver encuesta</a>
        <a class="btn btn-blue" href="{{ route('reportes.encuesta',$e) }}">Ver resultados</a>
      </div>
    </div>

    <div class="stats-row">
      <div class="pill">Preguntas: <b>{{ $e->preguntas_count ?? $e->preguntas->count() }}</b></div>
      <div class="pill">Respuestas: <b>{{ $e->respuestas_count ?? $e->respuestas->count() }}</b></div>
    </div>
  </div>
@empty
  <div class="card"><i>No hay encuestas recientes.</i></div>
@endforelse
@endsection
