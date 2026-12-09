
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Layanan | jelajah.id</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .main-content {
            max-width: 950px;
            margin: 40px auto;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Layanan</h3>
        <p class="text-muted">
            Tambahkan layanan baru jelajah.id
        </p>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.layanan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nama Layanan
                </label>
                <input type="text"
                       name="nama_layanan"
                       class="form-control"
                       value="{{ old('nama_layanan') }}"
                       placeholder="Contoh: Jelajah Fiber Home 100"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Kategori
                </label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach(['Internet Rumah', 'Gaming', 'Bisnis', 'Perusahaan', 'Dedicated Internet', 'Infrastruktur Jaringan'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori') == $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Kecepatan
                </label>
                <input type="text"
                       name="kecepatan"
                       class="form-control"
                       value="{{ old('kecepatan') }}"
                       placeholder="Contoh: 100 Mbps"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Harga (Rp)
                </label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ old('harga') }}"
                       min="0"
                       placeholder="Contoh: 400000"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Gambar Layanan
                </label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp"
                       required>
                <small class="text-muted">
                    Format JPG, PNG, WEBP. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Status
                </label>
                <select name="status" class="form-select" required>
                    <option value="Aktif"
                        @selected(old('status', 'Aktif') == 'Aktif')>
                        Aktif
                    </option>
                    <option value="Nonaktif"
                        @selected(old('status') == 'Nonaktif')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Jangkauan
                </label>
                <input type="text"
                       name="jangkauan"
                       class="form-control"
                       value="{{ old('jangkauan') }}"
                       placeholder="Contoh: Perumahan"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Layanan
                </button>

                <a href="{{ route('admin.layanan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
