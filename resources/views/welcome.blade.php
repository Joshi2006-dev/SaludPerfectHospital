@extends('layoutsH.home')
@section('title', 'Inicio')
@section('content')

{{-- Sección inicial con logo e imagen --}}
<section class="inicio-section py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 text-white">
                {{-- Logo y título --}}
                <div class="d-flex align-items-center mb-4">
                    <img src="/img/iconoNav.png" alt="Logo Hospital" style="height:50px; margin-right:10px;">
                    <h1 class="fw-bold mb-0">Salud Perfect Hospital</h1>
                </div>
                <p class="lead text-light-opacity">
                    Cuidamos tu salud con excelencia y calidez, ofreciendo atención integral para ti y tu familia.
                </p>
                @auth
                        @role('Paciente')
                        <a href="#" class="btn btn-gradient btn-lg mt-3">
                            Reservar Cita <i class="bi bi-calendar-check ms-2"></i>
                        </a>
                    @else
                        @role('Doctor')
                            <a href="" class="btn btn-gradient btn-lg mt-3">
                                Atender citas <i class="bi bi-card-checklist check ms-2"></i>
                            </a>
                        @else
                            @role('Tecnico')
                                <a href="" class="btn btn-gradient btn-lg mt-3">
                                Ir al dashboard<i class="bi bi-clipboard-data check ms-2"></i>
                                </a>
                            @endrole
                        @endrole
                    @endrole
                @else 
                    <a href="{{ route('register.show') }}" class="btn btn-gradient btn-lg mt-3">
                        Empecemeos <i class="bi bi-box-arrow-in-right -check ms-2"></i>
                    </a>
                @endauth
                
            </div>
            <div class="col-lg-6 text-center">
                <img src="/img/hospitalEj.png" alt="Hospital" class="img-fluid rounded shadow-lg hover-zoom" style="max-height:400px; object-fit:cover;">
            </div>
        </div>
    </div>
</section>

{{-- Servicios --}}
<section id="servicios" class="py-5 bg-gradient-dark">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Nuestros Servicios</h2>
        <div class="row text-center g-4">
            @php
                $servicios = [
                    ['img' => '/img/h1.png', 'titulo' => 'Servicio rápido y fácil', 'desc' => 'Atención médica primaria y al instante.'],
                    ['img' => '/img/h2.png', 'titulo' => 'Atención médica integral', 'desc' => 'Cuidamos de tu salud en cada detalle.'],
                    ['img' => '/img/h3.png', 'titulo' => 'Fácil acceso', 'desc' => 'Tu salud al alcance de un clic.'],
                ];
            @endphp
            @foreach ($servicios as $servicio)
            <div class="col-12 col-md-4">
                <div class="card text-white p-4 h-100 shadow-card hover-lift d-flex flex-column align-items-center">
                    <img src="{{ $servicio['img'] }}" alt="{{ $servicio['titulo'] }}" class="mb-3 servicio-img">
                    <h5 class="fw-semibold text-white text-center">{{ $servicio['titulo'] }}</h5>
                    <p class="text-light-opacity text-center">{{ $servicio['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- Médicos Destacados --}}
<section id="medicos" class="py-5 bg-dark">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Médicos Destacados</h2>
        <div class="row g-4 justify-content-center">
            @foreach ($doctores as $medico)
            <div class="col-12 col-sm-6 col-md-3">
                <div class="medico-card text-center hover-lift d-flex flex-column align-items-center">
                    <div class="avatar-medico shadow-lg mb-3">
                    {{ strtoupper(substr($medico->nombreDoctor, 0, 1)) }}{{ strtoupper(substr($medico->apellidoDoctor, 0, 1)) }}
                    </div>
                    <h5 class="fw-semibold text-white">
                    {{ ucwords(strtolower($medico->nombreDoctor)) }} {{ ucwords(strtolower($medico->apellidoDoctor)) }}
                    </h5>
                    <p class="text-light-opacity fst-italic">
                    {{ ucwords(strtolower($medico->especialidad->especialidad)) }}
                    </p>
                </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- Grupo de Desarrollo --}}
<section id="grupo" class="py-5 bg-gradient-dark">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Grupo de Desarrollo</h2>
        <div class="row g-4 justify-content-center">
            @php
                $integrantes = [
                    ['nombre' => 'Josue Vasquez', 'icon' => 'bi-code-slash'],
                    ['nombre' => 'Josue Alvarez', 'icon' => 'bi-github'],
                    ['nombre' => 'Oscar Aroca', 'icon' => 'bi-terminal'],
                ];
            @endphp
            @foreach ($integrantes as $persona)
            <div class="col-12 col-sm-6 col-md-4 text-center">
                <div class="dev-card shadow-lg hover-lift">
                    <div class="dev-icon mb-3 animate-bounce" style="color: var(--highlight);">
                        <i class="bi {{ $persona['icon'] }}"></i>
                    </div>
                    <h5 class="fw-bold text-white">{{ $persona['nombre'] }}</h5>
                    <p class="text-light-opacity">Desarrollador</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Contacto --}}
