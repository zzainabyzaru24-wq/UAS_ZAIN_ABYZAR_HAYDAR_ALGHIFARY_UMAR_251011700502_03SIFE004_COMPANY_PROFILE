
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil | jelajah.id</title>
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
        .logo-preview {
            width: 100px; height: 80px; object-fit: contain;
            background: #f4f7fb; border-radius: 8px; padding: 5px;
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
    <div class="mb-4">
        <h3 class="fw-bold">Edit Profil Perusahaan</h3>
        <p class="text-muted">Perbarui informasi perusahaan jelajah.id</p>
    </div>

    <div class="content-card">
        <form action="{{ route('admin.profil.update', $profil->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan"
                       class="form-control"
                       value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                       required>
                @error('nama_perusahaan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" class="form-control"
                       value="{{ old('tagline', $profil->tagline) }}">
                @error('tagline')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Perusahaan *</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4" required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control"
                       value="{{ old('alamat', $profil->alamat) }}">
                @error('alamat')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $profil->email) }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                           value="{{ old('telepon', $profil->telepon) }}">
                    @error('telepon')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Website</label>
                <input type="text" name="website" class="form-control"
                       value="{{ old('website', $profil->website) }}">
                @error('website')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Logo Perusahaan</label>

                @if($profil->logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$profil->logo) }}"
                             class="logo-preview" alt="Logo Perusahaan">
                    </div>
                @endif

                <input type="file" name="logo" class="form-control"
                       accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti logo.</small>
                @error('logo')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Visi</label>
                <textarea name="visi" class="form-control"
                          rows="3">{{ old('visi', $profil->visi) }}</textarea>
                @error('visi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Misi</label>
                <textarea name="misi" class="form-control"
                          rows="3">{{ old('misi', $profil->misi) }}</textarea>
                @error('misi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.profil.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
