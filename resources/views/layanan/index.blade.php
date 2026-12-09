
@extends('layouts.app')

@section('title', 'Layanan Jaringan')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="display-5 fw-bold">Layanan Jaringan jelajah.id</h1>
        <p class="lead">
            Temukan solusi konektivitas untuk kebutuhan Anda.
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="mb-4">
        <h2 class="section-title">Daftar Layanan</h2>
        <p class="text-secondary">
            Informasi paket internet dan solusi jaringan.
        </p>
        <span class="badge bg-primary">
            {{ $layanans->count() }} layanan tersedia
        </span>
    </div>

    <div class="row g-4">
        @forelse ($layanans as $layanan)
            <div class="col-md-6 col-lg-4">
                <div class="card service-card">
                    <img
                        src="{{ $layanan->gambar }}"
                        alt="{{ $layanan->nama_layanan }}"
                        loading="lazy"
                    >

                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-2">
                            {{ $layanan->kategori }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $layanan->nama_layanan }}
                        </h5>

                        <p class="text-secondary">
                            {{ $layanan->deskripsi }}
                        </p>

                        <h4 class="text-primary fw-bold">
                            Rp{{ number_format($layanan->harga, 0, ',', '.') }}
                            <small class="fs-6 text-secondary">/bulan</small>
                        </h4>

                        <hr>

                        <p>
                            <strong>Kecepatan:</strong>
                            {{ $layanan->kecepatan }}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            {{ $layanan->status }}
                        </p>

                        <p class="mb-0">
                            <strong>Jangkauan:</strong>
                            {{ $layanan->jangkauan }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada data layanan.
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
