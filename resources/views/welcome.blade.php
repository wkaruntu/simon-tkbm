<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | SIMON-TKBM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: url('/images/bg/bg-priok3.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .welcome-container {
            background-color: rgba(0, 0, 0, 0.55);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* <-- ubah ke center */
            padding: 0 5%;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.08);
            padding: 2rem;
            border-radius: 8px;
            width: 600px;
            color: #fff;
            text-align: center;
        }

        .welcome-card h1 {
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }

        .welcome-card p {
            font-size: 0.95rem;
            margin-bottom: 2rem;
            color: #e5e7eb;
        }

        .buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            flex: 1;
            padding: 0.7rem;
            border-radius: 6px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-login {
            background: #fff;
            color: #000;
        }

        .btn-login:hover {
            background: #e5e7eb;
        }

        .btn-register {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
        }

        .btn-register:hover {
            background: #fff;
            color: #000;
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
    <div class="welcome-container">
        <div class="welcome-card">
            <!-- Logo -->
            <div style="text-align:center; margin-bottom: 1rem;">
                <img src="/images/logo-tkbm.png" class="logo-white" style="height:50px; display:block; margin:auto;">
            </div>

            <!-- Title & Description -->
            <h1>Selamat datang di website SIMON-TKBM</h1>
            <p>Sistem Monitoring Presensi Tenaga Kerja Bongkar Muat</p>

            <!-- Buttons -->
            <div class="buttons">
                <a href="{{ route('login') }}">
                    <button class="btn btn-login">Masuk</button>
                </a>
                <a href="{{ route('register') }}">
                    <button class="btn btn-register">Daftar</button>
                </a>
            </div>
        </div>
    </div>

    <div class="copyright">
        © 2025 - Pelindo Regional 2 Tanjung Priok
    </div>
</body>

</html>