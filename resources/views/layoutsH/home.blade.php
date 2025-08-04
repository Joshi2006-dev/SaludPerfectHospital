<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bienvenido')</title>
  @yield('meta-refresh')

  {{-- Estilos y librerías --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="icon" href="/img/iconoNav.png" type="image/png">
  @stack('styles')

  <style>
  :root {
    --primary: rgb(16, 137, 211);
    --secondary: #12b1d1;
    --highlight: #0099ff;
    --gradient: linear-gradient(45deg, var(--primary) 0%, var(--secondary) 100%);
  }
  body {
    margin: 0;
    background: #1e1e2f;
    color: white;
    display: flex;
    animation: fadeInBody 0.5s ease-in-out;
  }
  @keyframes fadeInBody {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
 
  nav.sidebar {
    background: rgba(0,0,0,0.85);
    backdrop-filter: blur(6px);
    width: 70px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    overflow-y: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
    transition: width 0.3s ease;
    z-index: 1000;
  }
  nav.sidebar::-webkit-scrollbar { display: none; }
  nav.sidebar:hover { width: 250px; }
  .sidebar-header {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
  }
  .logo-img {
    height: 40px;
    transition: transform 0.3s ease;
  }
  nav.sidebar:hover .logo-img { transform: scale(1.05); }
  .nav-links {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    padding: 0 0.5rem;
  }
  .nav-links a, 
  .nav-dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.6rem 1rem;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    cursor: pointer;
    transition: background 0.3s ease, color 0.3s ease;
  }
  .nav-links a i, .nav-dropdown-toggle i {
    font-size: 1.3rem;
    flex-shrink: 0;
  }
  .nav-links a.active, .nav-dropdown-toggle.active {
    background: rgba(0,153,255,0.15);
    color: var(--highlight);
  }
  .nav-links a:hover, .nav-dropdown-toggle:hover {
    background: rgba(0,153,255,0.1);
    color: var(--highlight);
  }
  .nav-text {
    opacity: 0;
    transition: opacity 0.2s ease;
  }
  nav.sidebar:hover .nav-text { opacity: 1; }
  .nav-dropdown { display: flex; flex-direction: column; }
  .nav-dropdown-menu {
    display: none;
    flex-direction: column;
    padding-left: 2.5rem;
  }
  nav.sidebar:hover .nav-dropdown-menu { padding-left: 2.5rem; }
  .nav-dropdown.open .nav-dropdown-menu { display: flex; }
  .sidebar-footer {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 0.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
  }
  .profile-dropdown { position: relative; }
  .profile-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.6rem 1rem;
    color: white;
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    border-radius: 8px;
    transition: background 0.3s ease;
  }
  .profile-btn:hover { background: rgba(0,153,255,0.1); }
  .profile-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--highlight);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
    flex-shrink: 0;
  }
  .profile-menu {
    display: none;
    position: absolute;
    bottom: 110%;
    left: 0;
    background: #0d0d1f;
    border-radius: 8px;
    overflow: hidden;
    min-width: 180px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  }
  .profile-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.5rem 0.8rem;
    color: white;
    text-decoration: none;
    transition: background 0.3s ease;
  }
  .profile-menu a:hover {
    background: var(--highlight);
    color: white;
  }
  .profile-dropdown.open .profile-menu {
    display: flex;
    flex-direction: column;
  }
  main {
    margin-left: 70px;
    padding: 20px;
    flex: 1;
    transition: margin-left 0.3s ease;
    animation: fadeInBody 0.6s ease-in-out;
  }
  nav.sidebar:hover ~ main { margin-left: 250px; }
  .logo-text {
  font-size: 1rem;
  font-weight: bold;
  color: var(--highlight);
  margin-left: 10px;
  opacity: 0;
  white-space: nowrap;
  overflow: hidden;
  transition: opacity 0.3s ease, transform 0.3s ease;
  transform: translateX(-10px);
}

nav.sidebar:hover .logo-text {
  opacity: 1;
  transform: translateX(0);
}

.auth-btn {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0.6rem 1rem;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  cursor: pointer;
  transition: background 0.3s ease, color 0.3s ease;
}

.auth-btn i {
  font-size: 1.3rem;
  flex-shrink: 0;
}

.auth-btn:hover {
  background: rgba(0,153,255,0.1);
  color: var(--highlight);
}

</style>

</head>
<body>

