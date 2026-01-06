<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login & Register - Wisata App</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #27b397;
            --text-dark: #0f172a;
            --text-light: #94a3b8;
            --extra-light: #f8fafc;
            --white: #ffffff;
            --unggu: #667eea;
            --error-color: #ef4444;
        }

        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: "Poppins", sans-serif; background: #f0f2f5; }

        .container {
            position: relative;
            width: 100%;
            min-height: 100vh;
            background-color: var(--white);
            overflow: hidden;
        }

        .form__container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        /* Container Register (Kiri Awal, tertutup Overlay) */
        .signup__container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        /* Container Login (Kanan Awal, Terlihat) */
        .signin__container {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        /* Form Styling */
        form {
            background-color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 50px;
            height: 100%;
            text-align: center;
        }

        h1 {
            font-weight: bold;
            margin: 0;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .socials { margin: 20px 0; }
        .socials a {
            border: 1px solid #ddd;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 5px;
            height: 40px;
            width: 40px;
            text-decoration: none;
            color: var(--text-dark);
            transition: 0.3s;
        }
        .socials a:hover { background: var(--extra-light); }

        span { font-size: 12px; color: var(--text-light); margin-bottom: 15px; }

        .form__group { width: 100%; margin-bottom: 15px; text-align: left; }

        input {
            background-color: #eee;
            border: none;
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
            border-radius: 5px; /* Sedikit berbeda dari asli agar lebih modern */
            outline: none;
        }

        .error-message {
            color: var(--error-color);
            font-size: 0.75rem;
            margin-top: -5px;
            margin-bottom: 5px;
            display: block;
            text-align: left;
        }

        button {
            border-radius: 20px;
            border: 1px solid var(--unggu);
            background-color: var(--unggu);
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: transform 80ms ease-in;
            cursor: pointer;
            margin-top: 20px;
        }

        button:active { transform: scale(0.95); }
        button:focus { outline: none; }

        /* OVERLAY (Bagian Bergerak) */
        .overlay__container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .overlay__wrapper {
            background: linear-gradient(rgba(102, 126, 234, 0.85), rgba(49, 86, 155, 0.85)),
                        url('{{ asset("asset/about-bg.jpg") }}'); /* GAMBAR BACKGROUND */
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 0 0;
            color: #ffffff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .overlay__panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .overlay__panel__left { transform: translateX(-20%); }
        .overlay__panel__right { right: 0; transform: translateX(0); }

        .overlay__panel h1 { color: var(--white); margin-bottom: 10px; }
        .overlay__panel p { font-size: 14px; font-weight: 100; line-height: 20px; letter-spacing: 0.5px; margin: 20px 0 30px; }
        .overlay__panel button { background-color: transparent; border-color: #ffffff; }

        /* ANIMASI GESER (ACTIVE STATE) */
        .container.right__panel__active .signin__container { transform: translateX(100%); opacity: 0; }
        .container.right__panel__active .signup__container { transform: translateX(100%); opacity: 1; z-index: 5; animation: show 0.6s; }
        .container.right__panel__active .overlay__container { transform: translateX(-100%); }
        .container.right__panel__active .overlay__wrapper { transform: translateX(50%); }
        .container.right__panel__active .overlay__panel__left { transform: translateX(0); }
        .container.right__panel__active .overlay__panel__right { transform: translateX(20%); }

        @keyframes show {
            0%, 49.99% { opacity: 0; z-index: 1; }
            50%, 100% { opacity: 1; z-index: 5; }
        }

        /* Responsiveness Mobile */
        @media (max-width: 768px) {
            .container { overflow-y: auto; height: auto; min-height: 100vh; }
            .form__container { position: relative; width: 100%; height: auto; padding: 20px; opacity: 1 !important; transform: none !important; }
            .signup__container, .signin__container { width: 100%; left: 0; z-index: 1; display: block; }
            .overlay__container { display: none; } /* Sembunyikan animasi slide di HP */
            .signup__container { margin-top: 20px; border-top: 2px dashed #ddd; padding-top: 20px; }
        }
    </style>
</head>
<body>

<div class="container" id="container">

    <div class="form__container signup__container">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <h1>Buat Akun</h1>
            <div class="socials">
                <a href="#"><i class="ri-facebook-fill"></i></a>
                <a href="#"><i class="ri-google-fill"></i></a>
                <a href="#"><i class="ri-linkedin-fill"></i></a>
            </div>
            <span>atau gunakan email untuk pendaftaran</span>

            <div class="form__group">
                <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required />
                @error('name') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="form__group">
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
                @error('email') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="form__group">
                <input type="password" name="password" placeholder="Password" required />
                @error('password') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="form__group">
                <input type="password" name="password_confirmation" placeholder="Ulangi Password" required />
            </div>

            <button type="submit">Daftar</button>
        </form>
    </div>

    <div class="form__container signin__container">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <h1>Login</h1>
            <div class="socials">
                <a href="#"><i class="ri-facebook-fill"></i></a>
                <a href="#"><i class="ri-google-fill"></i></a>
                <a href="#"><i class="ri-linkedin-fill"></i></a>
            </div>
            <span>atau gunakan akun anda</span>

            @if(session('error'))
                <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; width:100%; margin-bottom:10px; font-size:0.8rem;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="form__group">
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
                @error('email') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <div class="form__group">
                <input type="password" name="password" placeholder="Password" required />
            </div>

            <a href="#" style="color: #333; font-size: 12px; text-decoration: none; margin: 15px 0;">Lupa Password?</a>
            <button type="submit">Masuk</button>
        </form>
    </div>

    <div class="overlay__container">
        <div class="overlay__wrapper">
            <div class="overlay__panel overlay__panel__left">
                <h1>Halo, Kawan!</h1>
                <p>Untuk tetap terhubung dengan kami, silakan login dengan info pribadi Anda</p>
                <button class="ghost" id="signIn">Login</button>
            </div>
            <div class="overlay__panel overlay__panel__right">
                <h1>Selamat Datang Kembali!</h1>
                <p>Masukkan detail pribadi Anda dan mulailah perjalanan bersama kami</p>
                <button class="ghost" id="signUp">Daftar</button>
            </div>
        </div>
    </div>
</div>

<script>
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const container = document.getElementById('container');

    // Event Listener untuk Tombol Geser
    signUpButton.addEventListener('click', () => {
        container.classList.add("right__panel__active");
    });

    signInButton.addEventListener('click', () => {
        container.classList.remove("right__panel__active");
    });

    // Logika Laravel: Jika ada error validasi REGISTER, otomatis buka panel register
    @if($errors->has('name') || $errors->has('password_confirmation'))
        container.classList.add("right__panel__active");
    @endif
</script>

</body>
</html>
