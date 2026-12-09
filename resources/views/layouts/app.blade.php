<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | jelajah.id</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f4f8fc;
            color: #172b4d;
        }

        .navbar, footer {
            background: #082c5c;
        }

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .hero {
            background: linear-gradient(120deg, #082c5c, #087fe5);
            color: white;
            padding: 65px 0;
        }

        .section-title {
            color: #082c5c;
            font-weight: bold;
        }

        .btn-login {
            border: 1px solid white;
            color: white;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: white;
            color: #082c5c;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold fs-4" href="/">
            jelajah.id
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/tentang">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/layanan">
                        Layanan Jaringan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/kontak">
                        Kontak
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a href="{{ url('/admin/login') }}"
                        class="btn btn-login">
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="text-white text-center py-4 mt-5">
    <h5>jelajah.id</h5>
    <p class="mb-0">
        Jelajahi Dunia dengan Koneksi Tanpa Batas.
    </p>
    <small>&copy; {{ date('Y') }} jelajah.id</small>
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>