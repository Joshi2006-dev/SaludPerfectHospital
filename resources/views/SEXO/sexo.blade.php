{{-- Extiende la plantilla base --}}
@extends('layoutsH.home')

{{-- Título de la página en la pestaña del navegador --}}
@section('title', 'Lista de Sexos')


{{-- Contenido principal de la vista --}}
@section('content')
<div class="container my-4">
    <h1 class="mb-4"><strong>Sexos Registrados</strong></h1>

    <ul class="list-group">
        @foreach($sexos as $sexo)
            <li class="list-group-item">{{ $sexo->sexo }}</li>
        @endforeach
    </ul>
</div>
@endsection
{{-- Agrega estilos personalizados al stack de estilos --}}
@push('styles')
<style>
        /* Fondo claro para toda la página */
    body {
        background-color: #f5f5f5;
    }
    /* Estilo personalizado para tarjetas (aunque no se usa en este archivo) */
    .card-custom {
        background-color: #e6e6e6;
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    /* Efecto de escala al pasar el mouse por encima de la tarjeta */
    .card-custom:hover {
        transform: scale(1.03);
    }
    /* Contenido centrado dentro de una tarjeta */
        .content-card {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Texto estilizado para representar el sexo (no utilizado aquí directamente) */
    .sexo-text {
        font-size: 1.5rem;
        font-weight: bold;
        color: #00ab56;
        margin: 0;
    }
</style>
@endpush
