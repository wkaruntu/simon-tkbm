<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMON-TKBM - Forgot Password</title>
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
            justify-content: center; /* Ubah ke center */
            padding: 0 1rem;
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

        .login-card input[type="email"] {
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
                    style="height: 0px; display: block; margin-left: auto; margin-right: auto;">
                <h2 style="margin-top:0.5rem;">Ubah Kata Sandi</h2>
                <p style="font-size:0.85rem; margin-top:0.2rem;">
                    Lupa kata sandi? Masukkan email Anda untuk menerima tautan perubahan kata sandi.
                </p>
            </div>

            <!-- Notifikasi status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-400">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Tampilkan Error -->
            <x-validation-errors class="mb-4" />

            <!-- Form Forgot Password -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    autocomplete="username">

                <button type="submit">Kirim Link Perubahan Kata Sandi</button>
            </form>

            <!-- Link Tambahan -->
            <div class="links">
                <a href="{{ route('login') }}">Kembali ke Masuk</a>
            </div>
        </div>
    </div>

    <div class="copyright">
        Copyright © 2025 - Pelindo Regional 2 Tanjung Priok
    </div>
</body>

</html>
