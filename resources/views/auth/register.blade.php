<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <style>
      /* Estilos base y reset */

* {
      box-sizing: border-box;
    }
    /* Estilo general del body con imagen de fondo y centrado del contenido */
    body {
      margin: 0;
      font-family: sans-serif;
      background: url('https://cdn.pixabay.com/photo/2015/07/10/20/54/stethoscope-840125_1280.jpg') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    /* Capa superpuesta semitransparente con animación de pulso */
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
    /* Contenedor principal del formulario con fondo oscuro y sombra */
    .form-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 950px;
      padding: 30px;
      background-color: #1a1a1af2;
      border-radius: 25px;
      box-shadow: rgba(0, 0, 0, 0.3) 0px 15px 25px;
      color: white;
    }
    /* Logo centrado con sombra */
    .logo-login {
      width: 80px;
      margin: 0 auto 20px;
      display: block;
      filter: drop-shadow(0 0 6px #00bfff88);
    }
    /* Título del formulario */
    .title {
      font-size: 28px;
      font-weight: bold;
      text-align: center;
      color: #00bfff;
      margin-bottom: 20px;
    }
    /* Wrapper para inputs con labels flotantes */
    .flux-label-wrapper {
      position: relative;
      margin-bottom: 18px;
    }
    /* Estilos para inputs, selects y textarea */
    .flux-label-wrapper input,
    .flux-label-wrapper select,
    .flux-label-wrapper textarea {
      background-color: #333;
      color: #fff;
      width: 100%;
      padding: 18px 10px 6px;
      outline: 0;
      border: 1px solid rgba(105, 105, 105, 0.397);
      border-radius: 10px;
      font-size: 14px;
    }
    /* No permitir redimensionar el textarea y darle altura fija */
    .flux-label-wrapper textarea {
      resize: none;
      height: 60px;
    }
    /* Labels flotantes posicionados inicialmente */
    .flux-label-wrapper label {
      color: rgba(255, 255, 255, 0.5);
      position: absolute;
      left: 10px;
      top: 14px;
      font-size: 0.9em;
      pointer-events: none;
      transition: 0.3s ease;
    }
    /* Labels suben y cambian de tamaño y color cuando input/select/textarea tiene foco o valor */
    .flux-label-wrapper input:focus + label,
    .flux-label-wrapper input:not(:placeholder-shown) + label,
    .flux-label-wrapper select:focus + label,
    .flux-label-wrapper select:not(:placeholder-shown) + label,
    .flux-label-wrapper textarea:focus + label,
    .flux-label-wrapper textarea:not(:placeholder-shown) + label {
      top: 4px;
      font-size: 0.75em;
      font-weight: 600;
      color: #00bfff;
    }
    /* Layout flexible para formulario: dos columnas con espacio entre ellas */
    .form {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }
    /* Columnas izquierda y derecha con ancho flexible y mínimo */  
    .col-left, .col-right {
      flex: 1;
      min-width: 280px;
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
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 10px;
      width: 100%;
    }

    .submit:hover {
      background-color: #00bfffcc;
    }
    /* Texto de enlaces para inicio de sesión */
    .signin {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.8);
      text-align: center;
      margin-top: 15px;
    }

    .signin a {
      color: #00bfff;
    }

    .signin a:hover {
      text-decoration: underline;
    }
    /* Responsive: en pantallas pequeñas, formulario en columna */
    @media (max-width: 768px) {
      .form {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
    <!-- Contenedor principal -->
  <div class="form-container">
        <!-- Logo hospital -->
    <img src="/img/logo.png" alt="Logo" class="logo-login" />
    <!-- Título del formulario -->    
    <div class="title">REGISTRO</div>
    <!-- Formulario para registrar nuevo usuario -->
    <form method="POST" action="{{ route('register.process') }}" class="form">
      @csrf

      <!-- COLUMNA IZQUIERDA: Datos Personales -->
      <div class="col-left">
        <!-- DNI -->        
        <div class="flux-label-wrapper">
          <input type="text" name="dni" required placeholder=" " value="{{ old('dni') }}">
          <label>DNI</label>
          @error('dni')
            <small style="color: red;">{{ $message }}</small>
          @enderror
        </div>
          <!-- Nombre -->      

        <div class="flux-label-wrapper">
          <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required placeholder=" ">
          <label>Nombre</label>
        </div>
        <!-- Apellido --> 
        <div class="flux-label-wrapper">
          <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" required placeholder=" ">
          <label>Apellido</label>
        </div>
        <!-- Selección sexo -->
        <div class="flux-label-wrapper">
          <select name="sexo_id" value="{{ old('sexo_id') }}"required>
            <option value="">Seleccione sexo</option>
            @foreach($sexos as $sexo)
              <option value='{{$sexo->id}}'>{{ ucwords(strtolower($sexo->sexo)) }}</option>
            @endforeach
          </select>
          <label>Sexo</label>
        </div>
        <!-- Fecha de nacimiento -->
        <div class="flux-label-wrapper">
          <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required placeholder=" ">
          <label>Fecha de Nacimiento</label>
        </div>
        <!-- Teléfono -->
        <div class="flux-label-wrapper">
          <input type="tel" name="telefono" value="{{ old('telefono') }}" required placeholder=" ">
          <label>Teléfono</label>
        </div>
        <!-- Dirección -->
        <div class="flux-label-wrapper">
          <textarea name="direccion" value="{{ old('direccion') }}" required placeholder=" "></textarea>
          <label>Dirección</label>
        </div>
      </div>

      <!-- COLUMNA DERECHA: Datos de Cuenta -->
      <div class="col-right">
        <div class="flux-label-wrapper">
          <input type="email" name="email" required placeholder=" " value="{{ old('email') }}">
          <label>Correo Electrónico</label>
          @error('email')
            <small style="color: red;">{{ $message }}</small>
          @enderror
        </div>
        <!-- Contraseña -->
        <div class="flux-label-wrapper">
          <input type="password" name="password" required placeholder=" ">
          <label>Contraseña</label>
          @error('password')
            <small style="color: red;">{{ $message }}</small>
          @enderror
        </div>
        <!-- Confirmar contraseña -->
        <div class="flux-label-wrapper">
          <input type="password" name="password_confirmation" required placeholder=" ">
          <label>Confirmar Contraseña</label>
        </div>
        <!-- Botón para enviar el formulario -->
        <button type="submit" class="submit">Crear Cuenta</button>
        <!-- Enlace para iniciar sesión si ya tiene cuenta -->
        <div class="signin">
          ¿Ya tienes una cuenta?
          <a href="{{ route('login') }}">Iniciar sesión</a>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
