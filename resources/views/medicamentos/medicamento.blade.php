@extends('layoutsH.home')
@section('title', 'Medicamentos')
@section('content')

{{-- Contenedor principal con el nuevo diseño --}}
<div class="roles-permisos-container">

    {{-- Mensajes de éxito y error --}}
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
        <h1 class="mb-0"><strong>Medicamentos Registrados</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar medicamento..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mCrearMedicamento">Crear</button>
        </div>
    </div>

    <div class="card">
        <div class="tabla-div" id="tabla-medicamentos">
            <div class="fila encabezado">
                <div class="col">ID</div>
                <div class="col">Nombre</div>
                <div class="col">Unidad</div>
                <div class="col">Talla</div>
                <div class="col">Stock</div>
                <div class="col">Recomendaciones</div>
                <div class="col">Estado</div>
                <div class="col">Acciones</div>
            </div>
            {{-- Itera sobre cada medicamento y muestra sus datos --}}
            @foreach($medicamentos as $medicamento)
            <div class="fila visible" data-nombre="{{ strtolower($medicamento->nombreMedicamento) }}">
                <div class="col">{{ $medicamento->id }}</div>
                <div class="col">{{ ucwords(strtolower($medicamento->nombreMedicamento)) }}</div>
                <div class="col">{{ ucwords(strtolower($medicamento->unidad)) }}</div>
                <div class="col">{{ ucwords(strtolower($medicamento->talla)) }}</div>
                <div class="col">{{ $medicamento->stock }}</div>
                <div class="col">{{ ucfirst(strtolower($medicamento->recomendaciones)) }}</div>
                <div class="col">
                    @if($medicamento->estadoUso == 1)
                        <span class="status-btn registrada">Habilitado</span>
                    @else
                        <span class="status-btn sin-registrar">Inhabilitado</span>
                    @endif
                </div>
                <div class="col d-flex gap-2">
                    <a class="btn-azul editar" href="#"
                        data-bs-toggle="modal" data-bs-target="#meditarMedicamento"
                        data-id="{{ $medicamento->id }}"
                        data-nombre="{{ $medicamento->nombreMedicamento }}"
                        data-unidad="{{ $medicamento->unidad }}"
                        data-talla="{{ $medicamento->talla }}"
                        data-stock="{{ $medicamento->stock }}"
                        data-recomendaciones="{{ $medicamento->recomendaciones }}">
                        Editar
                    </a>
                    <form action="/medicamento/estado/{{ $medicamento->id }}" method="POST" class="form-estado d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-rojo">
                            {{ $medicamento->estadoUso == 1 ? 'Inhabilitar' : 'Habilitar' }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
</div>

{{-- MODAL PARA CREAR MEDICAMENTO --}}
<div class="modal fade" id="mCrearMedicamento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Crear Medicamento</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/medicamento/crear" method="POST" id="formCrear">
                    @csrf
                    <input type="hidden" name="estadoUso" value="1">
                    <div class="form-floating mb-3">
                        <input type="text" name="mnombre" class="form-control input-dark" required>
                        <label for="mnombre" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="munidad" class="form-control input-dark" required>
                        <label for="munidad" class="label-light">Unidad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="mstock" class="form-control input-dark" min="1" required>
                        <label for="mstock" class="label-light">Stock</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="mtalla" class="form-control input-dark" required>
                        <label for="mtalla" class="label-light">Talla</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="mrecomendaciones" id="mrecomendaciones" class="form-control input-dark" required style="height: 80px;"></textarea>
                        <label for="mrecomendaciones" class="label-light">Recomendaciones</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button class="btn-azul" type="submit" form="formCrear">Guardar</button>
                <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PARA EDITAR MEDICAMENTO --}}
<div class="modal fade" id="meditarMedicamento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Editar Medicamento</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST" id="formEditar">
                    @csrf
                    @method('PUT')
                    <div class="form-floating mb-3">
                        <input type="text" name="enombre" id="enombre" class="form-control input-dark" required>
                        <label for="enombre" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="eunidad" id="eunidad" class="form-control input-dark" required>
                        <label for="eunidad" class="label-light">Unidad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" name="estock" id="estock" class="form-control input-dark" min="1" required>
                        <label for="estock" class="label-light">Stock</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="etalla" id="etalla" class="form-control input-dark" required>
                        <label for="etalla" class="label-light">Talla</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="erecomendaciones" id="erecomendaciones" class="form-control input-dark" required style="height: 80px;"></textarea>
                        <label for="erecomendaciones" class="label-light">Recomendaciones</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button class="btn-azul" type="submit" form="formEditar">Guardar cambios</button>
                <button class="btn-rojo" type="button" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@push('scripts')
<script>
    $(document).ready(function(){
        // Función para capitalizar la primera letra de cada palabra
        function capitalizarCadaPalabra(str) {
            return str.toLowerCase().split(' ').map(function(word) {
                return word.charAt(0).toUpperCase() + word.slice(1);
            }).join(' ');
        }

        // Lógica para llenar el modal de Editar Medicamento
        $('.editar').on('click', function(){
            $('#enombre').val($(this).data('nombre'));
            $('#eunidad').val($(this).data('unidad'));
            $('#estock').val($(this).data('stock'));
            $('#etalla').val($(this).data('talla'));
            $('#erecomendaciones').val($(this).data('recomendaciones'));
            document.getElementById('formEditar').action = '/medicamento/editar/' + $(this).data('id');
        });

        // CONFIRMACIÓN MEJORADA ANTES DE CAMBIAR EL ESTADO
        $('.form-estado').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const texto = $(form).find('button').text().trim() === 'Inhabilitar' ?
                '¿Estás seguro que deseas inhabilitar este medicamento?' :
                '¿Estás seguro que deseas habilitar este medicamento?';

            Swal.fire({
                title: 'Confirmación',
                text: texto,
                icon: 'warning',
                background: '#2a2a40',
                color: 'white',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#00c77b',
                cancelButtonColor: '#d33',
                customClass: {
                    container: 'modal-swal',
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Script de paginación y búsqueda
        const buscador = document.getElementById('buscador');
        const filas = Array.from(document.querySelectorAll('#tabla-medicamentos .fila:not(.encabezado)'));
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
@endpush

@push('styles')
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
        grid-template-columns: 0.5fr 2fr 1fr 1fr 1fr 2fr 1fr 1.5fr; /* Ajustado para Medicamentos */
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
        background-color: #1e90ff;
        font-weight: bold;
        color: white;
    }
    .col {
        font-size: 0.95rem;
        word-break: break-word; /* Rompe palabras largas */
    }
    .status-btn {
        border-radius: 15px;
        padding: 3px 8px;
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
        padding: 6px 5px;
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
        padding: 6px 5px;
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
        background-color: transparent !important; /* Asegura un fondo transparente */
        color: #1e90ff !important; /* Opcional: cambia el color del label cuando está activo */
    }

    .form-floating > .form-control:not(:placeholder-shown) ~ label::after,
    .form-floating > .form-control:focus ~ label::after {
        background-color: #1e1e2f !important; /* El color del fondo del input */
    }
</style>
@endpush
@endsection