@extends('layoutsH.home')

@section('title', 'Historial de enfermedades')

@push('styles')
<style>
    .diagnosticos-container {
        padding: 20px;
        max-width: 1100px;
        margin: auto;
    }
    
    .header-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .disease-card {
        background-color: #2b2f42;
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        padding: 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 250px; /* tamaño mínimo uniforme */
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .disease-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.4);
    }

    .disease-card .card-title {
        font-weight: bold;
        margin-bottom: 10px;
        font-size: 1.25rem;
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

    .btn-descargar {
        background-color: #1e90ff;
        color: white;
        padding: 6px 14px;
        border-radius: 5px;
        font-size: 0.9rem;
        font-weight: bold;
        text-decoration: none;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-descargar:hover {
        background-color: #1565c0;
        color: white;
        transform: translat
        eY(-2px);
    }
    .btn-descargar:active {
        transform: translateY(0);
    }

</style>
@endpush

@section('content')
<div class="diagnosticos-container">

    <div class="header-controls">
        <h2 class="mb-0">
            <i class="bi bi-journal-medical"></i> Historial de Enfermedades
        </h2>

        <div class="d-flex gap-2">
            <input type="text" id="buscador" class="form-control form-control-sm" placeholder="Buscar enfermedad...">
            <a href="/historial-enfermedades-paciente" class="btn-descargar" target="_blank">
                <i class="bi bi-download"></i> Descargar historial
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="cards-enfermedades">
        @foreach($historial as $enfermedad)
        <div class="col enfermedad-card-item" data-nombre="{{ strtolower($enfermedad->enfermad) }}">
            <div class="disease-card">
                <h5 class="card-title">{{ ucwords(strtolower($enfermedad->enfermad)) }}</h5>
                <p><strong>Síntomas:</strong> {{ ucfirst(strtolower($enfermedad->sintomas)) }}</p>
                <p><strong>Diagnosticado por:</strong> {{ ucwords(strtolower($enfermedad->nombreDoctor)) }} {{ ucwords(strtolower($enfermedad->apellidoDoctor)) }}</p>
                <p><strong>Última vez diagnosticado:</strong> {{ \Carbon\Carbon::parse($enfermedad->fechaUltima)->format('d/m/Y') }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div id="pagination-controls" class="d-flex justify-content-center mt-4"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const buscador = document.getElementById('buscador');
    const cards = Array.from(document.querySelectorAll('#cards-enfermedades .enfermedad-card-item'));
    const cardsPorPagina = 9;
    let paginaActual = 1;

    function filtrarYMostrar(pagina) {
        const filtro = buscador.value.toLowerCase();
        const visibles = cards.filter(card => card.dataset.nombre.includes(filtro));
        paginaActual = pagina;
        cards.forEach(card => card.style.display = 'none'); // Ocultar todas
        visibles.forEach((card, i) => {
            if (i >= (pagina-1)*cardsPorPagina && i < pagina*cardsPorPagina) {
                card.style.display = 'block';
            }
        });
        renderPaginacion(visibles.length);
    }

    function renderPaginacion(total) {
        const totalPaginas = Math.ceil(total / cardsPorPagina);
        const contenedor = document.getElementById('pagination-controls');
        contenedor.innerHTML = '';
        if (totalPaginas <= 1) return;
        for (let i = 1; i <= totalPaginas; i++) {
            const btn = document.createElement('button');
            btn.textContent = i;
            btn.classList.add('btn-paginacion');
            if (i === paginaActual) btn.classList.add('active');
            btn.onclick = () => filtrarYMostrar(i);
            contenedor.appendChild(btn);
        }
    }

    buscador.addEventListener('input', () => filtrarYMostrar(1));
    filtrarYMostrar(1);
});
</script>
@endpush
