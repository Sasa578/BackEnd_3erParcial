@extends('layouts.app')

@section('title', 'Registro')

@section('content')

    <form class="form" method="POST" action="{{ route('register') }}" style="max-width: 280px;"> @csrf <span class="title">REGISTRO</span>
        
        <input type="text" name="nombres" placeholder="Nombres" value="{{ old('nombres') }}" required />
        @error('nombres') <span class="error-message">{{ $message }}</span> @enderror

        <input type="text" name="apellidos" placeholder="Apellidos" value="{{ old('apellidos') }}" required />
        @error('apellidos') <span class="error-message">{{ $message }}</span> @enderror

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
        @error('email') <span class="error-message">{{ $message }}</span> @enderror

        <input type="text" name="usuario" placeholder="Usuario" value="{{ old('usuario') }}" required />
        @error('usuario') <span class="error-message">{{ $message }}</span> @enderror

        <input type="password" name="contrasena" placeholder="Contraseña" required />
        @error('contrasena') <span class="error-message">{{ $message }}</span> @enderror

        <input type="password" name="contrasena_confirmation" placeholder="Confirmar Contraseña" required />

        <div class="actions">
            <div class="buttons">
                <button type="submit" class="shine">Registrarse</button>
            </div>
        </div>
    </form>

    <a href="{{ route('login') }}" class="shine flat button-link">¿Ya tienes cuenta?</a>

@endsection