@extends('layoutsH.home')
@section('title', 'Perfil')
@section('content')
<div class="container mt-5">
    <div class="row">
        <!-- Columna lateral -->
        <div class="col-md-3">
            {{-- Columna lateral con perfil y navegación --}}
            <div class="card card-dark">
                <div class="card-body text-center">
                    {{-- Avatar con iniciales del usuario --}}
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 36px;">
                        {{ auth()->user()->initials() }}
                    </div>
                    {{-- Nombre con prefijo dependiendo del rol y sexo --}}
                    <h5 class="card-title">
                        @role('Doctor')
                            @if($datos->sexo->id==1)
                                Dr.
                            @else
                                Dra.
                            @endif
                        @endrole 
                        {{ ucwords(strtolower(auth()->user()->name)) }}
                    </h5>
                    <p class="label-light">{{ auth()->user()->email }}</p>
                    <hr>
                    <ul class="nav flex-column nav-pills" id="perfilTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="perfil-tab" data-bs-toggle="pill" href="#perfil" role="tab">Perfil</a>
                        </li>
                        @role('Paciente')
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="historial-tab" data-bs-toggle="pill" href="#historial" role="tab">Historial Médico</a>
                        </li>
                        @endrole
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="password-tab" data-bs-toggle="pill" href="#password" role="tab">Cambiar Contraseña</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Columna principal con contenido dinámico de pestañas --}}
        <div class="col-md-9">
            <div class="tab-content" id="perfilTabsContent">

                {{-- Pestaña de perfil --}}
                <div class="tab-pane fade show active" id="perfil" role="tabpanel">
                    <div class="card card-dark">
                        <div class="card-header d-flex align-items-center">
                            <span class="mb-0">Información personal</span>
                        </div>
                        <div class="card-body">
                            @if(auth()->user()->hasRole('Doctor') && $datos)
                                <p><strong>ID:</strong> {{ $datos->idDoctor }}</p>
                                <p><strong>Nombre:</strong> {{ ucwords(strtolower($datos->nombreDoctor )) }} {{ ucwords(strtolower($datos->apellidoDoctor)) }}</p>
                                <p><strong>Especialidad:</strong> {{ ucwords(strtolower($datos->especialidad->especialidad)) }}</p>
                                <p><strong>Fecha de nacimiento:</strong> {{ $datos->fechaNacimiento }}</p>
                                <p><strong>Teléfono:</strong> {{ $datos->telefono }}</p>
                                <p><strong>Dirección:</strong> {{ ucwords(strtolower($datos->direccion)) }}</p>
                            @elseif(auth()->user()->hasRole('Paciente') && $datos)
                                <p><strong>ID:</strong> {{ $datos->idPaciente }}</p>
                                <p><strong>Nombre:</strong> {{ ucwords(strtolower($datos->nombrePaciente )) }} {{ ucwords(strtolower($datos->apellidoPaciente)) }}</p>
                                <p><strong>Fecha de nacimiento:</strong> {{ $datos->fechaNacimiento }}</p>
                                <p><strong>Teléfono:</strong> {{ $datos->telefono }}</p>
                                <p><strong>Dirección:</strong> {{ ucwords(strtolower($datos->direccion )) }}</p>
                            @else
                                <p><strong>Nombre completo:</strong> {{ auth()->user()->name }}</p>
                                <p><strong>Correo electrónico:</strong> {{ auth()->user()->email }}</p>
                                <p><strong>DNI:</strong> {{ auth()->user()->dni }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Pestaña de historial médico, solo visible para pacientes --}}
                <div class="tab-pane fade" id="historial" role="tabpanel">
                    <div class="card card-dark">
                        <div class="card-header d-flex align-items-center">
                            <span class="mb-0">Historial Médico</span>
                        </div>
                        <div class="card-body">
                            @if (!$historial) 
                                <a class="btn-azul" data-bs-toggle="modal" data-bs-target="#mRegistrarHistorial">Registrar mi historial medico</a>
                            @else
                                <p><strong>Alergias:</strong> {{ $historial->alergias?? 'Ninguna'}}</p>
                                <p><strong>Enfermedades base:</strong> {{ $historial->enfermedadesBase?? 'Ninguna'}}</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Pestaña para cambiar contraseña --}}
                <div class="tab-pane fade" id="password" role="tabpanel">
                    <div class="card card-dark">
                        <div class="card-header d-flex align-items-center">
                            <span class="mb-0">Cambiar Contraseña</span>
                        </div>
                        <div class="card-body">
                            <form id="formCambioContra" method="POST" action="/cambiar-clave">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="actual" class="form-label label-light">Contraseña actual</label>
                                    <input type="password" class="form-control input-dark" id="actual" name="actual" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nueva" class="form-label label-light">Nueva contraseña</label>
                                    <input type="password" class="form-control input-dark" id="nueva" name="nueva" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmar" class="form-label label-light">Confirmar nueva contraseña</label>
                                    <input type="password" class="form-control input-dark" id="confirmar" name="confirmar" required>
                                    <div id="mensaje-error" class="text-danger mt-1" style="display: none;">
                                        Las contraseñas no coinciden.
                                    </div>
                                </div>
                                @if(session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <button type="submit" class="btn-azul">Actualizar</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
{{-- Modal para registrar historial médico --}}
<div class="modal fade" id="mRegistrarHistorial" tabindex="-1" aria-labelledby="mCrearAlumnoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content modal-dark">
      <div class="modal-header border-0">
        <h2 class="modal-title">Agregar historial médico</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="/historialClinico" method="POST" id="FormR" autocomplete="off">
          @csrf
          <div class="form-floating mb-3">
            <input type="hidden" id="dniR" name="dniR" class="form-control input-dark" value="{{$datos->idPaciente}}" maxlength="13">
            <label for="dniR" class="label-light">DNI</label>
          </div>
          <div class="form-floating mb-3">
            <textarea name="alergiaR" id="alergiaR" class="form-control input-dark" maxlength="255"></textarea>
            <label for="alergiaR" class="label-light">Alergia</label>
          </div>
          <div class="form-floating mb-3">
            <textarea name="enferBaseR" id="enferBaseR" class="form-control input-dark" maxlength="255"></textarea>
            <label for="enferBaseR">Enfermedades base</label>
          </div>
        </form>
      </div>
      <div class="modal-footer border-0">
        <button class="btn-azul" type="submit" form="FormR">Guardar</button>
        <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>

{{-- Script para validación de contraseñas y mostrar tab correcta según sesión --}}
<script>
    document.getElementById("formCambioContra").addEventListener("submit", function (e) {
        const nueva = document.getElementById("nueva").value;
        const confirmar = document.getElementById("confirmar").value;
        const mensajeError = document.getElementById("mensaje-error");

        if (nueva !== confirmar) {
            e.preventDefault();
            mensajeError.style.display = "block";
        } else {
            mensajeError.style.display = "none";
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        @if (session('abrirPassword'))
            const tabTrigger = document.querySelector(`a[href="#password"]`);
            if (tabTrigger) {
                const tab = new bootstrap.Tab(tabTrigger);
                tab.show();
            }
        @endif
    });
</script>

@push('styles')
<style>
.card-dark {
    background-color: #2b2f42;
    border-radius: 10px;
    color: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}
.card-dark .card-header {
    background-color: var(--highlight);
    color: white;
    font-weight: bold;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}
.label-light {
    color: #ffffff !important;
    font-weight: 500;
}
.input-dark {
    background-color: #1e1e2f !important;
    color: white !important;
    border: 1px solid #555;
}
.input-dark:focus {
    border-color: var(--highlight);
    box-shadow: 0 0 5px var(--highlight);
}
.btn-azul {
    background-color: #1e90ff;
    color: white;
    padding: 6px 14px;
    border-radius: 5px;
    border: none;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}
.btn-azul:hover { background-color: #1565c0; }
.btn-rojo {
    background-color: #ff2c2c;
    color: white;
    padding: 6px 14px;
    border-radius: 5px;
    border: none;
    font-weight: bold;
    cursor: pointer;
}
.btn-rojo:hover { background-color: #cc0000; }
.modal-dark {
    background-color: #2b2f42;
    color: white;
    border-radius: 10px;
}
</style>
@endpush
@endsection
