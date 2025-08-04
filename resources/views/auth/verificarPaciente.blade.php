@extends('layoutsH.home')

@section('title', 'Formulario Paciente')

@section('content')
<div class="container mt-5 pt-4">
            {{-- Avatar circular con inicial de nombre de usuario --}}
    <div class="text-center mb-4">
        {{-- Avatar con iniciales --}}
        <div class="profile-circle mx-auto mb-2" style="width:70px; height:70px; font-size:1.5rem;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
                {{-- Nombre del usuario en formato capitalizado --}}
        <h3 class="fw-bold">{{ ucwords(strtolower($user->name )) }}</h3>
                {{-- Correo del usuario --}}
        <p class="text-secondary">{{ $user->email }}</p>
                {{-- Indicador para llenar el formulario --}}
        <p class="fw-bold">Llene el formulario con los datos del paciente</p>
    </div>
    {{-- Tarjeta para el formulario --}}
    <div class="card p-4 mx-auto" style="max-width:500px; background:#2a2f4a; border:none; border-radius:10px;">
          {{-- Formulario para crear paciente, método POST --}}
    <form action="/tecnico/crear-paciente/rol" method="POST">
            @csrf
            <div class="row mb-3">
                    {{-- Campos ocultos para idUsuario y dni --}}            
                <input type="hidden" name="idUsuario" value="{{$user->id}}">
                <input type="hidden" name="dni" value="{{$user->dni}}">
                       {{-- Primer nombre, campo requerido, precargado con nombre del usuario --}}         
                <div class="col">
                    <input type="text" name="primer_nombre" class="form-control" placeholder="Primer nombre" required value="{{$user->name}}">
                </div>
                  {{-- Primer apellido, campo requerido --}}              
                <div class="col">
                    <input type="text" name="primer_apellido" class="form-control" placeholder="Primer apellido" required>
                </div>
            </div>
            {{-- Selección de sexo, campo obligatorio --}}
            <div class="mb-3">
                <select name="sexo" class="form-select" required>
                    <option value="">Seleccione Una opcion</option>
                    @foreach($sexo as $sex)
                    <option value="{{$sex->id}}">{{ ucwords(strtolower($sex->sexo)) }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Fecha de nacimiento --}}
            <div class="mb-3">
                <input type="date" name="fecha_nacimiento" class="form-control" required>
            </div>
            {{-- Teléfono --}}
            <div class="mb-3">
                <input type="text" name="telefono" class="form-control" placeholder="Teléfono" required>
            </div>
            {{-- Dirección --}}
            <div class="mb-3">
                <textarea name="direccion" class="form-control" placeholder="Dirección" rows="2" required></textarea>
            </div>
                 {{-- Botón de envío con estilo personalizado --}}       

            <button type="submit" class="btn w-100" style="background: var(--highlight); color:white; border-radius:20px;">
                Guardar mi información
            </button>
        </form>
    </div>
</div>
@endsection
