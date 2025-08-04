@extends('layoutsH.home')
@section('title', 'Pacientes')
@section('content')
<div class="roles-permisos-container">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Cabecera con título, buscador y botón crear --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"><strong>Pacientes Registrados</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar paciente..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mCrearPaciente">Crear</button>
        </div>
    </div>

    <div class="card">
        <div class="tabla-div" id="tabla-pacientes">
            <div class="fila encabezado">
                <div class="col">ID</div>
                <div class="col">Paciente</div>
                <div class="col">Sexo</div>
                <div class="col">Estado de cuenta</div>
                <div class="col">Acciones</div>
            </div>
            @foreach($PacWith as $persona)
            <div class="fila visible" data-nombre="{{ strtolower($persona->nombrePaciente . ' ' . $persona->apellidoPaciente) }}">
                <div class="col">{{ $persona->idPaciente }}</div>
                <div class="col">{{ ucwords(strtolower($persona->nombrePaciente)) }} {{ ucwords(strtolower($persona->apellidoPaciente)) }}</div>
                <div class="col">{{ $persona->sexo->sexo }}</div>
                <div class="col"><span class="status-btn registrada">registrada</span></div>
                <div class="col d-flex gap-2">
                    <a class="btn-azul editar" href="#" data-bs-toggle="modal" data-bs-target="#mEditarPacientes"
                       data-id="{{ $persona->idPaciente }}"
                       data-nombre="{{ $persona->nombrePaciente }}"
                       data-apellido="{{ $persona->apellidoPaciente }}"
                       data-sexo="{{ $persona->sexo->id }}"
                       data-naci="{{ $persona->fechaNacimiento }}"
                       data-telefono="{{ $persona->telefono }}"
                       data-direccion="{{ $persona->direccion }}">Editar</a>
                </div>
            </div>
            @endforeach

            @foreach($PacWithout as $persona)
            <div class="fila visible" data-nombre="{{ strtolower($persona->nombrePaciente . ' ' . $persona->apellidoPaciente) }}">
                <div class="col">{{ $persona->idPaciente }}</div>
                <div class="col">{{ ucwords(strtolower($persona->nombrePaciente)) }} {{ ucwords(strtolower($persona->apellidoPaciente)) }}</div>
                <div class="col">{{ $persona->sexo->sexo }}</div>
                <div class="col"><span class="status-btn sin-registrar">sin registrar</span></div>
                <div class="col d-flex gap-2">
                    <a class="btn-azul editar" href="#" data-bs-toggle="modal" data-bs-target="#mEditarPacientes"
                       data-id="{{ $persona->idPaciente }}"
                       data-nombre="{{ $persona->nombrePaciente }}"
                       data-apellido="{{ $persona->apellidoPaciente }}"
                       data-sexo="{{ $persona->sexo->id }}"
                       data-naci="{{ $persona->fechaNacimiento }}"
                       data-telefono="{{ $persona->telefono }}"
                       data-direccion="{{ $persona->direccion }}">Editar</a>
                    <a class="btn-rojo registrar" href="#" data-bs-toggle="modal" data-bs-target="#mRegistrarUsuario"
                       data-id="{{ $persona->idPaciente }}"
                       data-nombre="{{ $persona->nombrePaciente }} {{ $persona->apellidoPaciente }}">Crear cuenta</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
</div>

{{-- MODAL PARA CREAR PACIENTE --}}
<div class="modal fade" id="mCrearPaciente" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Crear Paciente</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/paciente/crear" method="POST" id="miForm">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" id="idPacienteC" name="idPacienteC" class="form-control input-dark solo-numeros" required maxlength="13" autocomplete="off">
                        <label for="idPacienteC" class="label-light">Número de identidad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="nombreC" name="nombreC" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="255" autocomplete="off">
                        <label for="nombreC" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="apellidoC" name="apellidoC" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="255" autocomplete="off">
                        <label for="apellidoC" class="label-light">Apellido</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="sexoC" id="sexoC" class="form-control input-dark" required>
                            <option disabled selected>Selecciona una opción</option>
                            @foreach($sex as $sexo)
                                <option value="{{$sexo->id}}">{{$sexo->sexo}}</option>
                            @endforeach
                        </select>
                        <label for="sexoC" class="label-light">Sexo</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" id="fechanC" name="fechanC" class="form-control input-dark" required>
                        <label for="fechanC" class="label-light">Fecha de Nacimiento</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="telefonoC" name="telefonoC" class="form-control input-dark solo-numeros" required maxlength="255" autocomplete="off">
                        <label for="telefonoC" class="label-light">Teléfono</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="direccionC" id="direccionC" class="form-control input-dark" required maxlength="255" style="height: 80px;"></textarea>
                        <label for="direccionC" class="label-light">Dirección</label>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn-azul" type="submit">Guardar</button>
                    <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL PARA EDITAR PACIENTE --}}
