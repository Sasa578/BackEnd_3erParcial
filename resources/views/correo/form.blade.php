@extends('layouts.app')

@section('title', 'Enviar Correo')

@section('content')

    {{-- 
      Añadimos un bloque <style> específico para esta vista
      para que <textarea> y los mensajes de alerta coincidan 
      con el estilo de los <input> de nuestro layout.
    --}}
    <style>
        textarea {
            line-height: 1.5;
            padding: 16px 24px;
            background: #00000012;
            letter-spacing: 1px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 100;
            width: 100%; /* Asegura que ocupe todo el ancho */
            border-radius: 0; /* Coincide con los inputs */
        }
        textarea:hover {
            background: #00000016;
        }
        textarea:focus {
            background: #00000024;
        }
        .alert {
            padding: 16px 24px;
            margin-bottom: 16px;
            border-radius: 4px;
            font-size: 14px;
            letter-spacing: 0.5px;
            text-align: center;
        }
        .alert-success {
            background: #28a74533;
            color: #d4f8dd;
        }
        .alert-error {
            background: #dc354533;
            color: #f8d7da;
        }
    </style>

    <div class="form" style="max-width: 360px;">

        <span class="title">Enviar Correo</span>

        <form method="POST" action="{{ route('correo.send') }}" style="width: 100%;">
            @csrf

            {{-- --- MOSTRAR MENSAJES DE ÉXITO O ERROR --- --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif


            {{-- Campo 1: Destinatario (Tu 'inputEmail') --}}
            <input 
                type="email" 
                name="destinatario" 
                placeholder="Destinatario (Email)" 
                value="{{ old('destinatario') }}" 
                required 
            />
            @error('destinatario')
                <span class="error-message">{{ $message }}</span>
            @enderror

            {{-- Campo 2: Asunto (El que faltaba) --}}
            <input 
                type="text" 
                name="asunto" 
                placeholder="Asunto" 
                value="{{ old('asunto') }}" 
                required 
                style="margin-top: 8px;" {{-- Pequeño espacio --}}
            />
            @error('asunto')
                <span class="error-message">{{ $message }}</span>
            @enderror

            {{-- Campo 3: Mensaje (Tu 'textarea') --}}
            <textarea 
                name="mensaje" 
                rows="5" 
                placeholder="Tu Mensaje..." 
                required 
                style="margin-top: 8px;"
            >{{ old('mensaje') }}</textarea>
            @error('mensaje')
                <span class="error-message">{{ $message }}</span>
            @enderror


            {{-- Botón de envío --}}
            <div class="actions">
                <button type="submit" class="shine" style="width: 100%;">
                    Enviar Correo
                </button>
            </div>

        </form>

        {{-- Botón para volver al Dashboard --}}
        <a href="{{ route('dashboard') }}" class="shine flat button-link" style="margin-top: -16px;">
            Volver al Dashboard
        </a>

    </div>
@endsection