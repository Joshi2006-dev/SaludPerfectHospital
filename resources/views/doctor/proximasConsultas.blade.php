@extends('layoutsH.home')

@section('title', 'Agendar Cita')

@section('content')
<div class="container my-4">

    {{-- Título principal --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0"><strong>Agenda de citas</strong></h2>
        <div class="btn-group" role="group">
            <button type="button" class="btn-filtro active" onclick="mostrarVista('hoy')">
                <i class="bi bi-calendar-day"></i> Hoy
            </button>
            <button type="button" class="btn-filtro" onclick="mostrarVista('proximas')">
                <i class="bi bi-calendar-week"></i> Próximas
            </button>
        </div>
    </div>

   {{-- Contenedor citas para hoy --}}
<div id="vista-hoy" class="citas-container">
    @if(!empty($listac) && count($listac) > 0)
        @foreach($listac as $index => $citas)
            <div class="card cita-card">
                <p><strong>Paciente:</strong> {{ ucwords(strtolower($citas->Paciente->nombrePaciente)) }} {{ ucwords(strtolower($citas->Paciente->apellidoPaciente)) }}</p>
                <p><strong>Edad:</strong> {{ $citas->edad }}</p>
                <p><strong>Motivo:</strong> {{ $citas->motivo }}</p>
                <div class="fecha-hora">
                    <p><strong>Fecha:</strong> {{ $citas->fechaCita }}</p>
                    <p><strong>Hora:</strong> {{ $citas->horaInicio }} - {{ $citas->horaFin }}</p>
                </div>
                @if($horaServidor < $citas->horaFin)
                    <button class="btnC" id="btnCita{{ $index }}" onclick="window.location.href='/doctor/consulta/{{ $citas->id }}'" disabled>
                        <i class="bi bi-person-check"></i> Atender
                    </button>
                    <form action="/citas/cancelar" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="idCitaC" value="{{$citas->id}}">
                            <button id="btnCancelar{{ $index }}" type="submit" class="btnR" onclick="return confirm('¿Seguro que deseas cancelar esta cita?')">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                    </form>
                    <input type="hidden" id="inicio{{ $index }}" value="{{ $citas->horaInicio }}">
                    <input type="hidden" id="fin{{ $index }}" value="{{ $citas->horaFin }}">
                    <input type="hidden" id="fecha{{ $index }}" value="{{ $citas->fechaCita }}">
                @else
                    <button class="btnC" disabled><i class="bi bi-slash-circle"></i> Perdida</button>
                @endif
            </div>
        @endforeach
    @else
        <div class="no-citas">
            <img src="/img/sinCita.png" alt="Sin citas">
        </div>
    @endif
</div>

{{-- Contenedor próximas citas --}}
<div id="vista-proximas" class="citas-container d-none">
    @if(!empty($proximasCitas) && count($proximasCitas) > 0)
        @foreach($proximasCitas as $cita)
            <div class="card cita-card">
                <p><strong>Paciente:</strong> {{ ucwords(strtolower($cita->Paciente->nombrePaciente)) }} {{ ucwords(strtolower($cita->Paciente->apellidoPaciente)) }}</p>
                <p><strong>Edad:</strong> {{ $cita->edad }}</p>
                <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
                <div class="fecha-hora">
                    <p><strong>Fecha:</strong> {{ $cita->fechaCita }}</p>
                    <p><strong>Hora:</strong> {{ $cita->horaInicio }} - {{ $cita->horaFin }}</p>
                </div>
                <form action="/citas/cancelar" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="idCitaC" value="{{$cita->id}}">
                    <button id="btnCancelar" type="submit" class="btnR" onclick="return confirm('¿Seguro que deseas cancelar esta cita?')">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                </form>
            </div>
        @endforeach
    @else
        <div class="no-citas">
            <img src="/img/sinCita.png" alt="Sin citas">
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .no-citas {
    text-align: center;
    width: 100%;
    margin-top: 40px;
    opacity: 0.7; /* un poquito de opacidad */
}
.no-citas img {
    max-width: 500px;
    width: 100%;
    margin-bottom: 15px;
}
.no-citas p {
    font-family: 'Merriweather', serif;
    font-size: 1.2rem;
    font-style: italic;
    color: white;
}

    .citas-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .cita-card {
        background-color: #2b2f42;
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 300px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .cita-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.4);
    }
    /* Para que el texto se vea bien y claro */
    .cita-card p, .cita-card strong {
        color: white;
        margin: 0 0 8px 0;
    }
    .fecha-hora {
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 0.9rem;
    }

    .btn-filtro {
        background-color: #44485a;
        color: white;
        padding: 6px 14px;
        margin-left:5px;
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

    .btnC, .btnR {
        margin-top: 12px;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: bold;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: transform 0.2s ease, background-color 0.3s;
    }
    .btnC { background-color: #00c77b; }
    .btnC:hover { background-color: #009f57; transform: scale(1.03); }
    .btnR { background-color: #ff2c2c; }
    .btnR:hover { background-color: #cc0000; transform: scale(1.03); }
    .btnC:disabled {
        background-color: #bdbdbd !important;
        cursor: not-allowed;
    }
</style>
@endpush


@push('scripts')
<script>
    function mostrarVista(vista) {
        document.querySelectorAll('.btn-filtro').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.citas-container').forEach(c => c.classList.add('d-none'));

        if (vista === 'hoy') {
            document.getElementById('vista-hoy').classList.remove('d-none');
            document.querySelector('.btn-filtro:nth-child(1)').classList.add('active');
        } else if (vista === 'proximas') {
            document.getElementById('vista-proximas').classList.remove('d-none');
            document.querySelector('.btn-filtro:nth-child(2)').classList.add('active');
        } else {
            document.getElementById('vista-hoy').classList.remove('d-none');
            document.getElementById('vista-proximas').classList.remove('d-none');
            document.querySelector('.btn-filtro:nth-child(3)').classList.add('active');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const cantidad = {{ count($listac) }};
        const fechaHoy = '{{ $fechaServidor }}';
        const horaActual = '{{ $horaServidor }}';

        for (let i = 0; i < cantidad; i++) {
            const inicio = document.getElementById('inicio' + i)?.value;
            const fin = document.getElementById('fin' + i)?.value;
            const fecha = document.getElementById('fecha' + i)?.value;
            const btn = document.getElementById('btnCita' + i);

            if (fecha === fechaHoy && horaEnRango(horaActual, inicio, fin)) {
                btn.disabled = false;
            }
        }

        function horaEnRango(actual, inicio, fin) {
            const parse = h => h.split(':').map(n => parseInt(n));
            const [ah, am] = parse(actual);
            const [ih, im] = parse(inicio);
            const [fh, fm] = parse(fin);
            const minutosActual = ah * 60 + am;
            const minutosInicio = ih * 60 + im;
            const minutosFin = fh * 60 + fm;
            return minutosActual >= minutosInicio && minutosActual <= minutosFin;
        }
    });
</script>
@endpush
