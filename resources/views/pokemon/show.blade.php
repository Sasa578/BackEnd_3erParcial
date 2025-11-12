@extends('layouts.app')

@section('title', ucfirst($pokemon['name']))

@section('content')

{{-- 
  Estilos CSS específicos para esta vista.
  Los ponemos aquí para no "ensuciar" el layout global.
  Son una recreación de tu idea original, pero adaptada a nuestro tema oscuro.
--}}
<style>
    .pokemon-image-container {
        padding: 16px;
        text-align: center;
        background: #00000016;
        border-radius: 6px;
        margin: 16px 24px 24px; /* <-- CAMBIO: Añadido margin-top */
    }
    .pokemon-image {
        width: 100%;
        max-width: 250px;
        height: 250px;         /* <-- CAMBIO: Altura fija */
        object-fit: contain;  /* <-- CAMBIO: Asegura que la imagen quepa */
        image-rendering: pixelated; 
        transition: transform 0.3s ease;
    }
    .pokemon-image:hover {
        transform: scale(1.1);
    }
    .gallery-container {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .gallery-item {
        width: 60px;
        height: 60px;
        background: #00000024;
        border: 2px solid #ffffff12;
        border-radius: 4px;
        padding: 4px;
        cursor: pointer;
    }
    .gallery-item:hover, .gallery-item.active {
        border-color: #ffffff80;
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        image-rendering: pixelated;
    }
    .pokemon-details {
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
    .type-badge {
        padding: 6px 16px;
        border-radius: 15px;
        font-weight: 100;
        margin: 4px;
        font-size: 0.9em;
        color: white;
        text-transform: capitalize;
        display: inline-block;
    }
    .stat-bar-container {
        margin-bottom: 8px;
    }
    .stat-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.9em;
        text-transform: capitalize;
        margin-bottom: 4px;
    }
    .stat-bar {
        height: 10px;
        border-radius: 5px;
        background: #00000024;
        overflow: hidden;
    }
    .stat-fill {
        height: 100%;
        border-radius: 5px;
        background: linear-gradient(90deg, #ededed8f, #ffffff);
        transition: width 1s ease-in-out;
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
        font-size: 1.2em;
        font-weight: bold;
        color: #fff;
        margin: 8px 0 0;
    }
</style>

{{-- Reutilizamos la lógica PHP de tu vista original --}}
@php
    // Obtener la mejor imagen disponible
    $mainImage = $pokemon['sprites']['other']['official-artwork']['front_default'] 
                 ?? $pokemon['sprites']['other']['dream_world']['front_default']
                 ?? $pokemon['sprites']['front_default']
                 ?? 'https://via.placeholder.com/250x250/121416/ffffff?text=No+Image';
    
    // Imágenes alternativas para la galería
    $galleryImages = [];
    if(isset($pokemon['sprites']['other']['official-artwork']['front_default'])) $galleryImages[] = $pokemon['sprites']['other']['official-artwork']['front_default'];
    if(isset($pokemon['sprites']['other']['dream_world']['front_default'])) $galleryImages[] = $pokemon['sprites']['other']['dream_world']['front_default'];
    if(isset($pokemon['sprites']['front_default'])) $galleryImages[] = $pokemon['sprites']['front_default'];
    if(isset($pokemon['sprites']['front_shiny'])) $galleryImages[] = $pokemon['sprites']['front_shiny'];
    if(isset($pokemon['sprites']['back_default'])) $galleryImages[] = $pokemon['sprites']['back_default'];
    if(isset($pokemon['sprites']['back_shiny'])) $galleryImages[] = $pokemon['sprites']['back_shiny'];
    $galleryImages = array_filter(array_unique($galleryImages)); // Filtra nulos y duplicados

    // Colores para los tipos (de tu vista original)
    $typeColors = [
        'grass' => 'linear-gradient(45deg, #78C850, #5CA935)', 'fire' => 'linear-gradient(45deg, #F08030, #DD6610)',
        'water' => 'linear-gradient(45deg, #6890F0, #386CEB)', 'electric' => 'linear-gradient(45deg, #F8D030, #F0C108)',
        'psychic' => 'linear-gradient(45deg, #F85888, #E85078)', 'ice' => 'linear-gradient(45deg, #98D8D8, #78C8C8)',
        'dragon' => 'linear-gradient(45deg, #7038F8, #5828C8)', 'dark' => 'linear-gradient(45deg, #705848, #504038)',
        'fairy' => 'linear-gradient(45deg, #EE99AC, #E87890)', 'normal' => 'linear-gradient(45deg, #A8A878, #909060)',
        'fighting' => 'linear-gradient(45deg, #C03028, #9D2720)', 'flying' => 'linear-gradient(45deg, #A890F0, #9078C8)',
        'poison' => 'linear-gradient(45deg, #A040A0, #803880)', 'ground' => 'linear-gradient(45deg, #E0C068, #D0A850)',
        'rock' => 'linear-gradient(45deg, #B8A038, #A08830)', 'bug' => 'linear-gradient(45deg, #A8B820, #909C10)',
        'ghost' => 'linear-gradient(45deg, #705898, #604888)', 'steel' => 'linear-gradient(45deg, #B8B8D0, #A0A0B8)',
    ];
@endphp

<div class="form" style="max-width: 500px; padding-bottom: 32px;">

    <span class="title" style="padding-bottom: 16px;">
        {{ ucfirst($pokemon['name']) }}
    </span>
    <div style="text-align: center; margin-top: -16px; margin-bottom: 24px; font-size: 1.2em; color: #fffafa8c; letter-spacing: 1px;">
        #{{ str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) }}
    </div>

    <div class="pokemon-image-container">
        <img src="{{ $mainImage }}" alt="{{ $pokemon['name'] }}" class="pokemon-image" id="currentPokemonImage">
        
        @if(count($galleryImages) > 1)
        <div class="gallery-container">
            @foreach($galleryImages as $index => $galleryImage)
                <div class="gallery-item {{ $loop->first ? 'active' : '' }}" 
                     onclick="changeImage('{{ $galleryImage }}', this)">
                    <img src="{{ $galleryImage }}" alt="Vista {{ $index + 1 }}">
                </div>
            @endforeach
        </div>
        @endif
    </div>

    <div class="pokemon-details">

        <h3 class="section-title">Tipos</h3>
        <div style="text-align: center;">
            @foreach($pokemon['types'] as $type)
                @php
                    $gradient = $typeColors[$type['type']['name']] ?? 'linear-gradient(45deg, #667eea, #764ba2)';
                @endphp
                <span class="type-badge" style="background: {{ $gradient }};">
                    {{ ucfirst($type['type']['name']) }}
                </span>
            @endforeach
        </div>

        <h3 class="section-title">Información</h3>
        <div class="info-grid">
            <div>
                <h5>Altura</h5>
                <p>{{ $pokemon['height'] / 10 }} m</p>
            </div>
            <div>
                <h5>Peso</h5>
                <p>{{ $pokemon['weight'] / 10 }} kg</p>
            </div>
        </div>

        <h3 class="section-title">Estadísticas</h3>
        @foreach($pokemon['stats'] as $stat)
            <div class="stat-bar-container">
                <div class="stat-bar-label">
                    <span>{{ str_replace('-', ' ', $stat['stat']['name']) }}</span>
                    <strong>{{ $stat['base_stat'] }}</strong>
                </div>
                <div class="stat-bar">
                    <div class="stat-fill" style="width: {{ ($stat['base_stat'] / 255) * 100 }}%"></div>
                </div>
            </div>
        @endforeach

        <h3 class="section-title">Habilidades</h3>
        <div style="text-align: center;">
            @foreach($pokemon['abilities'] as $ability)
                <span class="type-badge" style="background: #00000033; border: 1px solid #ffffff16;">
                    {{ ucfirst($ability['ability']['name']) }}
                </span>
            @endforeach
        </div>
    </div>

    <a href="{{ route('listar_pokemon') }}" class="shine flat button-link" style="margin-top: 32px;">
        Volver a la Pokédex
    </a>
</div>

{{-- Reutilizamos el JS de tu vista original --}}
<script>
    // Cambiar imagen principal
    function changeImage(imageUrl, element) {
        document.getElementById('currentPokemonImage').src = imageUrl;
        
        // Remover clase active de todos los elementos
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Agregar clase active al elemento clickeado
        element.classList.add('active');
    }

    // Animación para las barras de estadísticas
    document.addEventListener('DOMContentLoaded', function() {
        const statFills = document.querySelectorAll('.stat-fill');
        statFills.forEach(fill => {
            const width = fill.style.width;
            fill.style.width = '0'; // Inicia en 0
            setTimeout(() => {
                fill.style.width = width; // Anima al ancho real
            }, 300); // Pequeño retraso para que se vea
        });
    });
</script>

@endsection