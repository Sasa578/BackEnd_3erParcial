@extends('layouts.app')

@section('title', 'Rick y Morty')

@section('content')
<style>
    /* Estilos para la cuadrícula de personajes */
    .character-grid {
        display: grid;
        /* Crea columnas flexibles que miden al menos 140px */
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 16px;
        width: 100%;
        padding: 0 16px 16px;
    }
    .character-card {
        background: #00000024;
        border: 1px solid #ffffff12;
        border-radius: 6px;
        text-decoration: none;
        color: #fffafa;
        padding: 8px;
        text-align: center;
        transition: all 0.2s ease-in-out;
    }
    .character-card:hover {
        border-color: #ffffff80;
        transform: scale(1.05); /* Efecto de zoom */
    }
    .character-card img {
        width: 100%;
        height: auto;
        border-radius: 4px; /* Bordes redondeados para la imagen */
    }
    .character-card p {
        font-size: 0.9em;
        margin: 8px 0 0;
        letter-spacing: 0.5px;
        /* Evita que nombres largos rompan el diseño */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="form" style="max-width: 700px;"> <span class="title">Rick y Morty</span>
    
    @if (session('error'))
        <div style="padding: 16px 24px; margin-bottom: 16px; background: #dc354533; color: #f8d7da; border-radius: 4px; text-align: center;">
            {{ session('error') }}
        </div>
    @endif

    <div class="character-grid">
        @foreach ($characters as $char)
            <a href="{{ route('rickandmorty.show', ['id' => $char['id']]) }}" class="character-card">
                <img src="{{ $char['image'] }}" alt="{{ $char['name'] }}">
                <p>{{ $char['name'] }}</p>
            </a>
        @endforeach
    </div>
    
    <a href="{{ route('dashboard') }}" class="shine flat button-link" style="margin-top: 16px;">
        Volver al Dashboard
    </a>
</div>
@endsection