@extends('layouts.agenda')

@section('title', 'Inicio')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">INICIO</p>
            <h1>Agenda</h1>
            <p class="subtitle">Todooooos tus registros, en un solo lugar.</p>
        </div>
        <a class="button button-primary" href="{{ route('crear') }}"><span aria-hidden="true">+</span> Crear</a>
    </div>

    <div class="database-status {{ $databaseConnected ? 'is-connected' : 'is-disconnected' }}" role="status">
        <span class="status-dot" aria-hidden="true"></span>
        Base de datos: {{ $databaseConnected ? 'conectada' : 'sin conexión' }}
    </div>

    <section class="empty-state" aria-labelledby="empty-title">
        <div class="empty-icon" aria-hidden="true">&#9635;</div>
        <h2 id="empty-title">Tu agenda está vacía</h2>
        <p>Aquí aparecerán tus registros.</p>
    </section>
@endsection
