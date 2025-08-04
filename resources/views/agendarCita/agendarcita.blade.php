@extends('layoutsH.home')

@section('title', 'Agendar Cita')

@section('content')
<div class="roles-permisos-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><strong>Agendar Cita</strong></h2>
    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex">
        <div class="card">
            <form action="{{ route('citas.guardar') }}" method="POST" id="formCita">
                @csrf

                {{-- Paso 1: Especialidad y doctor --}}
                <div id="step1">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label for="especialidad" class="form-label">Especialidad</label>
                            <select id="especialidad" class="form-control" required>
                                <option disabled selected>-- Selecciona una especialidad --</option>
                                @foreach($especialidades as $esp)
                                    <option value="{{ $esp->id }}">{{ $esp->especialidad }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="idDoctor" class="form-label">Doctor</label>
                            <select name="idDoctor" id="idDoctor" class="form-control" required>
                                <option disabled selected>-- Selecciona un doctor --</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" class="btn-azul w-100" id="confirmDoctorBtn">Confirmar doctor</button>
                </div>

                {{-- Paso 2: Información del doctor y formulario de cita --}}
                <div id="step2" style="display: none;">
                    <div class="mt-4 card p-3" style="background-color: #353a55;">
                        <h5><strong>Información del doctor</strong></h5>
                        <p><strong>Doctor:</strong> <span id="nombreDoctor"></span></p>
                        <p><strong>Edad:</strong> <span id="edadDoctor"></span></p>
                        <p><strong>Sexo:</strong> <span id="sexoDoctor"></span></p>
                        <p><strong>Especialidad:</strong> <span id="espDoctor"></span></p>
                    </div>

                    <div class="row mt-4 mb-3">
                        <div class="col-md-6">
                            <label for="motivo" class="form-label">Motivo</label>
                            <input type="text" name="motivo" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="fechaCita" class="form-label">Fecha</label>
                            <input type="date" name="fechaCita" id="fechaCita" class="form-control" required
                                min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                                max="{{ \Carbon\Carbon::now()->addDays(14)->format('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="horaInicio" class="form-label">Hora inicio</label>
                            <select name="horaInicio" id="horaInicio" class="form-control" required>
                                <option disabled selected>-- Selecciona una hora --</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="horaFin" class="form-label">Hora fin</label>
                            <input type="text" name="horaFin" id="horaFin" class="form-control" readonly required>
                        </div>
                    </div>

                    <input type="hidden" name="idEstado" value="1">

                    <button type="submit" class="btn-azul w-100">Agendar cita</button>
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
    .flex {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
    }
    .card {
        background-color: #1f2230;
        padding: 15px;
        border-radius: 10px;
        flex: 1;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.35);
        color: #fff; 
        font-weight: 500;
    }
    .form-control {
        background-color: #2c2f43; 
        color: #fff; 
        border: 1px solid rgba(255,255,255,0.25);
    }
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }
    .form-control:focus {
        background-color: #3b3f5c;
        color: #fff;
        border-color: #1e90ff;
        box-shadow: none;
    }
    .form-label {
        color: #ffffffcc;
        font-weight: 600;
    }
    .btn-azul {
        background-color: #1e90ff;
        color: white;
        padding: 10px 18px;
        border-radius: 25px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn-azul:hover {
        background-color: #1565c0;
        transform: scale(1.05);
    }


    #step2 .card {
        background-color: #23273f; 
        color: white; 
    }
</style>
@endpush



<script>
    const doctores = @json($doctores);

    function calcularEdad(fechaNac) {
        const hoy = new Date();
        const nacimiento = new Date(fechaNac);
        let edad = hoy.getFullYear() - nacimiento.getFullYear();
        const m = hoy.getMonth() - nacimiento.getMonth();
        if (m < 0 || (m === 0 && hoy.getDate() < nacimiento.getDate())) {
            edad--;
        }
        return edad;
    }

    document.getElementById('especialidad').addEventListener('change', function() {
        const idEspecialidad = this.value;
        const selectDoctor = document.getElementById('idDoctor');
        selectDoctor.innerHTML = '<option disabled selected>-- Selecciona un doctor --</option>';
        doctores.forEach(doc => {
            if (doc.idEspecialidad == idEspecialidad) {
                const option = document.createElement('option');
                option.value = doc.idDoctor;
                option.textContent = `${doc.nombreDoctor} ${doc.apellidoDoctor}`;
                option.dataset.nombre = `${doc.nombreDoctor} ${doc.apellidoDoctor}`;
                option.dataset.edad = calcularEdad(doc.fechaNacimiento);
                option.dataset.sexo = doc.sexo ? doc.sexo.sexo : 'No definido';
                option.dataset.esp = doc.especialidad.especialidad;
                selectDoctor.appendChild(option);
            }
        });
    });

    document.getElementById('confirmDoctorBtn').addEventListener('click', function () {
        const selected = document.getElementById('idDoctor').selectedOptions[0];
        if (!selected || selected.disabled) {
            alert('Por favor selecciona un doctor válido.');
            return;
        }
        document.getElementById('nombreDoctor').textContent = selected.dataset.nombre;
        document.getElementById('edadDoctor').textContent = selected.dataset.edad;
        document.getElementById('sexoDoctor').textContent = selected.dataset.sexo;
        document.getElementById('espDoctor').textContent = selected.dataset.esp;
        document.getElementById('step2').style.display = 'block';
        document.getElementById('step1').style.display = 'none';
    });

    function generarHorasDisponibles() {
        const selectHora = document.getElementById('horaInicio');
        selectHora.innerHTML = '<option disabled selected>-- Selecciona una hora --</option>';
        for (let h = 8; h <= 18; h++) {
            let hora = `${h.toString().padStart(2, '0')}:00`;
            let option = document.createElement('option');
            option.value = hora;
            option.textContent = hora;
            selectHora.appendChild(option);
        }
    }
    generarHorasDisponibles();

    document.getElementById('horaInicio').addEventListener('change', function () {
        const [hh, mm] = this.value.split(':').map(Number);
        let fecha = new Date();
        fecha.setHours(hh, mm);
        fecha.setMinutes(fecha.getMinutes() + 50);
        const hhFin = fecha.getHours().toString().padStart(2, '0');
        const mmFin = fecha.getMinutes().toString().padStart(2, '0');
        document.getElementById('horaFin').value = `${hhFin}:${mmFin}`;
    });
</script>
@endsection
