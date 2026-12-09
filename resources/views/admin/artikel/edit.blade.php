
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Artikel | jelajah.id</title>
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
    <h3 class="fw-bold mb-1">Edit Artikel</h3>
    <p class="text-muted mb-4">Perbarui informasi artikel perusahaan.</p>

    <div class="content-card">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.artikel.update', $artikel->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ old('judul', $artikel->judul) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="{{ old('kategori', $artikel->kategori) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan Artikel</label>
                <textarea name="ringkasan" class="form-control"
                          rows="3" required>{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi" class="form-control"
                          rows="7" required>{{ old('isi', $artikel->isi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>
                @if($artikel->gambar)
                    <img src="{{ asset('storage/'.$artikel->gambar) }}"
                         width="150" class="rounded mb-2">
                @else
                    <p class="text-muted">Belum ada gambar.</p>
                @endif
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control"
                       value="{{ old('penulis', $artikel->penulis) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Draft" {{ $artikel->status == 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Publikasi" {{ $artikel->status == 'Publikasi' ? 'selected' : '' }}>Publikasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Publikasi</label>
                <input type="date" name="tanggal_publikasi" class="form-control"
                       value="{{ old('tanggal_publikasi', optional($artikel->tanggal_publikasi)->format('Y-m-d')) }}">
            </div>

            <button type="submit" class="btn btn-primary">Update Artikel</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
