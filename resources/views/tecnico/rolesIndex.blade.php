@extends('layoutsH.home')
@section('title', 'Roles')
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
        <h1 class="mb-0"><strong>Roles Registrados</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar rol..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mCrearRol">Crear</button>
        </div>
    </div>

    {{-- "Tabla" con divs --}}
    <div class="card">
        <div class="tabla-div" id="tabla-roles">
            <div class="fila encabezado">
                <div class="col">ID</div>
                <div class="col">Rol</div>
                <div class="col">Acciones</div>
            </div>
            @foreach($roles as $rol)
            <div class="fila">
                <div class="col">{{ $rol->id }}</div>
                <div class="col rol-nombre">{{ ucwords(strtolower($rol->name)) }}</div>
                <div class="col">
                    <a class="btn-permisos" href="/role/permisos/{{$rol->id}}">
                        Permisos del Rol
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
</div>

{{-- Modal crear rol --}}
<div class="modal fade" id="mCrearRol" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content modal-dark">
      <div class="modal-header border-0">
        <h2 class="modal-title">Crear Rol</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="/tecnico/crear/rol" method="POST" id="formCrear">
        @csrf
        <div class="modal-body">
          <div class="form-floating mb-3">
            <input type="text" name="rolC" class="form-control input-dark" id="rolC" required
                pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s.,]+$" maxlength="255" autocomplete="off">
            <label for="rolC" class="label-light">Rol</label>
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
    grid-template-columns: 1fr 3fr 1fr;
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
.btn-permisos {
    display: inline-block;
    background-color: #1e90ff;
    color: white;
    border-radius: 5px;
    padding: 8px 16px;
    text-align: center;
    font-weight: bold;  
    text-decoration: none;
    transition: background-color 0.3s ease;
}
.btn-permisos:hover {
    background-color: #1565c0;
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
/* Nuevo estilo para el botón rojo de cancelar */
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
    const filas = Array.from(document.querySelectorAll('#tabla-roles .fila:not(.encabezado)'));
    const filasPorPagina = 10;
    let paginaActual = 1;

    function filtrarFilas() {
        const filtro = buscador.value.toLowerCase();
        filas.forEach(fila => {
            const nombre = fila.querySelector('.rol-nombre').textContent.toLowerCase();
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
            btn.addEventListener('click', () => mostrarPagina(i));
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