<div class="modal fade" id="mEditarPacientes" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Editar Paciente</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="#" method="POST" id="FormEd">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" id="idPacienteU" name="idPacienteU" class="form-control input-dark" required maxlength="13" readonly autocomplete="off">
                        <label for="idPacienteU" class="label-light">Número de identidad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="nombreU" name="nombreU" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="255" autocomplete="off">
                        <label for="nombreU" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="apellidoU" name="apellidoU" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="255" autocomplete="off">
                        <label for="apellidoU" class="label-light">Apellido</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select name="sexoU" id="sexoU" class="form-control input-dark" required>
                            <option disabled selected>Selecciona una opción</option>
                            @foreach($sex as $sexo)
                                <option value="{{$sexo->id}}">{{$sexo->sexo}}</option>
                            @endforeach
                        </select>
                        <label for="sexoU" class="label-light">Sexo</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" id="fechanU" name="fechanU" class="form-control input-dark" required>
                        <label for="fechanU" class="label-light">Fecha de Nacimiento</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="telefonoU" name="telefonoU" class="form-control input-dark solo-numeros" required maxlength="255" autocomplete="off">
                        <label for="telefonoU" class="label-light">Teléfono</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="direccionU" id="direccionU" class="form-control input-dark" required maxlength="255" style="height: 80px;"></textarea>
                        <label for="direccionU" class="label-light">Dirección</label>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn-azul" type="submit">Guardar cambios</button>
                    <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL PARA REGISTRAR USUARIO --}}
<div class="modal fade" id="mRegistrarUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Registrar Cuenta</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/tecnico/crear/paciente/usuario" method="POST" id="FormR" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" id="dniR" name="dniR" class="form-control input-dark" required readonly maxlength="13" autocomplete="off">
                        <label for="dniR" class="label-light">DNI</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="nombreR" name="nombreR" class="form-control input-dark" required readonly maxlength="255" autocomplete="off">
                        <label for="nombreR" class="label-light">Nombre Completo</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" id="correoR" name="correoR" class="form-control input-dark" placeholder="ejemplo@correo.com" required maxlength="255" autocomplete="off">
                        <label for="correoR" class="label-light">Correo Electrónico</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" id="contrasenaR" name="contrasenaR" class="form-control input-dark" required maxlength="255" autocomplete="new-password">
                        <label for="contrasenaR" class="label-light">Contraseña</label>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn-azul" type="submit">Guardar</button>
                    <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        // Función para capitalizar la primera letra de cada palabra
        function capitalizarCadaPalabra(str) {
            return str.toLowerCase().split(' ').map(function(word) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }).join(' ');
        }
        
        // Lógica para llenar el modal de Editar Paciente
        $('.editar').on('click', function(){
            $('#idPacienteU').val($(this).data('id'));
            $('#nombreU').val(capitalizarCadaPalabra($(this).data('nombre')));
            $('#apellidoU').val(capitalizarCadaPalabra($(this).data('apellido')));
            $('#sexoU').val($(this).data('sexo'));
            $('#fechanU').val($(this).data('naci'));
            $('#telefonoU').val($(this).data('telefono'));
            $('#direccionU').val(capitalizarCadaPalabra($(this).data('direccion')));
            document.getElementById('FormEd').action = '/paciente/editar/' + $(this).data('id');
        });

        // Lógica para llenar el modal de Crear Cuenta
        $('.registrar').on('click', function(){
            $('#dniR').val($(this).data('id'));
            $('#nombreR').val($(this).data('nombre'));
        });

        // Función para solo permitir números en los inputs
        document.querySelectorAll('.solo-numeros').forEach(function(input) {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

        // Script de paginación y búsqueda
        const buscador = document.getElementById('buscador');
        const filas = Array.from(document.querySelectorAll('#tabla-pacientes .fila:not(.encabezado)'));
        const filasPorPagina = 10;
        let paginaActual = 1;

        function filtrarFilas() {
            const filtro = buscador.value.toLowerCase();
            filas.forEach(fila => {
                const nombre = fila.dataset.nombre || '';
                if (nombre.includes(filtro)) {
                    fila.style.display = '';
                    fila.classList.add('visible');
                } else {
                    fila.style.display = 'none';
                    fila.classList.remove('visible');
                }
            });
        }

        function mostrarPagina(pagina) {
            paginaActual = pagina;
            const visibles = filas.filter(fila => fila.classList.contains('visible'));
            const totalPaginas = Math.ceil(visibles.length / filasPorPagina);

            visibles.forEach((fila, index) => {
                fila.style.display = (index >= (pagina - 1) * filasPorPagina && index < pagina * filasPorPagina) ? '' : 'none';
            });

            renderPaginacion(totalPaginas);
        }

        function renderPaginacion(totalPaginas) {
            const contenedor = document.getElementById('pagination-controls');
            contenedor.innerHTML = '';

            if (totalPaginas <= 1) return;

            for (let i = 1; i <= totalPaginas; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.classList.toggle('active', i === paginaActual);
                btn.addEventListener('click', () => {
                    mostrarPagina(i);
                });
                contenedor.appendChild(btn);
            }
        }

        buscador.addEventListener('input', () => {
            filtrarFilas();
            mostrarPagina(1);
        });

        // Inicializar
        filas.forEach(fila => fila.classList.add('visible'));
        mostrarPagina(1);
    });
