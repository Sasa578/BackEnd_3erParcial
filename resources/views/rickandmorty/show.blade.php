@extends('layouts.app')

@section('title', $character['name'])

@section('content')
<style>
    /* Reutilizamos estilos de Pokémon y añadimos los de R&M */
    .character-image-container {
        padding: 16px;
        text-align: center;
        background: #00000016;
        border-radius: 6px;
        margin: 16px 24px 24px;
    }
    .character-image {
        width: 100%;
        max-width: 250px;
        height: 250px;
        object-fit: cover; /* 'cover' funciona bien para fotos de R&M */
        border-radius: 50%; /* Imágenes circulares */
        border: 4px solid #ffffff16;
    }
    .character-details {
        padding: 0 24px;
        color: #fffafac4;
    }
    .section-title {
        font-weight: 100;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: 1.1em;
        padding-bottom: 5px;
        border-bottom: 1px solid #ffffff16;
        margin: 24px 0 16px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        text-align: center;
    }
    .info-grid div {
        background: #00000016;
        padding: 16px;
        border-radius: 4px;
    }
    .info-grid h5 {
        font-weight: 100;
        font-size: 0.9em;
        text-transform: uppercase;
        color: #fffafa8c;
        margin: 0;
    }
    .info-grid p {
        font-size: 1.1em; /* Un poco más pequeño que en Pokémon */
        font-weight: bold;
        color: #fff;
        margin: 8px 0 0;
        word-break: break-word; /* Para nombres de ubicación largos */
    }
    
    /* Badge para el estado (Alive, Dead, Unknown) */
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 10px;
        font-size: 0.9em;
        font-weight: bold;
        color: #fff;
        margin-left: 10px;
    }
    .status-badge.alive { background: #55cc44cc; } /* Verde */
    .status-badge.dead { background: #d63d2ecc; }  /* Rojo */
    .status-badge.unknown { background: #9e9e9ecc; } /* Gris */
</style>

<div class="form" style="max-width: 500px; padding-bottom: 32px;">

    <span class="title" style="padding-bottom: 16px; display: flex; align-items: center; justify-content: center; flex-wrap: wrap;">
        {{ $character['name'] }}
        
        @php 
            $statusClass = strtolower($character['status']);
        @endphp
        <span class="status-badge {{ $statusClass }}">
            {{ $character['status'] }}
        </span>
    </span>
    
    <div class="character-image-container">
        <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="character-image">
    </div>

    <div class="character-details">
        <h3 class="section-title">Información</h3>
        
        <div class="info-grid">
            <div>
                <h5>Especie</h5>
                <p>{{ $character['species'] }}</p>
            </div>
            <div>
                <h5>Género</h5>
                <p>{{ $character['gender'] }}</p>
            </div>
        </div>
        
        <div class="info-grid" style="grid-template-columns: 1fr; margin-top: 16px;">
            <div>
                <h5>Origen</h5>
                <p>{{ $character['origin']['name'] }}</p>
            </div>
        </div>
        
        <div class="info-grid" style="grid-template-columns: 1fr; margin-top: 16px;">
            <div>
                <h5>Última Ubicación</h5>
                <p>{{ $character['location']['name'] }}</p>
            </div>
        </div>
    </div>

    <a href="{{ route('rickandmorty.index') }}" class="shine flat button-link" style="margin-top: 32px;">
        Volver a la Lista
    </a>
</div>
@endsection