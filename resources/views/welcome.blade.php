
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

        .navbar {
            background: #082c5c;
        }

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #75d5ff !important;
        }

        .hero {
            background: linear-gradient(120deg, #082c5c, #087fe5);
            color: white;
            padding: 75px 0;
        }

        .section-title {
            color: #082c5c;
            font-weight: 700;
        }

        .service-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 20px rgba(8, 44, 92, .09);
        }

        .service-card img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        footer {
            background: #082c5c;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            jelajah.id<span class="text-info">.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false"
            aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tentang') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('layanan') }}">Layanan Jaringan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('kontak') }}">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="text-center py-4 mt-5">
    <div class="container">
        <h5 class="fw-bold">jelajah.id</h5>
        <p class="mb-1">Jelajahi Dunia dengan Koneksi Tanpa Batas.</p>
        <small>&copy; {{ date('Y') }} jelajah.id. Company Profile.</small>
    </div>
</footer>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
