@extends('layoutsH.home')
@section('title', 'Enfermedad')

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
        <h1 class="mb-0"><strong>Enfermedades Registradas</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar enfermedad..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mCrearEnfermedad">Crear</button>
        </div>
    </div>

    {{-- Contenedor de las tarjetas de enfermedades --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="cards-enfermedades">
        @foreach($enfermedades as $enfermedad)
        <div class="col enfermedad-card-item" data-nombre="{{ strtolower($enfermedad->enfermad) }}">
            <div class="disease-card">
                <div class="card-header">
                    <h5 class="card-title">{{ ucwords(strtolower($enfermedad->enfermad)) }}</h5>
                    <span class="status-btn {{ $enfermedad->estadoUso ? 'registrada' : 'sin-registrar' }}">
                        {{ $enfermedad->estadoUso ? 'Habilitado' : 'Inhabilitado' }}
                    </span>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        <strong>Síntomas:</strong> {{ ucfirst(strtolower($enfermedad->sintomas)) }}
                    </p>
                </div>
                <div class="card-footer">
                    <a class="btn-azul editar" href="#" 
                       data-bs-toggle="modal" data-bs-target="#meditarEnfermedad"
                       data-id="{{ $enfermedad->id }}"
                       data-enfermad="{{ $enfermedad->enfermad }}"
                       data-sintomas="{{ $enfermedad->sintomas }}">
                        Editar
                    </a>
                    <form action="{{ route('enfermedad.estado', $enfermedad->id) }}" method="POST" class="form-estado d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-rojo">
                            {{ $enfermedad->estadoUso ? 'Inhabilitar' : 'Habilitar' }}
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
    


<div class="modal fade" id="mCrearEnfermedad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Crear Enfermedad</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/enfermedad/crear" method="POST" id="formCrear">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="menfermedad" class="form-control input-dark" id="menfermedad" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s.,]+" maxlength="255">
                        <label for="menfermedad" class="label-light">Enfermedad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="msintomas" class="form-control input-dark" id="msintomas" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s.,]+" maxlength="255" style="height: 100px;"></textarea>
                        <label for="msintomas" class="label-light">Síntomas</label>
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


<div class="modal fade" id="meditarEnfermedad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h2 class="modal-title">Editar Enfermedad</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="#" method="POST" id="formEditar">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input type="text" name="eenfermedad" id="eenfermedad" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s.,]+" maxlength="255">
                        <label for="eenfermedad" class="label-light">Enfermedad</label>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea name="esintomas" id="esintomas" class="form-control input-dark" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s.,]+" maxlength="255" style="height: 100px;"></textarea>
                        <label for="esintomas" class="label-light">Síntomas</label>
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

        $('.editar').on('click', function(){
            $('#eenfermedad').val($(this).data('enfermad'));
            $('#esintomas').val($(this).data('sintomas'));
            document.getElementById('formEditar').action = '/enfermedad/editar/' + $(this).data('id');
        });


        $('.form-estado').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const texto = $(form).find('button').text().trim() === 'Inhabilitar' ?
                '¿Estás seguro que deseas inhabilitar esta enfermedad?' :
                '¿Estás seguro que deseas habilitar esta enfermedad?';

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

        const buscador = document.getElementById('buscador');
        const cards = Array.from(document.querySelectorAll('#cards-enfermedades .enfermedad-card-item'));
        const cardsPorPagina = 10;
        let paginaActual = 1;

        function filtrarYMostrar(pagina) {
            const filtro = buscador.value.toLowerCase();
            let cardsVisibles = 0;
            
            cards.forEach(card => {
                const nombreEnfermedad = card.dataset.nombre || '';
                if (nombreEnfermedad.includes(filtro)) {
                    card.classList.add('visible');
                    cardsVisibles++;
                } else {
                    card.classList.remove('visible');
                }
            });
            
            mostrarPagina(pagina, cardsVisibles);
        }

        function mostrarPagina(pagina, totalVisible) {
            paginaActual = pagina;
            const cardsVisibles = cards.filter(card => card.classList.contains('visible'));
            const totalPaginas = Math.ceil(totalVisible / cardsPorPagina);

            cardsVisibles.forEach((card, index) => {
                const startIndex = (pagina - 1) * cardsPorPagina;
                const endIndex = pagina * cardsPorPagina;
                card.style.display = (index >= startIndex && index < endIndex) ? 'block' : 'none';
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
                btn.classList.add('btn-paginacion');
                if (i === paginaActual) {
                    btn.classList.add('active');
                }
                btn.addEventListener('click', () => {
                    mostrarPagina(i, cards.filter(c => c.classList.contains('visible')).length);
                });
                contenedor.appendChild(btn);
            }
        }

        buscador.addEventListener('input', () => {
            filtrarYMostrar(1); 
        });


        filtrarYMostrar(1);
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
    

    .disease-card {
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
    .disease-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.4);
    }
    .disease-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .disease-card .card-title {
        font-weight: bold;
        margin: 0;
        font-size: 1.25rem;
    }
    .disease-card .card-body {
        flex-grow: 1;
    }
    .disease-card .card-text {
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    .disease-card .card-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 15px;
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
    .form-floating > .form-select ~ .label-light,
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label,
    .form-floating > .form-select ~ label {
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