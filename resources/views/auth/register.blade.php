<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMON-TKBM - Register</title>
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

        .login-card input[type="text"],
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

        /* Modal Fullscreen */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.85);
            color: #fff;
            overflow-y: auto;
            padding: 2rem;
        }
        .modal h2 {
            margin-bottom: 1rem;
        }
        .modal .close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #fff;
        }
        .modal .close:hover {
            color: #ccc;
        }
        .modal-content {
            max-width: 800px;
            margin: auto;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo dan Judul -->
            <div style="text-align:center; margin-bottom: 1rem;">
                <img src="/images/logo-tkbm.png" class="logo-white"
                    style="height:40px; display: block; margin-left: auto; margin-right: auto;">
                <h2 style="margin-top:0.5rem;">Daftar akun SIMON-TKBM</h2>
                <p style="font-size:0.85rem; margin-top:0.2rem;">Buat akun baru untuk sistem monitoring presensi TKBM</p>
            </div>

            <!-- Tampilkan Error -->
            <x-validation-errors class="mb-4" />

            <!-- Form Register -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">

                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">

                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">

                <label for="password_confirmation">Konfirmasi Ulang Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div style="margin-top:1rem;">
                        <label style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="terms" id="terms" required>
                            <span style="font-size: 0.85rem;">
                                Saya setuju dengan
                                <a href="javascript:void(0);" onclick="openModal('termsModal')" style="color: #fff; text-decoration: underline;">Terms of Service</a>
                                dan
                                <a href="javascript:void(0);" onclick="openModal('privacyModal')" style="color: #fff; text-decoration: underline;">Privacy Policy</a>
                            </span>
                        </label>
                        <div style="margin-top:0.5rem; display: flex; gap: 8px;">
                            <button type="button" onclick="openModal('termsModal')" style="flex:1; text-align:center; background-color:#fff; color:#000; padding:0.5rem; border-radius:4px; font-size:0.85rem; font-weight:bold; cursor:pointer;">
                                Lihat Terms of Service
                            </button>
                            <button type="button" onclick="openModal('privacyModal')" style="flex:1; text-align:center; background-color:#fff; color:#000; padding:0.5rem; border-radius:4px; font-size:0.85rem; font-weight:bold; cursor:pointer;">
                                Lihat Privacy Policy
                            </button>
                        </div>
                    </div>
                @endif

                <button type="submit">Register</button>
            </form>

            <!-- Link Tambahan -->
            <div class="links">
                <a href="{{ route('login') }}">Sudah Terdaftar? Masuk!</a>
                <a href="{{ route('password.request') }}">Lupa Sandi?</a>
            </div>
        </div>
    </div>

    <!-- Modal Terms of Service -->
    <div id="termsModal" class="modal">
        <span class="close" onclick="closeModal('termsModal')">&times;</span>
        <div class="modal-content">
            <h2>Terms of Service</h2>
            {!! file_get_contents(resource_path('views/terms.blade.php')) !!}
        </div>
    </div>

    <!-- Modal Privacy Policy -->
    <div id="privacyModal" class="modal">
        <span class="close" onclick="closeModal('privacyModal')">&times;</span>
        <div class="modal-content">
            <h2>Privacy Policy</h2>
            {!! file_get_contents(resource_path('views/policy.blade.php')) !!}
        </div>
    </div>

    <div class="copyright">
        © 2025 - Pelindo Regional 2 Tanjung Priok
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = "block";
        }
        function closeModal(id) {
            document.getElementById(id).style.display = "none";
        }
        window.onclick = function(event) {
            let termsModal = document.getElementById('termsModal');
            let privacyModal = document.getElementById('privacyModal');
            if (event.target == termsModal) termsModal.style.display = "none";
            if (event.target == privacyModal) privacyModal.style.display = "none";
        }
    </script>
</body>
</html>