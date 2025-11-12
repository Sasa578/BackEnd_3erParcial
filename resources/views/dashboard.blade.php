@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{--
    Reutilizamos la clase ".form" que ya tiene el estilo
    de tarjeta con fondo borroso.
    --}}
    <div class="form" style="max-width: 360px;">

        <span class="title">DASHBOARD</span>

        {{-- Un pequeño saludo al usuario logueado --}}
        <div style="padding: 24px; text-align: center; line-height: 1.6;">
            <p style="font-size: 1.1em; letter-spacing: 1px;">
                ¡Bienvenido,
                {{-- Usamos la relación 'persona' que definimos en el modelo --}}
                <strong>{{ Auth::user()->persona->nombres ?? Auth::user()->usuario }}</strong>!
            </p>
        </div>

        {{--
        Aquí van tus dos opciones.
        Usamos <a> (enlaces) con las clases de botón que ya creaste.
            --}}
            <div class="actions" style="padding: 0 32px 16px;">

                {{-- Enlace 1: Enviar Correo (ruta de ejemplo) --}}
                <a href="{{ route('correo.form') }}" class="button-link shine" ...>
                    Enviar Correo
                </a>

                {{-- Enlace 2: API (ruta de ejemplo) --}}
                <a href="{{ route('listar_pokemon') }}" class="button-link shine" style="margin: 12px auto; width: 100%;">
                    API Pokémon
                </a>

                <a href="{{ route('rickandmorty.index') }}" class="button-link shine"
                    style="margin: 12px auto; width: 100%;">
                    API Rick y Morty
                </a>

            </div>

            {{--
            El botón de Logout debe ser un formulario
            para enviar por POST de forma segura.
            --}}
            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                @csrf
                {{--
                Usamos la clase "flat" para que se vea como
                el botón "New Account" (sin bordes).
                --}}
                <button type="submit" class="shine flat" style="margin: 16px auto 32px;">
                    Cerrar Sesión
                </button>
            </form>

    </div>

@endsection