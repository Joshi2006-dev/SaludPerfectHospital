@extends('layoutsH.home')

@section('title', 'Formulario Doctor')

@section('content')
{{-- Inicio de la sección principal de contenido --}}
<div class="container mt-5 pt-4">
        {{-- Contenedor principal con margen arriba y padding para separar contenido --}}
    <div class="text-center mb-4">
        {{-- Avatar con iniciales --}}
        <div class="profile-circle mx-auto mb-2" style="width:70px; height:70px; font-size:1.5rem;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        {{-- Nombre del usuario en mayúscula y minúscula estándar --}}
        <h3 class="fw-bold">{{ ucwords(strtolower($user->name )) }}</h3>
                {{-- Correo electrónico del usuario en texto secundario --}}
        <p class="text-secondary">{{ $user->email }}</p>
                {{-- Instrucción clara para el usuario --}}
        <p class="fw-bold">Llene el formulario con los datos del doctor</p>
    </div>
    {{-- Tarjeta estilizada para el formulario --}}
    <div class="card p-4 mx-auto" style="max-width:500px; background:#2a2f4a; border:none; border-radius:10px;">
            {{-- Formulario que enviará datos por POST a la ruta especificada --}}    
    <form action="/tecnico/crear-doctor/rol" method="POST">
            @csrf
            <div class="row mb-3">
                                {{-- Campos ocultos con datos esenciales del usuario --}}
                <input type="hidden" name="idUsuario" value="{{$user->id}}">

                <input type="hidden" name="dni" value="{{$user->dni}}">


                    {{-- Primer nombre, campo de texto obligatorio, precargado con el nombre del usuario --}}            
                <div class="col">
                    <input type="text" name="primer_nombre" class="form-control" placeholder="Primer nombre" required value="{{$user->name}}">
                </div>
                                {{-- Primer apellido, campo de texto obligatorio --}}
                <div class="col">
                    <input type="text" name="primer_apellido" class="form-control" placeholder="Primer apellido" required>
                </div>
            </div>
            {{-- Selector para sexo, obligatorio --}}
            <div class="mb-3">
                <select name="sexo" class="form-select" required>
                    <option value="">Seleccione Una opcion</option>
                               {{-- Iteración para mostrar opciones de sexo --}}         
                    @foreach($sexo as $sex)
                    
                    <option value="{{$sex->id}}">{{ ucwords(strtolower($sex->sexo)) }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Selector para especialidad médica, obligatorio --}}
            <div class="mb-3">
                <select name="especialidad" class="form-select" required>
                    <option value="">Seleccione Una opcion</option>
                            {{-- Iteración para mostrar opciones de especialidad --}}            
                    @foreach($especialidades as $especialidad)
                    <option value="{{$especialidad->id}}">{{ ucwords(strtolower($especialidad->especialidad)) }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Fecha de nacimiento, campo tipo date obligatorio --}}
            <div class="mb-3">
                <input type="date" name="fecha_nacimiento" class="form-control" required>
            </div>
            {{-- Teléfono, campo de texto obligatorio --}}
            <div class="mb-3">
                <input type="text" name="telefono" class="form-control" placeholder="Teléfono" required>
            </div>
            {{-- Dirección, textarea obligatorio con 2 filas --}}
            <div class="mb-3">
                <textarea name="direccion" class="form-control" placeholder="Dirección" rows="2" required></textarea>
            </div>
            {{-- Botón para enviar el formulario con estilo personalizado --}}  
            <button type="submit" class="btn w-100" style="background: var(--highlight); color:white; border-radius:20px;">
                Guardar mi información
            </button>
        </form>
    </div>
</div>
@endsection
{{-- Fin de la sección principal --}}