<nav class="sidebar">
  <div class="sidebar-header">
    <img src="/img/iconoNav.png" alt="Logo" class="logo-img">
    <span class="logo-text">Salud Perfect Hospital</span>
  </div>

  <div class="nav-links">
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
      <i class="bi bi-house-door-fill"></i><span class="nav-text">Home</span>
    </a>

    @auth
      @role('Tecnico')
        <a href="/tecnico/dashboard" class="{{ request()->is('tecnico/dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2"></i><span class="nav-text">Dashboard</span>
        </a>
        <div class="nav-dropdown">
          <div class="nav-dropdown-toggle {{ request()->is('tecnico/panel/*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i><span class="nav-text">Gestión de usuarios</span>
          </div>
          <div class="nav-dropdown-menu">
            <a href="/tecnico/panel/indexTecnico"><i class="bi bi-person-badge"></i> Técnicos</a>
            <a href="/tecnico/panel/indexDoctor"><i class="bi bi-heart-pulse"></i> Doctores</a>
            <a href="/tecnico/panel/indexPaciente"><i class="bi bi-person-lines-fill"></i> Pacientes</a>
          </div>
        </div>
        <div class="nav-dropdown">
          <div class="nav-dropdown-toggle {{ request()->is('medicamento') || request()->is('especialidad') || request()->is('enfermedad') ? 'active' : '' }}">
            <i class="bi bi-table"></i><span class="nav-text">Gestión de tablas</span>
          </div>
          <div class="nav-dropdown-menu">
            <a href="/medicamento"><i class="bi bi-capsule"></i> Medicamentos</a>
            <a href="/especialidad"><i class="bi bi-journal-medical"></i> Especialidades</a>
            <a href="/enfermedad"><i class="bi bi-virus"></i> Enfermedades</a>
          </div>
        </div>
        <div class="nav-dropdown">
          <div class="nav-dropdown-toggle {{ request()->is('tecnico/panel/indexRoles') || request()->is('tecnico/panel/indexPermisos') || request()->is('tecnico/panel/indexAsignaciones') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i><span class="nav-text">Autorizaciones</span>
          </div>
          <div class="nav-dropdown-menu">
            <a href="/tecnico/panel/indexRoles"><i class="bi bi-person-check"></i> Roles</a>
            <a href="/tecnico/panel/indexPermisos"><i class="bi bi-key-fill"></i> Permisos</a>
            <a href="/tecnico/panel/indexAsignaciones"><i class="bi bi-diagram-3"></i> Asignaciones</a>
          </div>
        </div>
        <a href="/menuReportes"><i class="bi bi-file-earmark-bar-graph"></i><span class="nav-text">Reportes</span></a>
      @endrole

      @role('Doctor')
      <div class="nav-dropdown">
          <div class="nav-dropdown-toggle {{ request()->is('tecnico/panel/*') ? 'active' : '' }}">
            <i class="bi bi-activity"></i><span class="nav-text">Atencion de pacientes</span>
          </div>
          <div class="nav-dropdown-menu">
              <a href="/doctor/proximas-citas"><i class="bi bi-calendar-event"></i><span class="nav-text">Próximas citas</span></a>
              <a href="/doctor/anteriores-citas"><i class="bi bi-journal-text"></i><span class="nav-text">Citas atendidas</span></a>
          </div>
        </div>
      @endrole

      @role('Paciente')
        <a href="{{ route('citas.crear') }}"><i class="bi bi-plus-circle"></i><span class="nav-text">Agendar cita</span></a>
        <a href="/mis-citas"><i class="bi bi-calendar2-minus"></i><span class="nav-text">Historial de citas</span></a>
        <a href="/paciente/diagnosticos"><i class="bi bi-clock-history"></i><span class="nav-text">Historial enfermedades</span></a>
      @endrole
    @endauth
  </div>

  {{-- Footer con menú de perfil o botones login/signup --}}
  <div class="sidebar-footer">
    @auth
      <div class="profile-dropdown">
        <button class="profile-btn">
          <div class="profile-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
          <span class="nav-text">{{ ucwords(strtolower(auth()->user()->name)) }}</span>
          <i class="bi bi-caret-up-fill ms-auto"></i>
        </button>
        <div class="profile-menu">
          <a href="/miperfil"><i class="bi bi-person-circle"></i> Perfil</a>
          <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
      </div>
    @else
      <a href="/log-in" class="auth-btn"><i class="bi bi-box-arrow-in-right"></i><span class="nav-text">Login</span></a>
      <a href="{{ route('register.show') }}" class="auth-btn"><i class="bi bi-pencil-square"></i><span class="nav-text">Sign Up</span></a>
    @endauth
  </div>
</nav>

<main>
  @yield('content')
</main>

{{-- Scripts --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.querySelectorAll('.nav-dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', () => {
      toggle.parentElement.classList.toggle('open');
    });
  });

  // Toggle menú perfil
  document.querySelectorAll('.profile-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.parentElement.classList.toggle('open');
    });
  });
</script>
@stack('scripts')
</body>
</html>
