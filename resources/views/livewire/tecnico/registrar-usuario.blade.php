<div class="d-flex justify-content-center align-items-center min-vh-100 bg-dark text-white">
    <div class="container py-5" style="max-width: 480px;">
        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body p-4">
                <h2 class="card-title text-center fw-bold mb-4">Registrar nuevo usuario</h2>

                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif

                <form wire:submit.prevent="guardarUsuario" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="dni" class="form-label fw-semibold">DNI</label>
                        <input wire:model.defer="dni" type="text"
                            class="form-control @error('dni') is-invalid @enderror"
                            id="dni" placeholder="Ingrese DNI" value="{{$datoD->idDoctor}}" required>
                        @error('dni')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nombre completo</label>
                        <input wire:model.defer="name" type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name" placeholder="Ingrese nombre completo" value="{{$datoD->nombreDoctor}} {{$datoD->apellidoDoctor}}"required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                        <input wire:model.defer="email" type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email" name="email" autocomplete="off"
                        placeholder="ejemplo@correo.com" value="" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                       <input wire:model.defer="password" type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password" name="password" autocomplete="new-password"
                        placeholder="Ingrese contraseña" value="" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-success w-100 fw-semibold py-2 fs-5" type="submit">
                        Guardar usuario
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>