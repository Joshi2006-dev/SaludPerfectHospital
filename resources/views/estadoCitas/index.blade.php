@extends('layoutsH.home')
@section('title', 'Estados de Cita')
@section('content')
<div class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
          {{-- Encabezado y botón para abrir modal de creación --}}
        <h1 class="mb-3 mb-md-0"><strong>Estados de Cita</strong></h1>
        <button class="create-button crear" data-bs-toggle="modal" data-bs-target="#mCrearEstado">Crear nuevo</button>
    </div>
    {{-- Listado de estados existentes --}}
    <div class="row g-4">
        @foreach($estados as $item)
        <div class="col-lg-6 col-md-12">
            <div class="card-custom">
                <div class="content-card">
                    <div class="card-text">
                                          {{-- Datos del estado --}}
                        <p><strong>ID:</strong> {{ $item->idEstado }}</p>
                        <p><strong>Estado:</strong> {{ ucfirst(strtolower($item->estado)) }}</p>
                    </div>
                </div>
                <div class="footer-card">
                                  {{-- Botón para editar, abre modal con datos --}}
                    <a class="editar" href="#" data-bs-toggle="modal" data-bs-target="#mEditarEstado"
                        data-id="{{ $item->idEstado }}"
                        data-estado="{{ $item->estado }}">
                        Editar
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Modal para crear nuevo estado --}}
<div class="modal fade" id="mCrearEstado" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title">Crear Estado</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="/estadoCitas/crear" method="POST" id="formCrear">
          @csrf
          <div class="form-floating mb-3">
            <input type="text" name="estado" class="form-control" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras">
            <label>Nombre del Estado</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit" form="formCrear">Guardar</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>

{{-- Modal para editar un estado existente --}}
<div class="modal fade" id="mEditarEstado" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title">Editar Estado</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="#" method="POST" id="formEditar">
          @csrf
          @method('PUT')
          <div class="form-floating mb-3">
            <input type="text" name="estado" id="estadoE" class="form-control" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo se permiten letras">
            <label for="estadoE">Nombre del Estado</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit" form="formEditar">Guardar cambios</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function(){
      $('.editar').on('click', function(){
          let Estado = capitalizar($(this).data('estado'));

          $('#estadoE').val($(this).data('estado'));
          document.getElementById('formEditar').action = '/estadoCitas/editar/' + $(this).data('id');
      });
          function capitalizar(texto) {
          return texto.charAt(0).toUpperCase() + texto.slice(1).toLowerCase();
      }
  });
</script>


@endsection

@push('styles')
<style>
    body {
        background-color: #f5f5f5;
    }
    .card-custom {
        background-color: #e6e6e6;
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    .content-card {
        padding: 15px;
        flex-grow: 1;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    .footer-card {
        display: flex;
        height: 40px;
    }
    .footer-card a {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: bold;
        color: black;
        text-decoration: none;
        background-color: #00ab56;
        transition: background-color 0.3s;
    }
    .footer-card a:hover {
        background-color: #008945;
    }
    .footer-card a:first-child {
        border-bottom-left-radius: 20px;
    }
    .footer-card a:last-child {
        border-bottom-right-radius: 20px;
    }
    .create-button {
        background-color: #00c77b;
        border: none;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: bold;
        color: black;
        text-decoration: none;
    }
    .create-button:hover {
        background-color: #00b06b;
    }
    .card-text p {
        margin-bottom: 8px;
    }
</style>
@endpush
