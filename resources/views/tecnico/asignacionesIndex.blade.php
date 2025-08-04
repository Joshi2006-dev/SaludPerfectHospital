@extends('layoutsH.home')
@section('title', 'Asignaciones')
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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"><strong>Usuarios registrados</strong></h1>
        <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar usuario..." style="max-width: 250px;">
    </div>
    
    <div class="card">
        @if($usuarios->count())
            <div class="tabla-div" id="tabla-usuarios">
                <div class="fila encabezado">
                    <div class="col">Id</div>
                    <div class="col">Nombre</div>
                    <div class="col">Email</div>
                    <div class="col">Rol/es</div>
                    <div class="col"></div>
                </div>
                @foreach($usuarios as $usuario)
                <div class="fila">
                    <div class="col">{{ $usuario->id }}</div>
                    <div class="col usuario-nombre">{{ ucwords(strtolower($usuario->name)) }}</div>
                    <div class="col">{{ $usuario->email }}</div>
                    <div class="col">{{ $usuario->roles->pluck('name')->join(', ') }}</div>
                    <div class="col">
                        <a href="/tecnico/panel/userAsignacion/{{$usuario->id}}" class="btn-azul">Asignar</a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p>No hay usuarios registrados.</p>
        @endif
    </div>

    <div id="pagination-controls" class="d-flex justify-content-center mt-3"></div>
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
    grid-template-columns: 0.6fr 1.5fr 2fr 2fr 1fr;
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
    text-decoration: none;
    display: inline-block;
}
.btn-azul:hover {
    background-color: #1565c0;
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
    const filas = Array.from(document.querySelectorAll('#tabla-usuarios .fila:not(.encabezado)'));
    const filasPorPagina = 10;
    let paginaActual = 1;

    function filtrarFilas() {
        const filtro = buscador.value.toLowerCase();
        filas.forEach(fila => {
            const nombre = fila.querySelector('.usuario-nombre').textContent.toLowerCase();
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
