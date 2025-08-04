<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Montserrat", sans-serif;
    }
    body {
      width: 100%;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      width: 800px;
      height: 500px;
      border: 2px solid black;
      position: relative;
      overflow: hidden;
    }

    .container-form {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      transition: transform 0.5s ease-in-out;
    }

    .container-form form {
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .container-form h2 {
      font-size: 30px;
      margin-bottom: 20px;
    }

    .container-form span {
      font-size: 12px;
      margin-bottom: 15px;
    }

    .container-input {
      width: 300px;
      height: 40px;
      margin-bottom: 10px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      padding: 0 15px;
      background-color: #EEEEEE;
    }

    .container-input input {
      border: none;
      outline: none;
      width: 100%;
      height: 100%;
      background-color: inherit;
    }

    .container-form a {
      color: black;
      font-size: 14px;
      margin: 5px 0 20px;
    }

    .button {
      width: 170px;
      height: 45px;
      font-size: 15px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
      background-color: #89dee2;
      color: black;
    }

    /* Posiciones iniciales */
    .sign-in {
      transform: translateX(0);
      z-index: 2;
      background: white;
    }

    .sign-up {
      transform: translateX(100%);
      z-index: 1;
      background: white;
    }

    .container.toggle .sign-in {
      transform: translateX(-100%);
    }

    .container.toggle .sign-up {
      transform: translateX(0);
      z-index: 2;
    }

    .container-welcome {
      position: absolute;
      width: 50%;
      height: 100%;
      top: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #2e4450;
      color: white;
      z-index: 3;
    }

    .container-welcome .welcome  {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 20px;
      padding: 0 50px;
      color: white;
    }

    .container-welcome h3 {
      font-size: 40px;
    }

    .container-welcome p {
      font-size: 14px;
      text-align: center;
    }

    .container-welcome .button {
      border: 2px solid white;
    }

    .welcome-sign-in {
        transform: translateX(100%);
    }

    .welcome-sign-up {
        transform: translateX(0);
    }


    .container.toggle .welcome-sign-in {
      transform: translateX(0);
    }

    .container.toggle .welcome-sign-up {
      transform: translateX(-100%);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="container-form sign-in">
      <form>
        <h2>Iniciar Sesión</h2>
        <span>Use su correo y contraseña</span>
        <div class="container-input">
          <ion-icon name="mail-outline"></ion-icon>
          <input type="text" placeholder="Email" />
        </div>
        <div class="container-input">
          <ion-icon name="lock-closed-outline"></ion-icon>
          <input type="password" placeholder="Password" />
        </div>
        <a href="#">¿Olvidaste tu contraseña?</a>
        <button class="button">INICIAR SESIÓN</button>
      </form>
    </div>

    <div class="container-form sign-up">
      <form>
        <h2>Registrarse</h2>
        <span>Use su correo electrónico para registrarse</span>
        <div class="container-input">
          <ion-icon name="person-outline"></ion-icon>
          <input type="text" placeholder="Nombre" />
        </div>
        <div class="container-input">
          <ion-icon name="mail-outline"></ion-icon>
          <input type="text" placeholder="Email" />
        </div>
        <div class="container-input">
          <ion-icon name="lock-closed-outline"></ion-icon>
          <input type="password" placeholder="Password" />
        </div>
        <button class="button">REGISTRARSE</button>
      </form>
    </div>

    <div class="container-welcome welcome-sign-up">
      <div class="welcome">
        <h3>¡Bienvenido!</h3>
        <p>Ingrese sus datos personales</p>
        <button class="button" id="btn-sign-up">REGISTRARSE</button>
      </div>
    </div>

    <div class="container-welcome welcome-sign-in">
      <div class="welcome">
        <h3>¡Hola!</h3>
        <p>Que pedo mi dog</p>
        <button class="button" id="btn-sign-in">INICIAR SESIÓN</button>
      </div>
    </div>
  </div>

  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

  <script>
    const container = document.querySelector(".container");
    const btnSignIn = document.getElementById("btn-sign-in");
    const btnSignUp = document.getElementById("btn-sign-up");

    btnSignUp.addEventListener("click", () => {
      container.classList.add("toggle");
    });

    btnSignIn.addEventListener("click", () => {
      container.classList.remove("toggle");
    });
  </script>
</body>
</html>
