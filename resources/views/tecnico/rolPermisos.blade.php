@extends('layoutsH.home')
@section('title', 'Permisos del rol')
@section('content')
<div class="roles-permisos-container">
    {{-- Mensajes de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"><strong>Permisos asignados a {{ $roles->name }}</strong></h1>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar permiso..." style="max-width: 250px;">
            <button class="btn-azul" data-bs-toggle="modal" data-bs-target="#mAsignarPermiso">Asignar</button>
        </div>
    </div>
    
    {{-- Lista de permisos --}}
    <div class="card">
        @if($permisos->count())
            <div class="tabla-div" id="tabla-permisos">
                <div class="fila encabezado">
                    <div class="col">ID</div>
                    <div class="col">Permiso</div>
                    <div class="col">Acción</div>
                </div>
                @foreach($permisos as $permiso)
                <div class="fila">
                    <div class="col">{{ $permiso->id }}</div>
                    <div class="col permiso-nombre">{{ ucwords(strtolower($permiso->name)) }}</div>
                    <div class="col">
                        <form action="/tecnico/quitar-permiso-rol" method="POST">
                            @csrf
                            <input type="hidden" name="idrolQ" value="{{ $roles->id }}">
                            <input type="hidden" name="idPermisoQ" value="{{ $permiso->id }}">
                            <button type="submit" class="btn-rojo btn-sm eliminar">
                                Quitar permiso
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p>No hay permisos registrados.</p>
        @endif
    </div>

    {{-- Controles de paginación --}}
    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
</div>

{{-- Modal Asignar Permiso --}}
<div class="modal fade" id="mAsignarPermiso" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content modal-dark">
      <div class="modal-header border-0">
        <h2 class="modal-title">Asignar permiso</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="{{ url('/tecnico/asignar-permiso-rol') }}" method="POST" id="formAsignar">
        @csrf
        <div class="modal-body">
          <input type="hidden" name="idrolC" value="{{ $roles->id }}">
          <div class="form-floating mb-3">
            <select id="idPermisoC" name="idPermisoC" class="form-control input-dark" required>
              <option value="">Seleccione un permiso</option>
              @foreach($otrosPermisos as $permiso)
                <option value="{{ $permiso->id }}">{{ ucwords(strtolower($permiso->name)) }}</option>
              @endforeach
            </select>
            <label for="idPermisoC" class="label-light">Permiso</label>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button class="btn-azul" type="submit">Asignar</button>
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
    const filas = Array.from(document.querySelectorAll('#tabla-permisos .fila:not(.encabezado)'));
    const filasPorPagina = 10;
    let paginaActual = 1;

    function filtrarFilas() {
        const filtro = buscador.value.toLowerCase();
        filas.forEach(fila => {
            const nombre = fila.querySelector('.permiso-nombre').textContent.toLowerCase();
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

    filas.forEach(fila => fila.classList.add('visible'));
    mostrarPagina(1);
});
</script>
@endpush
@endsection
