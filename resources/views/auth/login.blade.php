<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMON-TKBM - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: url('/images/bg/bg-priok3.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .login-container {
            background-color: rgba(0, 0, 0, 0.55);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 5%;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.08);
            padding: 2rem;
            border-radius: 8px;
            width: 350px;
            color: #fff;
        }

        .login-card input {
            width: 100%;
            padding: 0.7rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 4px;
        }

        .login-card input[type="email"],
        .login-card input[type="password"] {
            background-color: rgba(255, 255, 255, 0.9);
            color: #000;
        }

        .login-card label {
            display: block;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .login-card button {
            background-color: #fff;
            color: #000;
            border: none;
            width: 100%;
            padding: 0.7rem;
            border-radius: 4px;
            font-weight: bold;
            margin-top: 1rem;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .login-card button:hover {
            background-color: #0077ff;
            color: #fff;
        }

        .links {
            text-align: center;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .links a {
            display: block;
            color: #fff;
            margin-top: 0.3rem;
        }

        .remember-me {
            margin-top: 1rem;
        }

        .remember-me label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 16px;
            height: 16px;
            border: 2px solid #fff;
            border-radius: 3px;
            background: transparent;
            display: inline-block;
            position: relative;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"]:checked {
            background-color: #fff;
        }

        .remember-me input[type="checkbox"]:checked::after {
            content: '✔';
            font-size: 12px;
            color: #000;
            position: absolute;
            top: -2px;
            left: 2px;
        }

        .copyright {
            position: fixed;
            bottom: 10px;
            left: 20px;
            color: #ccc;
            font-size: 0.8rem;
        }

        .logo-white {
            filter: brightness(0) invert(1);
        }
        
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo dan Judul -->
            <div style="text-align:center; margin-bottom: 1rem;">
                <img src="/images/logo-tkbm.png" class="logo-white"
                    style="height: 40px; display: block; margin-left: auto; margin-right: auto;">
                <h2 style="margin-top:0.5rem;">Masuk ke SIMON-TKBM</h2>
                <p style="font-size:0.85rem; margin-top:0.2rem;">Masuk untuk monitoring kehadiran TKBM</p>
            </div>

            <!-- Tampilkan Error -->
            <x-validation-errors class="mb-4" />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    autocomplete="username">

                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">

                <!-- Remember Me -->
                <div class="remember-me">
                    <label for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        Ingat saya?
                    </label>
                </div>
                
                <button type="submit">Masuk</button>
            </form>

            <!-- Link Tambahan -->
            <div class="links">
                <a href="{{ route('register') }}">Belum punya akun? Daftar disini!</a>
                <a href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
            </div>
        </div>
    </div>

    <div class="copyright">
        Copyright © 2025 - Pelindo Regional 2 Tanjung Priok
    </div>
</body>

</html>