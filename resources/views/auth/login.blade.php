<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Iniciar sesión</title>
  <style>
    * {
      box-sizing: border-box;
    }
    /* Estilo general del body con imagen de fondo y centrado */
    body {
      margin: 0;
      font-family: sans-serif;
      background: url('https://cdn.pixabay.com/photo/2015/07/10/20/54/stethoscope-840125_1280.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      position: relative;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Capa de opacidad con animación */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(16, 137, 211, 0.4);
      animation: pulseBG 6s ease-in-out infinite alternate;
      z-index: 0;
    }
    /* Animación para el pulso del fondo */
    @keyframes pulseBG {
      0% { background-color: rgba(16, 137, 211, 0.3); }
      100% { background-color: rgba(16, 137, 211, 0.5); }
    }
    /* Contenedor del formulario con fondo oscuro semi-transparente, sombra y bordes redondeados */
    .form-container {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
      max-width: 420px;
      padding: 40px 30px;
      background-color: #1a1a1af2;
      border-radius: 25px;
      box-shadow: rgba(0, 0, 0, 0.3) 0px 15px 25px;
      color: white;
    }
    /* Logo con sombra y efecto hover para escalar */
    .logo-login {
      width: 90px;
      margin-bottom: 20px;
      filter: drop-shadow(0 0 6px #00bfff88);
      transition: transform 0.3s ease;
    }
    .logo-login:hover {
      transform: scale(1.05);
    }
    /* Formulario con diseño en columna y espacio entre campos */
    .form {
      display: flex;
      flex-direction: column;
      gap: 20px;
      width: 100%;
    }
    /* Título principal con efecto y color azul */
    .title {
      font-size: 30px;
      font-weight: 600;
      letter-spacing: -1px;
      display: flex;
      align-items: center;
      padding-left: 30px;
      color: #00bfff;
      position: relative;
      margin-bottom: 15px;
    }
    /* Círculos decorativos animados alrededor del título */
    .title::before,
    .title::after {
      position: absolute;
      content: "";
      border-radius: 50%;
      left: 0;
      background-color: #00bfff;
    }

    .title::before {
      width: 18px;
      height: 18px;
    }

    .title::after {
      width: 18px;
      height: 18px;
      animation: pulse 1s linear infinite;
    }
    /* Wrapper para inputs con labels flotantes */
    .flux-label-wrapper {
      position: relative;
    }
    /* Inputs con fondo oscuro, bordes redondeados y fuente blanca */
    .flux-label-wrapper .flux-input-custom {
      background-color: #333;
      color: #fff;
      width: 100%;
      padding: 20px 10px 6px 10px;
      outline: 0;
      border: 1px solid rgba(105, 105, 105, 0.397);
      border-radius: 10px;
      font-size: medium;
    }
    /* Labels posicionados para efecto flotante */
    .flux-label-wrapper label {
      color: rgba(255, 255, 255, 0.5);
      position: absolute;
      left: 10px;
      top: 14px;
      font-size: 0.9em;
      pointer-events: none;
      transition: 0.3s ease;
    }
    /* Labels suben y cambian color cuando input tiene foco o valor */
    .flux-input-custom:focus + label,
    .flux-input-custom:not(:placeholder-shown) + label {
      top: 4px;
      font-size: 0.75em;
      font-weight: 600;
      color: #00bfff;
    }
    /* Posicionamiento relativo para contener icono de mostrar contraseña */
    .relative {
      position: relative;
    }
    /* Icono "ojo" para mostrar/ocultar contraseña */
    .ver-ojo {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      right: 12px;
      font-size: 18px;
      cursor: pointer;
      color: #ccc;
      z-index: 2;
    }
    /* Cambio de color icono al pasar mouse */
    .ver-ojo:hover svg {
      color: #00bfff;
    }
    /* Botón submit con estilo azul y efecto hover */
    .submit {
      border: none;
      outline: none;
      padding: 12px;
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      background-color: #00bfff;
      width: 100%;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .submit:hover {
      background-color: #00bfffcc;
    }
    /* Texto y enlaces para opciones de inicio de sesión */
    .signin {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.8);
      text-align: center;
    }

    .signin a {
      color: #00bfff;
    }

    .signin a:hover {
      text-decoration: underline;
    }
    /* Mensaje de error con fondo rojo claro */
    .error {
      background-color: #ffd0d0;
      color: #750a0a;
      font-size: 14px;
      padding: 10px;
      border-radius: 10px;
      margin-top: 10px;
      text-align: center;
    }
    /* Animación para pulso en círculo del título */
    @keyframes pulse {
      from {
        transform: scale(0.9);
        opacity: 1;
      }
      to {
        transform: scale(1.8);
        opacity: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Contenedor principal del formulario -->
  <div class="form-container">
        <!-- Logo del hospital -->
    <img src="/img/logo.png" alt="Hospital Logo" class="logo-login" />
    <!-- Título de la página -->
    <div class="title">INICIAR SESIÓN</div>
    <!-- Mostrar el primer error de validación, si existe -->
    @if ($errors->any())
      <div class="error">{{ $errors->first() }}</div>
    @endif
    <!-- Formulario de login -->
    <form method="POST" action="{{ route('login.process') }}" class="form" novalidate>
      @csrf

      <!-- Input para correo electrónico -->     
      <div class="flux-label-wrapper">
        <input type="email" name="email" required autofocus autocomplete="email" placeholder=" " class="flux-input-custom" value="{{ old('email') }}" />
        <label>Correo Electrónico</label>
      </div>

      <!-- Input para contraseña con botón para mostrar/ocultar -->      
      <div class="relative flux-label-wrapper">
        <input type="password" name="password" id="password" required autocomplete="current-password" placeholder=" " class="flux-input-custom" />
        <label>Contraseña</label>
                  <!-- Icono SVG de ojo -->
        <span class="ver-ojo" onclick="togglePassword(this)">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="22" height="22">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
        </span>
      </div>

            <!-- Checkbox para recordar sesión -->
      <div style="font-size: 14px;">
        <input type="checkbox" name="remember" id="remember" />
        <label for="remember">Recuérdame</label>
      </div>

      <!-- Botón para enviar formulario -->     
      <button type="submit" class="submit">Ingresar</button>

            <!-- Enlace para recuperación de contraseña -->
      <div class="signin">
        <a href="{{ route('password.request') }}">¿Olvidó su contraseña?</a>
      </div>
      <!-- Enlace para registro de nueva cuenta -->
      <div class="signin">
        ¿No tienes una cuenta?
        <a href="{{ route('register') }}">Regístrate</a>
       </div>

    </form>
  </div>
  <!-- Script para mostrar/ocultar contraseña -->
  <script>
    function togglePassword(el) {
      const input = document.getElementById('password');
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  </script>
</body>
</html>
