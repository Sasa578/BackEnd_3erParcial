@extends('layouts.app')

@section('title', 'Pokédex')

@section('content')

    <div class="form" style="max-width: 360px;">

        <span class="title">Pokédex</span>

        {{-- Alerta de error si la API falla o no se encuentra un Pokémon --}}
        @if (session('error'))
            <div style="padding: 16px 24px; margin-bottom: 16px; background: #dc354533; color: #f8d7da; border-radius: 4px; text-align: center;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Contenedor de la lista de Pokémon --}}
        <div class="actions" style="padding: 0 32px 16px;">
            
            @foreach ($pokemons as $pokemon)
                <a href="{{ route('pokemon.show', ['nombre' => $pokemon['name']]) }}" 
                   class="button-link shine" 
                   style="margin: 8px auto; width: 100%; text-transform: capitalize;">
                    {{ $pokemon['name'] }}
                </a>
            @endforeach
            
        </div>

        {{-- Botón para volver al Dashboard --}}
        <a href="{{ route('dashboard') }}" class="shine flat button-link" style="margin-top: 16px;">
            Volver al Dashboard
        </a>

    </div>

@endsection