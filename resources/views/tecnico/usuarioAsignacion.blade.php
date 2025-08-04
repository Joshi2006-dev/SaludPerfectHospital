@extends('layoutsH.home')
@section('title', 'Permisos y roles de usuario')
@section('content')
<div class="roles-permisos-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    <div class="perfil">
        <div class="avatar">{{ $user->initials() }}</div>
        <div class="info">
            <h1>{{ ucwords(strtolower($user->name)) }}</h1>
            <p>{{$user->email}}</p>
        </div>
    </div>

    <div class="flex">
        <div class="card">
            <h2>Rol/es:</h2>
            @forelse($roles as $rol)
                <div class="list-item">
                    <div class="list-left">
                        @if($rol->id == 1)
                            <div class="icono">
                                <img src="/img/icoTec.png" width="34">
                            </div>
                            <span>Tecnico</span>
                        @elseif($rol->id == 2)
                            <div class="icono">
                                <img src="/img/icoPac.png" width="34">
                            </div>
                            <span>Paciente</span>
                        @elseif($rol->id == 3)
                            <div class="icono">
                                <img src="/img/icoMed.png" width="34">
                            </div>
                            <span>Doctor</span>
                        @else
                            <div class="icono">
                                <img src="" width="34">
                            </div>
                            <span>{{ $rol->name }}</span>
                        @endif
                    </div>
                    @if($rol->id != 1)
                    <form action="/tecnico/quitar-rol-user" method="POST" class="form-quitar">
                        @csrf
                        <input type="hidden" name="idUserQ" value="{{ $user->id }}">
                        <input type="hidden" name="idRolQ" value="{{ $rol->id }}">
                        <button type="submit" class="btn-eliminar">
                            <img src="/img/icoTrash.png" width="25">
                        </button>
                    </form>
                    @endif
                </div>
    @empty
        <p>Este usuario no tiene roles asignados</p>
    @endforelse

    <div class="acciones">
        <button class="btn-azul"  data-bs-toggle="modal" data-bs-target="#mAsignaRol">Asignar rol</button>
    </div>
</div>
        <div class="card">
            <h2>Permisos de los roles:</h2>

            @foreach($pRol as $permiso)
              <div class="list-item">
                <span>{{$permiso->name}}</span>
            </div>
            @endforeach
            @if(!$pDirectos->isEmpty())
            <h2>Permisos del usuario:</h2>
                @foreach($pDirectos as $permiso)
                <div class="list-item">
                    <span>{{$permiso->name}}</span>
                    <form action="/tecnico/quitar-permiso-user" method="POST" class="form-quitar">
                        @csrf
                        <input type="hidden" name="idUserQ" value="{{ $user->id }}">
                        <input type="hidden" name="idPermisoQ" value="{{ $permiso->id }}">
                        <button type="submit" class="btn-eliminar">
                            <img src="/img/icoTrash.png" alt="eliminar" width="25">
                        </button>
                    </form>
                </div>
                @endforeach
            @endif
            <div class="acciones">
                <button class="btn-azul"  data-bs-toggle="modal" data-bs-target="#mAsignarPermiso">Asignar permiso</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mAsignarPermiso" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content modal-dark">
      <div class="modal-header border-0">
        <h2 class="modal-title">Asignar permiso</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="/tecnico/asignar-permiso-user" method="POST" id="formAsignarPermiso">
        @csrf
        <div class="modal-body">

          <input type="hidden" name="idUserC" value="{{ $user->id }}">

          {{-- Selección de permiso --}}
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

<div class="modal fade" id="mAsignaRol" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content modal-dark">
      <div class="modal-header border-0">
        <h2 class="modal-title">Asignar rol</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form action="/tecnico/asignar-rol-user" method="POST" id="formAsignarRol">
        @csrf
        <div class="modal-body">

          <input type="hidden" name="idUserR" value="{{ $user->id }}">

          {{-- Selección de rol --}}
          <div class="form-floating mb-3">
            <select id="idRolR" name="idRolR" class="form-control input-dark" required>
              <option value="">Seleccione un rol</option>
              @foreach($rolesNo as $rol)
                <option value="{{ $rol->id }}">{{ ucwords(strtolower($rol->name)) }}</option>
              @endforeach
            </select>
            <label for="idRolR" class="label-light">Rol</label>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function(){
        // Confirmación para quitar rol o permiso
        $('.form-quitar').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const texto = '¿Estás seguro que deseas quitar este elemento?';

            Swal.fire({
                title: 'Confirmación',
                text: texto,
                icon: 'warning',
                background: '#2a2a40',
                color: 'white',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#00c77b',
                cancelButtonColor: '#d33',
                customClass: {
                    container: 'modal-swal',
                    popup: 'rounded-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush

@push('styles')
<style>
/* Estilos para SweetAlert2 personalizados */
.modal-swal .swal2-title {
    color: white;
}
.modal-swal .swal2-html-container {
    color: #ccc;
}
.modal-swal .swal2-confirm {
    background-color: #1e90ff !important;
    border: none !important;
}
.modal-swal .swal2-cancel {
    background-color: #ff2c2c !important;
    border: none !important;
}

/* Estilos de modales mejorados */
.modal-dark {
    background-color: #2b2f42;
    color: white;
    border-radius: 10px;
}
.modal-title {
    font-weight: bold;
    color: white;
}
.input-dark {
    background-color: #1e1e2f !important;
    color: white !important;
    border: 1px solid #555;
}
.input-dark:focus {
    border-color: #1e90ff;
    box-shadow: 0 0 5px #1e90ff;
}
.label-light {
    color: #ffffff !important;
    font-weight: 500;
}
.form-floating > .form-control:focus ~ .label-light,
.form-floating > .form-control:not(:placeholder-shown) ~ .label-light,
.form-floating > .form-select ~ .label-light {
    background-color: transparent !important;
    color: #1e90ff !important;
}
.form-floating > .form-control:not(:placeholder-shown) ~ label::after,
.form-floating > .form-control:focus ~ label::after {
    background-color: #1e1e2f !important;
}
.btn-azul {
    background-color: #1e90ff;
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}
.btn-azul:hover {
    background-color: #1565c0;
}
.btn-rojo {
    background-color: #ff2c2c;
    color: white;
    padding: 10px 18px;
    border-radius: 25px;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s ease;
}
.btn-rojo:hover {
    background-color: #cc0000;
}
.roles-permisos-container {
    padding: 20px;
    max-width: 1100px;
    margin: auto;
}
.perfil {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}
.avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background-color: var(--highlight);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: white;
}
.info h1 {
    margin: 0;
    font-size: 2rem;
    font-family: 'Poppins', sans-serif;
}
.info p {
    margin: 0;
    font-style: italic;
    color: #bbb;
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
.card h2 {
    color: var(--highlight);
    font-weight: bold;
    font-family: 'Poppins', sans-serif;
}
.list-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: #353a55;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 10px;
    transition: background 0.3s ease;
}
.list-item:hover {
    background-color: rgba(30,144,255,0.2);
}
.list-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.list-item span {
    color: white;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
}
.icono {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: var(--highlight);
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-eliminar {
    background-color: red;
    border: none;
    padding: 8px 10px;
    border-radius: 6px;
    cursor: pointer;
    color: white;
    transition: background 0.3s ease, transform 0.2s ease;
}
.btn-eliminar:hover {
    background-color: #cc0000;
    transform: scale(1.05);
}
.acciones {
    display: flex;
    justify-content: center;
    margin-top: 15px;
}
</style>
@endpush