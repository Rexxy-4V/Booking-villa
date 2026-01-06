<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RexStay Villa</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <style>
        /* Perbaikan konflik style: Reset link decoration agar sesuai RexStay */
        a {
            text-decoration: none !important;
        }

        /* Posisikan alert Laravel di atas */
        .alert-floating {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }
    </style>
</head>

<body>

    @if (session('success') || session('error'))
        <div class="alert-floating">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <nav>
        <div class="logo">RexStay<span class="rex">.</span></div>
        <div class="nav-links">
            <a href="{{ url('/') }}#home">Home</a>
            <a href="{{ url('/') }}#rooms">Room</a>


            @auth
                <a href="{{ route('my-bookings') }}" style="color: var(--secondary-color);">History</a>
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit"
                        style="background:none; border:none; cursor:pointer; font-weight:500; font-size:16px; font-family:'Arial', sans-serif;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    @yield('content')

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>RexStay</h3>
                <p>Akomodasi RexStay untuk pelancong yang cerdas</p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: RexStay@gmail.com</p>
                <p>Phone: 0880 9765 2346</p>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
