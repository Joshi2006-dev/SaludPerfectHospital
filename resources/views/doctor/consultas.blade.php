@extends('layoutsH.home')

@section('title', 'Consulta Médica')

@section('content')
<div class="container my-4">
    <div class="consulta-container">
        <div class="paciente-info">
            <h2 class="titulo-consulta">
                <i class="bi bi-clipboard2-pulse icono-consulta"></i>
                <strong>Consulta</strong>
            </h2>
            <p><strong>Paciente:</strong> {{ $paciente->nombrePaciente }} {{ $paciente->apellidoPaciente }}</p>
            <p><strong>Edad:</strong> {{ $paciente->edad }}</p>
            <p><strong>Sexo:</strong> {{ $paciente->sexo->sexo }}</p>
            <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
            <p><strong>Fecha de última cita:</strong> (No hay citas previas)</p>

            @if(!$historial)
                <p><em>El paciente no ha registrado su historial médico.</em></p>
            @else
                <p><strong>Alergias:</strong> {{ $historial->alergias ?? 'Ninguna.' }}</p>
                <p><strong>Enfermedades Base:</strong> {{ $historial->enfermedadesBase ?? 'Ninguna.' }}</p>
            @endif
        </div>

        <form action="/doctor/guardar-consulta" method="POST" id="formConsulta" class="form-section">
            @csrf
            <input type="hidden" value="{{ $cita->id }}" name="idCita">

            {{-- Enfermedades --}}
            <div class="section-group">
                <label for="selectEnfermedad" class="form-label-section">
                    <i class="bi bi-virus2 icono-label"></i>
                    Enfermedades</label>
                <div class="form-row">
                    <select id="selectEnfermedad" class="form-control select2">
                        <option value="">Seleccione una enfermedad</option>
                        @foreach($enfermedades as $enfermedad)
                            <option value="{{ $enfermedad->id }}">{{ ucwords(strtolower($enfermedad->enfermad)) }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="btnC btnAdd" onclick="agregarEnfermedad()">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                <div id="listaEnfermedades" class="listado"></div>
            </div>

            {{-- Medicamentos --}}
            <div class="section-group">
                <label for="selectMedicamento" class="form-label-section">
                    <i class="bi bi-capsule icono-label"></i>
                    Medicamentos</label>
                <div class="medicamento-row">
                    <select id="selectMedicamento" class="form-control select2">
                        <option value="">Seleccione un medicamento</option>
                        @foreach($medicamentos as $medicamento)
                            <option value="{{ $medicamento->id }}" data-stock="{{ $medicamento->stock }}">
                                {{ ucwords(strtolower($medicamento->nombreMedicamento)) }} 
                                {{ ucwords(strtolower($medicamento->talla)) }} 
                                {{ ucwords(strtolower($medicamento->unidad)) }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" id="dosisMedicamento" placeholder="Dosis">
                    <input type="number" id="cantidadMedicamento" placeholder="Cantidad" min="1">
                    <button type="button" class="btnC btnAdd" onclick="agregarMedicamento()">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                <div id="listaMedicamentos" class="listado"></div>
            </div>

            <textarea class="diagnostico-box" name="diagnostico" required placeholder="Escriba el diagnóstico aquí..."></textarea>
            <button class="btnC btnFinalizar mt-2" form="formConsulta">Finalizar Consulta</button>

            <input type="hidden" name="enfermedades_seleccionadas" id="enfermedadesInput">
            <input type="hidden" name="medicamentos_seleccionados" id="medicamentosInput">
        </form>
    </div> 
</div>
@endsection

@push('styles')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">
<style>
    .consulta-container {
        display: flex;
        gap: 20px;
        justify-content: center;
        align-items: stretch;
        width: 95%;
        margin: auto;
        animation: viewFadeIn 0.5s ease-out;
    }

    .form-label-section {
    display: block;
    font-weight: bold;
    color: var(--primary);
    margin-bottom: 8px;
    font-size: 15px;
    }


    @keyframes viewFadeIn {
        from { opacity: 0; transform: translateY(10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .titulo-consulta { margin-bottom: 20px; }
    .paciente-info {
        flex: 0 0 35%;
        background-color: #2a2a3b;
        padding: 20px;
        border-radius: 15px;
        color: white;
    }
    .paciente-info strong { color: var(--primary); }

    .form-section {
        flex: 0 0 65%;
        display: flex;
        flex-direction: column;
        gap: 16px;
        background-color: #2a2a3b;
        padding: 20px;
        border-radius: 15px;
        color: white;
    }

    input, select, textarea {
        padding: 10px;
        border: 1px solid #444;
        border-radius: 10px;
        font-size: 14px;
        width: 100%;
        background-color: #1e1e2f;
        color: white;
    }

    .form-row { display: grid; grid-template-columns: 1fr auto; gap: 10px; }
    .medicamento-row { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 10px; }
    .section-group { background-color: #252538; padding: 12px; border-radius: 15px; }

    .btnC {
        font-weight: bold;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .btnC:hover { transform: scale(1.1); filter: brightness(1.15); }
    .btnAdd { background-color: var(--primary); color: white; font-size: 18px; width: 40px; height: 40px; }

    .btnFinalizar { background: var(--gradient); color: white; padding: 12px; font-size: 16px; }

    .listado { margin-top: 10px; display: flex; flex-direction: column; gap: 10px; }


    .item-enfermedad {
        background-color: #1e1e2f;
        padding: 12px 40px 12px 12px;
        border-radius: 10px;
        position: relative;
        display: flex;
        align-items: center;
        min-height: 45px;
    }
    .btnRemove-enfermedad {
        background-color: #ff2c00;
        border: none;
        color: white;
        font-size: 16px;
        width: 32px;
        height: 32px;
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        transition: transform 0.25s ease-in-out, filter 0.25s ease-in-out;
    }

    /* Ítems de medicamentos */
    .item-medicamento {
        background-color: #1e1e2f;
        padding: 12px 40px 12px 12px;
        border-radius: 10px;
        position: relative;
    }
    .item-medicamento strong { display: block; margin-bottom: 2px; }
    .btnRemove-medicamento {
        background-color: #ff2c00;
        border: none;
        color: white;
        font-size: 16px;
        width: 35px;
        height: 35px;
        position: absolute;
        top: 8px;
        right: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
        transition: transform 0.25s ease-in-out, filter 0.25s ease-in-out;
    }

    .btnAdd:hover, .btnRemove-enfermedad:hover, .btnRemove-medicamento:hover {
        transform: scale(1.15);
        filter: brightness(1.15);
    }

    /* Select2 intactos */
    .select2-container .select2-selection--single {
        background-color: #1e1e2f;
        border: 1px solid #444;
        border-radius: 10px;
        height: 42px;
        color: white;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection__rendered {
        color: white !important;
        font-size: 14px;
    }
    .select2-dropdown {
        background-color: #2a2a3b;
        border: 1px solid #444;
        color: white;
    }
    .select2-search--dropdown .select2-search__field {
        background-color: #1e1e2f;
        border: 1px solid #444;
        color: white;
        padding: 6px;
        border-radius: 6px;
    }
    .select2-results__option { background-color: transparent; color: white; }
    .select2-results__option--highlighted {
        background-color: var(--primary) !important;
        color: white !important;
    }

    .icono-consulta {
        color: var(--primary);
        margin-right: 8px;
        display: inline-block;
        animation: giroElegante 3s ease-in-out infinite;
    }

    .icon-label {
        font-size: 16px;
        color: var(--primary);
        vertical-align: middle;
        margin-right: 6px;
        display: inline-block;
    }
    @keyframes giroElegante {
        0% { transform: rotate(0deg) scale(1); }
        25% { transform: rotate(5deg) scale(1.05); }
        50% { transform: rotate(0deg) scale(1.1); }
        75% { transform: rotate(-5deg) scale(1.05); }
        100% { transform: rotate(0deg) scale(1); }
    }
</style>
@endpush
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let enfermedades = [];
    let medicamentos = [];

    document.addEventListener('DOMContentLoaded', function () {
        $('.select2').select2({ width: '100%', placeholder: 'Seleccione una opción' });
    });

    function actualizarInputsOcultos() {
        document.getElementById('enfermedadesInput').value = JSON.stringify(enfermedades);
        document.getElementById('medicamentosInput').value = JSON.stringify(medicamentos);
    }

   function agregarEnfermedad() {
    const select = document.getElementById('selectEnfermedad');
    const value = select.value;
    const text = select.options[select.selectedIndex].text;
    if (!value) return;

    // Aquí la magia para que no agregue repetidos
    if (enfermedades.some(e => e.id === parseInt(value))) {
        alert('Ya agregaste esta enfermedad.');
        return;
    }

    enfermedades.push({ id: parseInt(value), nombre: text });

    const div = document.createElement('div');
    div.classList.add('item-enfermedad');
    div.innerHTML = `<strong>Enfermedad: </strong> ${text}`;

    const btn = document.createElement('button');
    btn.type = "button";
    btn.classList.add('btnRemove-enfermedad');
    btn.innerHTML = `<i class="bi bi-trash3-fill"></i>`;
    btn.onclick = () => {
        div.remove();
        enfermedades = enfermedades.filter(e => e.id !== parseInt(value));
        actualizarInputsOcultos();
    };

    div.appendChild(btn);
    document.getElementById('listaEnfermedades').appendChild(div);
    $(select).val('').trigger('change');
    actualizarInputsOcultos();
}

function agregarMedicamento() {
    const select = document.getElementById('selectMedicamento');
    const value = select.value;
    const text = select.options[select.selectedIndex].text;
    const stock = parseInt(select.options[select.selectedIndex].getAttribute('data-stock'));
    const dosis = document.getElementById('dosisMedicamento').value.trim();
    const cantidad = parseInt(document.getElementById('cantidadMedicamento').value.trim());

    if (!value || !dosis || !cantidad) return;
    if (cantidad <= 0 || cantidad > stock) {
        alert('Cantidad inválida o mayor al stock.');
        return;
    }

    // Evita duplicados en medicamentos
    if (medicamentos.some(m => m.id === parseInt(value))) {
        alert('Este medicamento ya fue agregado.');
        return;
    }

    medicamentos.push({ id: parseInt(value), nombre: text, dosis, cantidad });

    const div = document.createElement('div');
    div.classList.add('item-medicamento');
    div.innerHTML = `<strong>Medicamento:</strong> ${text}<strong>Dosis:</strong> ${dosis}<strong>Cantidad:</strong> ${cantidad}`;

    const btn = document.createElement('button');
    btn.type = "button";
    btn.classList.add('btnRemove-medicamento');
    btn.innerHTML = `<i class="bi bi-trash3-fill"></i>`;
    btn.onclick = () => {
        div.remove();
        medicamentos = medicamentos.filter(m => m.id !== parseInt(value));
        actualizarInputsOcultos();
    };

    div.appendChild(btn);
    document.getElementById('listaMedicamentos').appendChild(div);

    $(select).val('').trigger('change');
    document.getElementById('dosisMedicamento').value = '';
    document.getElementById('cantidadMedicamento').value = '';
    actualizarInputsOcultos();
}

    document.getElementById('formConsulta').addEventListener('submit', function () {
        actualizarInputsOcultos();
    });

    @if(session('finalizado'))
        Swal.fire({
            title: '¿Desea imprimir la ficha médica?',
            text: "La consulta fue finalizada correctamente.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, imprimir',
            cancelButtonText: 'No',
            confirmButtonColor: '#00C853',
            cancelButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('/reporteP/{{ session("idConsulta") }}', '_blank');
                window.location.href = '/doctor/proximas-citas';
            } else {
                window.location.href = '/doctor/proximas-citas';
            }
        });
    @endif
</script>
@endpush
