
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Profil Perusahaan | jelajah.id</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body { background: #f4f7fb; font-family: Arial, sans-serif; }
        .sidebar {
            width: 250px; min-height: 100vh; background: #082c5c;
            position: fixed; padding: 25px 18px; color: white;
        }
        .sidebar a {
            display: block; padding: 12px 15px; margin-bottom: 8px;
            border-radius: 8px; color: #dce9ff; text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #1769c2; color: white;
        }
        .main-content { margin-left: 250px; padding: 30px; }
        .content-card {
            background: white; padding: 25px; border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }
        .profile-image {
            width: 65px; height: 50px; object-fit: contain;
            border-radius: 6px; background: #f4f7fb;
        }
        @media(max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="fw-bold mb-4">jelajah.id</h4>
    <p class="text-white-50 small">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.layanan.index') }}">Kelola Layanan</a>
    <a href="{{ route('admin.artikel.index') }}">Kelola Artikel</a>
    <a href="{{ route('admin.profil.index') }}" class="active">Profil Perusahaan</a>
    <a href="{{ route('home') }}">Lihat Website</a>

    <hr>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger w-100">Logout</button>
    </form>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Profil Perusahaan</h3>
            <p class="text-muted mb-0">Manajemen informasi perusahaan jelajah.id</p>
        </div>

        <a href="{{ route('admin.profil.create') }}" class="btn btn-primary">
            + Tambah Profil
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="content-card">
        <h5 class="fw-bold mb-4">Informasi Profil Perusahaan</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Logo</th>
                        <th>Nama Perusahaan</th>
                        <th>Tagline</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($profil as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($item->logo)
                                <img src="{{ asset('storage/'.$item->logo) }}"
                                     class="profile-image" alt="Logo Perusahaan">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>{{ $item->nama_perusahaan }}</td>
                        <td>{{ $item->tagline ?? '-' }}</td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>{{ $item->telepon ?? '-' }}</td>

                        <td>
                            <a href="{{ route('admin.profil.edit', $item->id) }}"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('admin.profil.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus profil ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data profil perusahaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
