
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Artikel | jelajah.id</title>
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
        .article-image {
            width: 65px; height: 50px; object-fit: cover; border-radius: 6px;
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
    <a href="{{ route('admin.artikel.index') }}" class="active">Kelola Artikel</a>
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
            <h3 class="fw-bold">Kelola Artikel</h3>
            <p class="text-muted mb-0">Manajemen artikel dan berita jelajah.id</p>
        </div>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">Periksa kembali data yang dimasukkan.</div>
    @endif

    <div class="content-card">
        <h5 class="fw-bold mb-4">Daftar Seluruh Artikel</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikels as $artikel)
                    <tr>
                        <td>{{ $artikels->firstItem() + $loop->index }}</td>
                        <td>
                            @if($artikel->gambar)
                                <img src="{{ asset('storage/'.$artikel->gambar) }}" class="article-image">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>{{ $artikel->judul }}</td>
                        <td>{{ $artikel->kategori }}</td>
                        <td>{{ $artikel->penulis }}</td>
                        <td>
                            <span class="badge {{ $artikel->status == 'Publikasi' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $artikel->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada artikel.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $artikels->links('pagination::bootstrap-5') }}
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
