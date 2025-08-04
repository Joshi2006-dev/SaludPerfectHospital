@extends('layoutsH.home')
@section('title', 'Mis Citas')
@section('content')
<div class="roles-permisos-container">

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0"><strong>Mis Citas</strong></h2>
        <div class="btn-group" role="group">
            <button type="button" class="btn-filtro" onclick="mostrarVista('Atendida')">
                <i class="bi bi-check-circle"></i> Atendidas
            </button>
            <button type="button" class="btn-filtro active" onclick="mostrarVista('Pendiente')">
                <i class="bi bi-clock"></i> Pendientes
            </button>
            <button type="button" class="btn-filtro" onclick="mostrarVista('Cancelada')">
                <i class="bi bi-x-circle"></i> Canceladas
            </button>
            <button type="button" class="btn-filtro" onclick="mostrarVista('Perdida')">
                <i class="bi bi-slash-circle"></i> Perdidas
            </button>
        </div>
    </div>

    <div class="flex">

        {{-- PENDIENTE --}}
        <div class="card bloque-citas" data-estado="Pendiente">
            @if(!empty($citas))
                <div class="tabla-div">
                    <div class="fila encabezado">
                        <div class="col">Doctor</div>
                        <div class="col">Especialidad</div>
                        <div class="col">Motivo</div>
                        <div class="col">Fecha</div>
                        <div class="col">Hora</div>
                        <div class="col">Accion</div>
                    </div>
                    @forelse($citas as $cita)
                        <div class="fila">
                            <div class="col">{{ ucwords(strtolower($cita->doctor->nombreDoctor)) }} {{ ucwords(strtolower($cita->doctor->apellidoDoctor)) }}</div>
                            <div class="col">{{ ucwords(strtolower($cita->doctor->especialidad->especialidad)) }}</div>
                            <div class="col">{{ ucfirst(strtolower($cita->motivo)) }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->fechaCita)->format('d/m/Y') }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->horaInicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($cita->horaFin)->format('H:i') }}</div>
                            <div class="col">
                                <form action="/citas/cancelar" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="idCitaC" value="{{ $cita->id }}">
                                    <button type="submit" class="btn-rojo" onclick="return confirm('¿Seguro que deseas cancelar esta cita?')">
                                        Cancelar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p>No tienes citas registradas.</p>
                    @endforelse
                </div>
            @else
                <p>No tienes citas registradas.</p>
            @endif
        </div>

        {{-- ATENDIDA --}}
        <div class="card bloque-citas" data-estado="Atendida" style="display:none;">
            @if(!empty($citasAtendidas))
                <div class="tabla-div">
                    <div class="fila encabezado">
                        <div class="col">Doctor</div>
                        <div class="col">Especialidad</div>
                        <div class="col">Motivo</div>
                        <div class="col">Fecha</div>
                        <div class="col">Hora</div>
                        <div class="col">Accion</div>
                    </div>
                    @forelse($citasAtendidas as $cita)
                        <div class="fila">
                            <div class="col">{{ ucwords(strtolower($cita->doctor->nombreDoctor)) }} {{ ucwords(strtolower($cita->doctor->apellidoDoctor)) }}</div>
                            <div class="col">{{ ucwords(strtolower($cita->doctor->especialidad->especialidad)) }}</div>
                            <div class="col">{{ ucfirst(strtolower($cita->motivo)) }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->fechaCita)->format('d/m/Y') }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->horaInicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($cita->horaFin)->format('H:i') }}</div>
                            <div class="col">
                                <button class="btn-azul" onclick="window.open('{{ route('reporte.boleta', $cita->id) }}', '_blank')">
                                Descargar ficha
                            </button>
                            </div>
                        </div>
                    @empty
                        <p>No tienes citas registradas.</p>
                    @endforelse
                </div>
            @else
                <p>No tienes citas registradas.</p>
            @endif
        </div>

        {{-- CANCELADA --}}
        <div class="card bloque-citas" data-estado="Cancelada" style="display:none;">
            @if(!empty($citasCanceladas))
                <div class="tabla-div">
                    <div class="fila encabezado">
                        <div class="col">Doctor</div>
                        <div class="col">Especialidad</div>
                        <div class="col">Motivo</div>
                        <div class="col">Fecha</div>
                        <div class="col">Hora</div>
                    </div>
                    @forelse($citasCanceladas as $cita)
                        <div class="fila">
                            <div class="col">{{ ucwords(strtolower($cita->doctor->nombreDoctor)) }} {{ ucwords(strtolower($cita->doctor->apellidoDoctor)) }}</div>
                            <div class="col">{{ ucwords(strtolower($cita->doctor->especialidad->especialidad)) }}</div>
                            <div class="col">{{ ucfirst(strtolower($cita->motivo)) }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->fechaCita)->format('d/m/Y') }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->horaInicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($cita->horaFin)->format('H:i') }}</div>
                        </div>
                    @empty
                        <p>No tienes citas registradas.</p>
                    @endforelse
                </div>
            @else
                <p>No tienes citas registradas.</p>
            @endif
        </div>

        {{-- PERDIDA --}}
        <div class="card bloque-citas" data-estado="Perdida" style="display:none;">
            @if(!empty($citasPerdidas))
                <div class="tabla-div">
                    <div class="fila encabezado">
                        <div class="col">Doctor</div>
                        <div class="col">Especialidad</div>
                        <div class="col">Motivo</div>
                        <div class="col">Fecha</div>
                        <div class="col">Hora</div>

                    </div>
                    @forelse($citasPerdidas as $cita)
                        <div class="fila">
                            <div class="col">{{ ucwords(strtolower($cita->doctor->nombreDoctor)) }} {{ ucwords(strtolower($cita->doctor->apellidoDoctor)) }}</div>
                            <div class="col">{{ ucwords(strtolower($cita->doctor->especialidad->especialidad)) }}</div>
                            <div class="col">{{ ucfirst(strtolower($cita->motivo)) }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->fechaCita)->format('d/m/Y') }}</div>
                            <div class="col">{{ \Carbon\Carbon::parse($cita->horaInicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($cita->horaFin)->format('H:i') }}</div>
                        </div>
                    @empty
                        <p>No tienes citas registradas.</p>
                    @endforelse
                </div>
            @else
                <p>No tienes citas registradas.</p>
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
        grid-template-columns: 2fr 1.5fr 2fr 1fr 1.2fr 1.5fr;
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
    .btn-rojo {
        background-color: #ff2c2c;
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        font-size: 0.9rem;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn-rojo:hover {
        background-color: #cc0000;
        transform: scale(1.05);
    }
    .btn-filtro {
        background-color: #44485a;
        color: white;
        padding: 6px 14px;
        margin-left:10px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
        border: none;
    }
    .btn-filtro:hover {
        background-color: #3589e9ff;
        color: black;
        transform: scale(1.05);
    }
    .btn-filtro.active {
        background-color: #1565c0;
        color: black;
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
    function mostrarVista(estado) {
        document.querySelectorAll('.btn-filtro').forEach(btn => btn.classList.remove('active'));
        document.querySelector(`.btn-filtro[onclick="mostrarVista('${estado}')"]`).classList.add('active');

        document.querySelectorAll('.bloque-citas').forEach(bloque => {
            bloque.style.display = (bloque.dataset.estado === estado) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        mostrarVista('Atendida'); 
    });
</script>
@endpush
