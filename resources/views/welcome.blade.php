@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')

    <form class="form" method="POST" action="{{ route('login') }}">
        
        @csrf

        <span class="title">HARMONY</span>
        
        <input 
            type="text" 
            name="usuario" 
            placeholder="Tu Usuario" 
            value="{{ old('usuario') }}" 
            required 
            autofocus
        />
        @error('usuario')
            <span class="error-message">{{ $message }}</span>
        @enderror

        <input 
            type="password" 
            name="contrasena" 
            placeholder="Tu Contraseña" 
            required
        />
        @error('contrasena')
            <span class="error-message">{{ $message }}</span>
        @enderror

        <div class="actions">
            <div class="buttons">
                <button type="submit" class="shine">Login</button>
            </div>
        </div>
    </form>

    <a href="{{ route('register') }}" class="shine flat button-link">New Account</a>

@endsection