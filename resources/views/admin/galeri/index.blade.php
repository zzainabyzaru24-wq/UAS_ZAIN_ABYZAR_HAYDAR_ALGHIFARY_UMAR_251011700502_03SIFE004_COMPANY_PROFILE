
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Galeri - Jelajah.id</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Kelola Galeri</h2>
            <p class="text-muted">Daftar foto galeri perusahaan</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            + Tambah Foto
        </a>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galeri as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($galeri->currentPage() - 1) * $galeri->perPage() }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     width="100" height="70"
                                     style="object-fit: cover;">
                            </td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->kategori ?? '-' }}</td>
                            <td>{{ $item->tanggal?->format('d-m-Y') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.galeri.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('admin.galeri.destroy', $item->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada foto galeri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $galeri->links() }}
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
