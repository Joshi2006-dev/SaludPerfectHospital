<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: #eef3f9;
            font-family: sans-serif;
        }

        .container {
            max-width: 350px;
            background: linear-gradient(0deg, rgb(255, 255, 255) 0%, rgb(244, 247, 251) 100%);
            border-radius: 40px;
            padding: 25px 35px;
            border: 5px solid rgb(255, 255, 255);
            box-shadow: rgba(133, 189, 215, 0.878) 0px 30px 30px -20px;
            margin: 80px auto;
        }

        .heading {
            text-align: center;
            font-weight: 900;
            font-size: 30px;
            color: rgb(16, 137, 211);
        }

        .form {
            margin-top: 20px;
        }

        .form .input {
            width: 100%;
            background-color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 20px;
            margin-top: 15px;
            box-shadow: #cff0ff 0px 10px 10px -5px;
            border-inline: 2px solid transparent;
            font-size: 14px;
            color: #333; /* Aquí se ve el texto */
        }

        .form .input::placeholder {
            color: rgb(170, 170, 170);
        }

        .form .input:focus {
            outline: none;
            border-inline: 2px solid #12b1d1;
        }

        .form .forgot-password {
            display: block;
            margin-top: 10px;
            margin-left: 10px;
        }

        .form .forgot-password a {
            font-size: 11px;
            color: #0099ff;
            text-decoration: none;
        }

        .form .login-button {
            display: block;
            width: 100%;
            font-weight: bold;
            background: linear-gradient(45deg, rgb(16, 137, 211) 0%, rgb(18, 177, 209) 100%);
            color: white;
            padding: 15px;
            margin: 20px auto;
            border-radius: 20px;
            box-shadow: rgba(133, 189, 215, 0.878) 0px 20px 10px -15px;
            border: none;
            transition: all 0.2s ease-in-out;
            font-size: 16px;
            cursor: pointer;
        }

        .form .login-button:hover {
            transform: scale(1.03);
            box-shadow: rgba(133, 189, 215, 0.878) 0px 23px 10px -20px;
        }

        .form .login-button:active {
            transform: scale(0.95);
            box-shadow: rgba(133, 189, 215, 0.878) 0px 15px 10px -10px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 10px;
        }

        .message, .error {
            background-color: #d0f0ff;
            color: #0a4c75;
            font-size: 14px;
            padding: 10px;
            border-radius: 10px;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="heading">Log in</div>

        {{-- Mostrar mensaje de estado general --}}
        <x-auth-session-status class="message" :status="session('status')" />

        {{-- Mostrar errores de validación generales --}}
        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form wire:submit.prevent="login" class="form" novalidate>
            <input
                wire:model="email"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
                class="input"
            />
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <input
                wire:model="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Password"
                class="input"
            />
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            @if (Route::has('password.request'))
                <span class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                </span>
            @endif

            <div class="checkbox-container">
                <input type="checkbox" wire:model="remember" id="remember" />
                <label for="remember">{{ __('Remember me') }}</label>
            </div>

            <button type="submit" class="login-button">Log in</button>
        </form>
    </div>
</body>
</html>
