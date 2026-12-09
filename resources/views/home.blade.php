
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark mb-3">
                    Internet & Teknologi Jaringan
                </span>

                <h1 class="display-4 fw-bold">
                    Terhubung Lebih Cepat, Jelajahi Tanpa Batas.
                </h1>

                <p class="lead mt-3">
                    jelajah.id menghadirkan solusi internet dan jaringan
                    untuk rumah, bisnis, dan perusahaan.
                </p>

                <a href="{{ route('layanan') }}"
                   class="btn btn-light btn-lg mt-3">
                    Jelajahi Layanan
                </a>
            </div>

            <div class="col-lg-5">
                <img
                    src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=900"
                    alt="Teknologi jaringan global"
                    class="img-fluid rounded-4 shadow"
                >
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Solusi Koneksi untuk Semua</h2>
        <p class="text-secondary">
            Mendukung kebutuhan digital dengan layanan jaringan yang tepat.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Internet Rumah</h5>
                <p class="text-secondary mb-0">
                    Koneksi untuk belajar, bekerja, dan hiburan keluarga.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Jaringan Bisnis</h5>
                <p class="text-secondary mb-0">
                    Mendukung operasional usaha dan produktivitas kantor.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Infrastruktur Jaringan</h5>
                <p class="text-secondary mb-0">
                    Solusi konektivitas untuk berbagai kebutuhan perusahaan.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
