@extends('layouts.guest') 
@section('title','Bienvenido')

@section('content')
  {{-- HERO --}}
  <section class="card hero-grid">
    <div class="hero-left">
      <span class="badge">Plataforma académica</span>
      <h1 class="hero-title">Encuestas <span class="hero-highlight">Académicas</span></h1>
      <p class="hero-sub">
        Crea encuestas dinámicas, recoge opiniones con contexto y toma decisiones con datos reales.
      </p>

      <div class="hero-actions">
        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-green">Ir al muro</a>
          <a href="{{ route('reportes.general') }}" class="btn btn-blue">Ver reportes</a>
          @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
            <a href="{{ route('encuestas.create') }}" class="btn btn-dark">+ Crear encuesta</a>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn btn-green">Iniciar sesión</a>
          <a href="{{ route('reportes.general') }}" class="btn btn-light">Ver resultados públicos</a>
        @endauth
      </div>

      @auth
      <div class="chips">
        <span class="chip"><span class="dot"></span> Rol: {{ auth()->user()->rol }}</span>
        <span class="chip"><span class="dot"></span> {{ $metrics['encuestas'] }} encuestas activas</span>
        <span class="chip"><span class="dot"></span> {{ $metrics['respuestas'] }} respuestas históricas</span>
      </div>
      @endauth
    </div>

    <div class="hero-right">
      <div class="blob"></div>
      <div class="float-card">
        <div class="float-title">Tipos de pregunta</div>
        <ul class="float-list">
          <li>Texto libre</li>
          <li>Selección única</li>
          <li>Selección múltiple</li>
          <li>Escala 1–5</li>
        </ul>
      </div>
      <div class="float-kpi">
        <div class="kpi-number">{{ $metrics['comentarios'] }}</div>
        <div class="kpi-label">Comentarios</div>
      </div>
    </div>
  </section>

  {{-- KPIs --}}
  <section class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-icon">🗂️</div>
      <div>
        <div class="kpi-number">{{ $metrics['encuestas'] }}</div>
        <div class="kpi-label">Encuestas</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">✅</div>
      <div>
        <div class="kpi-number">{{ $metrics['respuestas'] }}</div>
        <div class="kpi-label">Respuestas</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">💬</div>
      <div>
        <div class="kpi-number">{{ $metrics['comentarios'] }}</div>
        <div class="kpi-label">Comentarios</div>
      </div>
    </div>

    @if($userStats)
      <div class="kpi-card">
        <div class="kpi-icon">🙋</div>
        <div>
          <div class="kpi-number">{{ $userStats['respondidas'] }}</div>
          <div class="kpi-label">Mis encuestas respondidas</div>
        </div>
      </div>
      @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
        <div class="kpi-card">
          <div class="kpi-icon">✍️</div>
          <div>
            <div class="kpi-number">{{ $userStats['mias'] }}</div>
            <div class="kpi-label">Creadas por mí</div>
          </div>
        </div>
      @endif
    @endif
  </section>

  {{-- FEATURES --}}
  <section class="feature-grid">
    <div class="feature-card card">
      <div class="feature-emoji">📝</div>
      <h4>Encuestas dinámicas</h4>
      <p>Texto, selección única, múltiple y escala 1–5. Publica en minutos.</p>
    </div>
    <div class="feature-card card">
      <div class="feature-emoji">📊</div>
      <h4>Resultados claros</h4>
      <p>Porcentajes, promedios y “quién dijo qué” para feedback accionable.</p>
    </div>
    <div class="feature-card card">
      <div class="feature-emoji">🧑‍🤝‍🧑</div>
      <h4>Muro tipo feed</h4>
      <p>Un timeline de encuestas para responder y comentar rápido.</p>
    </div>
  </section>

  {{-- ÚLTIMAS ENCUESTAS --}}
  <section class="card">
    <div class="row-between" style="align-items:center">
      <h3 style="margin:0">Últimas encuestas</h3>
      <div class="row" style="gap:8px">
        <a class="btn btn-light" href="{{ route('dashboard') }}">Ver muro</a>
        @auth
          @if(in_array(auth()->user()->rol,['direccion','secretaria','docente']))
            <a class="btn btn-dark" href="{{ route('encuestas.create') }}">+ Nueva</a>
          @endif
        @endauth
      </div>
    </div>

    <div class="recent-grid">
      @forelse($recientes as $e)
        <a class="recent-item" href="{{ route('encuestas.show',$e) }}">
          <div class="avatar sm">{{ strtoupper(mb_substr($e->creador->nombre,0,1)) }}</div>
          <div class="recent-body">
            <b>{{ $e->titulo }}</b>
            <div class="mini">por {{ $e->creador->nombre }} • {{ $e->created_at->diffForHumans() }}</div>
          </div>
          <span class="caret">›</span>
        </a>
      @empty
        <div class="empty">Aún no hay encuestas publicadas.</div>
      @endforelse
    </div>
  </section>
@endsection
