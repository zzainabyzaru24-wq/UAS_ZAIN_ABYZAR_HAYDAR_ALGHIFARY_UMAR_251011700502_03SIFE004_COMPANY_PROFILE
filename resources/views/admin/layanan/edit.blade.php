
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Layanan | jelajah.id</title>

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

        .preview {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Layanan</h3>
        <p class="text-muted">
            Perbarui informasi layanan jelajah.id
        </p>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.layanan.update', $layanan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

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
                       value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Kategori
                </label>
                <select name="kategori" class="form-select" required>
                    @foreach(['Internet Rumah', 'Gaming', 'Bisnis', 'Perusahaan', 'Dedicated Internet', 'Infrastruktur Jaringan'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori', $layanan->kategori) == $kategori)>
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
                       value="{{ old('kecepatan', $layanan->kecepatan) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Harga (Rp)
                </label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ old('harga', $layanan->harga) }}"
                       min="0"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Gambar Saat Ini
                </label>
                <div class="mb-2">
                    @if($layanan->gambar)
                        <img
                            src="{{ filter_var($layanan->gambar, FILTER_VALIDATE_URL) ? $layanan->gambar : asset('storage/'.$layanan->gambar) }}"
                            class="preview"
                            alt="Gambar layanan">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif
                </div>

                <label class="form-label fw-semibold">
                    Ganti Gambar (Opsional)
                </label>
                <input type="file"
                       name="gambar"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    JPG, PNG, WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Status
                </label>
                <select name="status" class="form-select" required>
                    <option value="Aktif"
                        @selected(old('status', $layanan->status) == 'Aktif')>
                        Aktif
                    </option>
                    <option value="Nonaktif"
                        @selected(old('status', $layanan->status) == 'Nonaktif')>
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
                       value="{{ old('jangkauan', $layanan->jangkauan) }}"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Update Layanan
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
