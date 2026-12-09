
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | jelajah.id</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #082c5c;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: #dce9ff;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1769c2;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #1769c2;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h4>jelajah.id</h4>

    <p class="text-white-50 small">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}" class="active">
        Dashboard
    </a>

    <a href="{{ route('admin.artikel.index') }}">
        Kelola Artikel
    </a>

    <a href="{{ route('admin.layanan.index') }}">
        Kelola Layanan
    </a>

    <a href="{{ route('admin.profil.index') }}">
        Profil Perusahaan
    </a>

    <a href="{{ route('admin.galeri.index') }}">
        Kelola Galeri
    </a>

    <hr class="border-light">

    <p class="text-white-50 small">LAPORAN</p>

    <a href="{{ route('admin.laporan.layanan') }}">
        Download Laporan PDF
    </a>

    <hr class="border-light">

    <a href="{{ route('layanan') }}">
        Lihat Layanan
    </a>

    <a href="{{ route('home') }}">
        Lihat Website
    </a>

    <form action="{{ route('admin.logout') }}" method="POST" class="mt-3">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>

</div>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1 fw-bold">Dashboard Admin</h5>
            <small class="text-muted">
                Selamat datang, {{ session('admin_name') }}
            </small>
        </div>

        <span class="badge bg-primary p-2">Administrator</span>
    </div>

    <h4 class="fw-bold mb-2">Ringkasan Dashboard</h4>

    <p class="text-muted mb-4">
        Informasi pengelolaan website Company Profile jelajah.id.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <p class="text-muted mb-2">Total Artikel</p>
                <div class="stat-number">{{ $totalArtikel }}</div>
                <small class="text-muted">Seluruh artikel perusahaan</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <p class="text-muted mb-2">Total Layanan</p>
                <div class="stat-number">{{ $totalLayanan }}</div>
                <small class="text-muted">Seluruh data layanan</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <p class="text-muted mb-2">Profil Perusahaan</p>
                <div class="stat-number">{{ $totalProfil }}</div>
                <small class="text-muted">Data profil perusahaan</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <p class="text-muted mb-2">Total Galeri</p>
                <div class="stat-number">{{ $totalGaleri }}</div>
                <small class="text-muted">Seluruh foto galeri</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <p class="text-muted mb-2">Layanan Aktif</p>
                <div class="stat-number">{{ $layananAktif }}</div>
                <small class="text-muted">Layanan yang tersedia</small>
            </div>
        </div>

    </div>

    <div class="content-card">

        <h5 class="fw-bold mb-4">Layanan Terbaru</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Kecepatan</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($layananTerbaru as $layanan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $layanan->nama_layanan }}</td>
                            <td>{{ $layanan->kategori }}</td>
                            <td>{{ $layanan->kecepatan }}</td>
                            <td>
                                Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $layanan->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <p class="text-center text-muted mt-4 small">
        © {{ date('Y') }} jelajah.id - Administrator
    </p>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
