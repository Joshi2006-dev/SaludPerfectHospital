@extends('layoutsH.home')

@section('title', 'Consultas atentidas')

@section('meta-refresh')
    {{-- Refresca automáticamente la página cada 60 segundos para mostrar datos actualizados --}}
<meta http-equiv="refresh" content="60"> 
@endsection

@section('content')
    {{-- Contenedor principal con padding y ancho máximo centrado --}}
<div class="roles-permisos-container">
            {{-- Título de la sección --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0"><strong>Consultas atendidas</strong></h2>
                {{-- Campo de búsqueda para filtrar consultas por paciente --}}
        
        <input type="text" id="buscador" class="form-control buscador-input" placeholder="Buscar paciente...">
    </div>

    <div class="flex">
        <div class="card">
                        {{-- Verifica si hay consultas en la lista --}}
            @if(!empty($listac))
                <div class="tabla-div">
                                        {{-- Fila de encabezados con nombres de columnas --}}
                    <div class="fila encabezado">
                        <div class="col">Paciente</div>
                        <div class="col">Edad</div>
                        <div class="col">Motivo</div>
                        <div class="col">Fecha</div>
                        <div class="col">Hora</div>
                        <div class="col">Acciones</div>
                    </div>

                    {{-- Itera cada consulta y muestra su información en una fila --}}                    @foreach($listac as $citas)
                    <div class="fila">
                        <div class="col">{{ ucwords(strtolower($citas->Paciente->nombrePaciente)) }} {{ ucwords(strtolower($citas->Paciente->apellidoPaciente)) }}</div>
                        <div class="col">{{ $citas->edad }}</div>
                        <div class="col">{{ $citas->motivo }}</div>
                        <div class="col">{{ $citas->fechaCita }}</div>
                        <div class="col">{{ $citas->horaInicio }} - {{ $citas->horaFin }}</div>
                        <div class="col">
                            <button class="btn-azul" onclick="window.open('{{ route('reporte.boleta', $citas->id) }}', '_blank')">
                                Descargar ficha
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                            {{-- Mensaje si no hay consultas registradas --}}
                <p>No hay citas anteriores.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>

    .roles-permisos-container {
        padding: 20px;
        max-width: 1100px;
        margin: auto;
    }

    .buscador-input {
        width: 220px;
        font-size: 14px;
    }

    .flex {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
    }

    .card {
        background-color: #2b2f42;
        padding: 15px;
        border-radius: 10px;
        flex: 1;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    }


        .tabla-div {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .fila {
        display: grid;
        grid-template-columns: 2fr 0.5fr 2fr 1fr 1fr 1fr;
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
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        word-break: break-word;
    }

    .btn-azul {
        background-color: #1e90ff;
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-azul:hover {
        background-color: #1565c0;
        transform: scale(1.05);
    }

    
</style>
@endpush

@push('scripts')
<script>

       
    document.getElementById('buscador').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
               
        let filas = document.querySelectorAll('.tabla-div .fila:not(.encabezado)');

        filas.forEach(function(fila) {
                       
            let textoFila = fila.textContent.toLowerCase();
                       
            if (textoFila.includes(filtro)) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    });
</script>
@endpush
