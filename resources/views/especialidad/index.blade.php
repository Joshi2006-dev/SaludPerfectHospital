@extends('layoutsH.home')
@section('title', 'Especialidades')

@section('content')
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
        <h1 class="mb-0"><strong>Especialidades Registradas</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar especialidad..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mCrearEspecialidad">Crear</button>
        </div>
    </div>

    {{-- Contenedor de las tarjetas de especialidades --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="cards-especialidades">
        @foreach($especialidades as $item)
        <div class="col especialidad-card-item" data-nombre="{{ strtolower($item->especialidad) }}">
            <div class="specialty-card">
                <div class="card-header">
                    <h5 class="card-title">{{ ucwords(strtolower($item->especialidad)) }}</h5>
                    <span class="status-btn {{ $item->estadoUso ? 'registrada' : 'sin-registrar' }}">
                        {{ $item->estadoUso ? 'Habilitado' : 'Inhabilitado' }}
                    </span>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        <strong>Descripción:</strong> {{ ucfirst(strtolower($item->descripcion)) }}
                    </p>
                </div>
                <div class="card-footer">
                    <a class="btn-azul editar" href="#" 
                       data-bs-toggle="modal" data-bs-target="#mEditarEspecialidad"
                       data-id="{{ $item->id }}"
                       data-especialidad="{{ $item->especialidad }}"
                       data-descripcion="{{ $item->descripcion }}">
                        Editar
                    </a>
                    <form action="/especialidades/estado/{{ $item->id }}" method="POST" class="form-estado d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-rojo">
                            {{ $item->estadoUso ? 'Inhabilitar' : 'Habilitar' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-4"></div>
</div>


{{-- MODAL CREAR ESPECIALIDAD --}}
<div class="modal fade" id="mCrearEspecialidad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Crear Especialidad</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/especialidades/crear" method="POST" id="formCrear">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="especialidad" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras">
                        <label for="especialidad" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="descripcion" class="form-control input-dark" required maxlength="255" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s,.]+" title="Solo se permiten letras" style="height: 100px;"></textarea>
                        <label for="descripcion" class="label-light">Descripción</label>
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


{{-- MODAL EDITAR ESPECIALIDAD --}}
<div class="modal fade" id="mEditarEspecialidad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Editar Especialidad</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="#" method="POST" id="formEditar">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="especialidad" id="especialidadE" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras">
                        <label for="especialidadE" class="label-light">Nombre</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="descripcion" id="descripcionE" class="form-control input-dark" required maxlength="255" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s,.]+" title="Solo se permiten letras" style="height: 100px;"></textarea>
                        <label for="descripcionE" class="label-light">Descripción</label>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@push('scripts')
<script>
    $(document).ready(function(){
        // Lógica para llenar el modal de Editar Especialidad
        $('.editar').on('click', function(){
            $('#especialidadE').val($(this).data('especialidad'));
            $('#descripcionE').val($(this).data('descripcion'));
            document.getElementById('formEditar').action = '/especialidades/editar/' + $(this).data('id');
        });

        // Confirmación antes de cambiar el estado
        $('.form-estado').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const texto = $(form).find('button').text().trim() === 'Inhabilitar' ?
                '¿Está seguro que desea inhabilitar esta especialidad?' :
                '¿Está seguro que desea habilitar esta especialidad?';

            Swal.fire({
                title: 'Confirmación',
                text: texto,
                icon: 'warning',
                background: '#2a2a40',
                color: 'white',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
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

        // ----------------------------------------------------
        // Lógica del buscador de tarjetas y paginación (CORREGIDA)
        // ----------------------------------------------------
        const buscador = document.getElementById('buscador');
        const cardsContainer = document.getElementById('cards-especialidades');
        const cards = Array.from(cardsContainer.querySelectorAll('.especialidad-card-item'));
        const cardsPorPagina = 10;
        let paginaActual = 1;

        // Función para filtrar las tarjetas basándose en el valor del buscador
        function filtrarCards(filtro) {
            const filtroMinusculas = filtro.toLowerCase();
            return cards.filter(card => {
                const nombreEspecialidad = card.dataset.nombre || '';
                return nombreEspecialidad.includes(filtroMinusculas);
            });
        }

        // Función para mostrar las tarjetas de una página específica
        function mostrarCardsEnPagina(filteredCards, pagina) {
            paginaActual = pagina;
            const startIndex = (pagina - 1) * cardsPorPagina;
            const endIndex = pagina * cardsPorPagina;

            // Ocultar todas las tarjetas primero para evitar duplicados
            cards.forEach(card => {
                card.style.display = 'none';
            });

            // Mostrar solo las tarjetas de la página actual
            filteredCards.slice(startIndex, endIndex).forEach(card => {
                card.style.display = 'block';
            });

            renderPaginacion(Math.ceil(filteredCards.length / cardsPorPagina), filteredCards);
        }

        // Función para renderizar los botones de paginación
        function renderPaginacion(totalPaginas, filteredCards) {
            const contenedor = document.getElementById('pagination-controls');
            contenedor.innerHTML = '';
            if (totalPaginas <= 1) return;

            for (let i = 1; i <= totalPaginas; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.classList.add('btn-paginacion');
                if (i === paginaActual) {
                    btn.classList.add('active');
                }
                btn.addEventListener('click', () => {
                    mostrarCardsEnPagina(filteredCards, i);
                });
                contenedor.appendChild(btn);
            }
        }

        // Evento principal para el buscador
        buscador.addEventListener('input', () => {
            const filtro = buscador.value;
            const filteredCards = filtrarCards(filtro);
            mostrarCardsEnPagina(filteredCards, 1); // Reiniciar a la página 1 en cada búsqueda
        });

        // Inicializar la vista al cargar la página
        mostrarCardsEnPagina(cards, 1);
    });
</script>
@endpush

@push('styles')
<style>
    .roles-permisos-container {
        padding: 20px;
        max-width: 1200px;
        margin: auto;
    }
    
    .btn-azul {
        background-color: #1e90ff;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }
    .btn-azul:hover {
        background-color: #1565c0;
    }
    .btn-rojo {
        background-color: #ff2c2c;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }
    .btn-rojo:hover {
        background-color: #cc0000;
    }
    
    /* Estilos para las tarjetas de especialidad */
    .specialty-card {
        background-color: #2b2f42;
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .specialty-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.4);
    }
    .specialty-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .specialty-card .card-title {
        font-weight: bold;
        margin: 0;
        font-size: 1.25rem;
    }
    .specialty-card .card-body {
        flex-grow: 1;
    }
    .specialty-card .card-text {
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    .specialty-card .card-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 15px;
    }

    /* Estilos de estado */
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
    
    /* Estilos de paginación */
    #pagination-controls button.btn-paginacion {
        border-radius: 5px;
        font-weight: bold;
        margin: 0 3px;
        padding: 5px 12px;
        border: none;
        cursor: pointer;
        background-color: #353a55;
        color: white;
        transition: background-color 0.3s ease;
    }
    #pagination-controls button.btn-paginacion:hover {
        background-color: #1e90ff;
    }
    #pagination-controls button.btn-paginacion.active {
        background-color: #1e90ff;
        cursor: default;
    }

    /* Modales */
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
@endpush
@endsection