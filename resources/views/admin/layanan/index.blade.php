
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kelola Layanan | jelajah.id</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/bootstrap.min.css') }}">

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
            padding: 25px 18px;
            color: white;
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

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }

        .service-image {
            width: 65px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h4 class="fw-bold mb-4">jelajah.id</h4>

    <p class="text-white-50 small">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('admin.layanan.index') }}" class="active">
        Kelola Layanan
    </a>

    <a href="{{ route('home') }}">
        Lihat Website
    </a>

    <hr>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger w-100">
            Logout
        </button>
    </form>

</div>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Kelola Layanan</h3>
            <p class="text-muted mb-0">
                Manajemen data layanan jelajah.id
            </p>
        </div>

        <a href="{{ route('admin.layanan.create') }}"
           class="btn btn-primary">
            + Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="content-card">

        <h5 class="fw-bold mb-4">Daftar Seluruh Layanan</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Layanan</th>
                        <th>Kategori</th>
                        <th>Kecepatan</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($layanans as $layanan)

                        <tr>
                            <td>
                                {{ $layanans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($layanan->gambar)
                                    <img
                                        src="{{ filter_var($layanan->gambar, FILTER_VALIDATE_URL) ? $layanan->gambar : asset('storage/'.$layanan->gambar) }}"
                                        class="service-image"
                                        alt="Gambar layanan">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                {{ $layanan->nama_layanan }}
                            </td>

                            <td>
                                {{ $layanan->kategori }}
                            </td>

                            <td>
                                {{ $layanan->kecepatan }}
                            </td>

                            <td>
                                Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($layanan->status == 'Aktif')
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $layanan->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.layanan.edit', $layanan->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.layanan.destroy', $layanan->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Belum ada data layanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $layanans->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
