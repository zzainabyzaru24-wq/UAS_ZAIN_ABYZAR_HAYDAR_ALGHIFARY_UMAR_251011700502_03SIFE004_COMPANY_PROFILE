
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="display-5 fw-bold">Tentang jelajah.id</h1>
        <p class="lead">
            Mengenal komitmen kami dalam menghadirkan konektivitas digital.
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <img
                src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=900"
                alt="Teknologi dan kolaborasi"
                class="img-fluid rounded-4 shadow-sm"
            >
        </div>

        <div class="col-lg-6">
            <h2 class="section-title">Profil Perusahaan</h2>
            <p>
                jelajah.id merupakan konsep perusahaan penyedia layanan
                internet dan solusi jaringan untuk pelanggan rumah,
                pelaku bisnis, dan perusahaan.
            </p>

            <h5 class="fw-bold mt-4">Visi</h5>
            <p>
                Menjadi penyedia solusi jaringan yang andal dan mendukung
                perkembangan dunia digital.
            </p>

            <h5 class="fw-bold">Misi</h5>
            <ul>
                <li>Menyediakan solusi konektivitas sesuai kebutuhan.</li>
                <li>Mendukung produktivitas melalui teknologi jaringan.</li>
                <li>Mengutamakan kualitas layanan dan kepuasan pelanggan.</li>
            </ul>
        </div>
    </div>
</section>
@endsection