</script>

<style>
    .roles-permisos-container {
        padding: 20px;
        max-width: 1100px;
        margin: auto;
    }
    .card {
        background-color: #2b2f42;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    }
    .tabla-div {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .fila {
        display: grid;
        grid-template-columns: 1fr 1.5fr 1fr 1fr 1.5fr; /* Ajustado para pacientes */
        align-items: center;
        background-color: #353a55;
        border-radius: 8px;
        padding: 10px;
        gap: 10px;
        transition: background 0.3s ease;
        color: white;
    }
    .fila:hover {
        background-color: rgba(30,144,255,0.2);
    }
    .fila.encabezado {
        background-color: #1e90ff; /* Usando un color específico para mantener el estilo */
        font-weight: bold;
        color: white;
    }
    .col {
        font-size: 0.95rem;
    }
    .status-btn {
        border-radius: 20px;
        padding: 3px 12px;
        font-weight: bold;
        display: inline-block;
        font-size: 0.85rem;
    }
    .registrada {
        border: 2px solid #00c77b;
        color: #00c77b;
    }
    .sin-registrar {
        border: 2px solid red;
        color: red;
    }
    .btn-azul {
        background-color: #1e90ff;
        color: white;
        padding: 6px 14px;
        border-radius: 5px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-azul:hover {
        background-color: #1565c0;
    }
    .btn-rojo {
        background-color: #ff2c2c;
        color: white;
        padding: 6px 14px;
        border-radius: 5px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-rojo:hover {
        background-color: #cc0000;
    }
    /* Paginación */
    #pagination-controls button {
        border-radius: 5px;
        font-weight: bold;
        margin: 0 3px;
        padding: 5px 10px;
        border: none;
        cursor: pointer;
        background-color: #1e90ff;
        color: white;
        transition: background-color 0.3s ease;
    }
    #pagination-controls button:hover {
        background-color: #1565c0;
    }
    #pagination-controls button.active {
        background-color: #1565c0;
        cursor: default;
    }
    /* Modal */
    .modal-dark {
        background-color: #2b2f42;
        color: white;
        border-radius: 10px;
    }
    .input-dark {
        background-color: #1e1e2f !important;
        color: white !important;
        border: 1px solid #555;
    }
    .input-dark:focus {
        border-color: #1e90ff;
        box-shadow: 0 0 5px #1e90ff;
    }
    .label-light {
        color: #ffffff !important;
        font-weight: 500;
    }

    .form-floating > .form-control:focus ~ .label-light,
    .form-floating > .form-control:not(:placeholder-shown) ~ .label-light,
    .form-floating > .form-select ~ .label-light {
        background-color: transparent !important;
        color: #1e90ff !important;
    }

    .form-floating > .form-control:not(:placeholder-shown) ~ label::after,
    .form-floating > .form-control:focus ~ label::after {
        background-color: #1e1e2f !important;
    }
</style>
@endsection