<section id="contacto" class="text-center py-5 bg-dark">
    <div class="container">
        <h2 class="mb-3 fw-bold text-white">Contáctanos</h2>
        <p class="text-light-opacity mb-1">Calle principal lado izquiero del Body Perfect Gym, Barrio la Cruz</p>
        <p class="text-light-opacity mb-3">Teléfono: (504) 3332-8304 | chocolomboz@saludperfecto.com</p>
        <div class="d-flex justify-content-center gap-4 fs-3" style="color:#0099ff;">
            <a href="#" class="hover-opacity" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="hover-opacity" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="hover-opacity" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
    </div>
</section>

<style>
    :root {
        --secondary: #12b1d1;
        --highlight: #0099ff;
    }

 
    .text-white {
        color: #fff !important;
        text-shadow: 0 0 6px rgba(0,0,0,0.6);
    }
    .text-light-opacity {
        color: rgba(255, 255, 255, 0.75);
        text-shadow: 0 0 3px rgba(0,0,0,0.4);
    }


    .btn-gradient {
        background: linear-gradient(90deg, var(--secondary), var(--highlight));
        border: none;
        color: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-gradient:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 20px rgba(0,153,255,0.4);
    }


    .bg-gradient-dark {
        background: linear-gradient(180deg, #1a1a2e, #0f172a);
    }
    .bg-dark {
        background-color: #12141e !important;
    }


    .shadow-card {
        background-color: #1e1e2f;
        border-radius: 12px;
    }
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 6px 25px rgba(0,153,255,0.3);
    }
    .hover-zoom {
        transition: transform 0.4s ease;
    }
    .hover-zoom:hover {
        transform: scale(1.05);
    }


    .dev-card {
        background: linear-gradient(145deg, #1e1e2f, #252538);
        border-radius: 50%;
        width: 200px;
        height: 200px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        color: white;
        text-shadow: 0 0 5px rgba(0,0,0,0.5);
    }
    .dev-card:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 25px rgba(0,153,255,0.4);
    }
    .dev-icon {
        font-size: 3rem;
        color: var(--highlight);
        transition: color 3s ease infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-bounce {
        animation: bounce 3s ease-in-out infinite;
    }

    .hover-opacity:hover {
        opacity: 0.7;
        transition: opacity 0.3s ease;
    }

    .servicio-img {
        width: 120px;
        height: 120px;
        object-fit: contain;
        animation: movimientoPasivo 4s ease-in-out infinite;
    }

    @keyframes movimientoPasivo {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    .avatar-medico {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(145deg, #1e1e2f, #252538);
        color: white;
        font-weight: bold;
        font-size: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        text-shadow: 0 0 5px rgba(0,0,0,0.5);
        animation: movimientoSuave 4s ease-in-out infinite;
    }

    @keyframes movimientoSuave {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .medico-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }


</style>

@endsection
