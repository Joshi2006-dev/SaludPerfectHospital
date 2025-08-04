@extends('layoutsH.home')
@section('title', 'Técnicos')
@section('content')
<div class="roles-permisos-container">

    {{-- Cabecera con título, botón y buscador --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0"><strong>Técnicos Registrados</strong></h2>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar técnico..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mRegistrarUsuario">Crear</button>
        </div>
    </div>

    {{-- Tabla --}}
    <div class="card">
        @if($Tecnicos->count())
            <div class="tabla-div" id="tabla-tecnicos">
                <div class="fila encabezado">
                    <div class="col">DNI</div>
                    <div class="col">Nombre</div>
                    <div class="col">Correo</div>
                </div>
                @foreach($Tecnicos as $tecnico)
                    <div class="fila">
                        <div class="col">{{ $tecnico->dni }}</div>
                        <div class="col">{{ ucwords(strtolower($tecnico->name)) }}</div>
                        <div class="col">{{ $tecnico->email }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <p>No hay técnicos registrados.</p>
        @endif
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
</div>

{{-- Modal registrar técnico --}}
<div class="modal fade" id="mRegistrarUsuario" tabindex="-1" aria-labelledby="mCrearTecnicoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="mCrearTecnicoLabel">Registrar Técnico</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="/tecnico/crear/tecnico/usuario" method="POST" id="FormR">
                    @csrf
                    <div class="form-floating mb-3">
                        <input type="text" id="dniR" name="dniR" class="form-control input-dark" required maxlength="13">
                        <label for="dniR" class="label-light">DNI</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="nombreR" name="nombreR" class="form-control input-dark" required maxlength="255">
                        <label for="nombreR" class="label-light">Nombre Completo</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" id="correoR" name="correoR" class="form-control input-dark" required maxlength="255" autocomplete="off">
                        <label for="correoR" class="label-light">Correo Electrónico</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" id="contrasenaR" name="contrasenaR" class="form-control input-dark" required maxlength="255" autocomplete="new-password">
                        <label for="contrasenaR" class="label-light">Contraseña</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" form="FormR" class="btn-azul">Guardar</button>
                <button type="button" class="btn-rojo" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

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
    grid-template-columns: 1.5fr 2fr 2.5fr;
    align-items: center;
    background-color: #353a55;
    border-radius: 8px;
    padding: 10px;
    gap: 10px;
    transition: background 0.3s ease;
}
.fila:hover {
    background-color: rgba(30,144,255,0.2);
}
.fila.encabezado {
    background-color: var(--highlight);
    font-weight: bold;
    color: white;
}
.col {
    color: white;
    font-size: 0.95rem;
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
}
.btn-rojo:hover {
    background-color: #cc0000;
}

/* Modal oscuro */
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
    border-color: var(--highlight);
    box-shadow: 0 0 5px var(--highlight);
}
/* Labels claros */
.label-light {
    color: #ffffff !important;
    font-weight: 500;
}

/* Estilos paginación */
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
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscador');
    const filas = Array.from(document.querySelectorAll('#tabla-tecnicos .fila:not(.encabezado)'));
    const filasPorPagina = 10;
    let paginaActual = 1;

    function filtrarFilas() {
        const filtro = buscador.value.toLowerCase();

        filas.forEach(fila => {
            const nombre = fila.querySelectorAll('.col')[1].textContent.toLowerCase();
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

@endsection
