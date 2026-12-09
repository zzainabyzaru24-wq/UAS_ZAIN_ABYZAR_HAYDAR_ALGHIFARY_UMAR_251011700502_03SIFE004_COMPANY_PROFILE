
@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="hero">
    <div class="container">
        <h1 class="display-5 fw-bold">Hubungi jelajah.id</h1>
        <p class="lead">
            Kami siap membantu kebutuhan konektivitas Anda.
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Alamat</h5>
                <p class="text-secondary mb-0">
                    Jl. pesanggrahan, Pabuaran, Kab.Serang, Banten
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Telepon</h5>
                <p class="text-secondary mb-0">
                    +62-817-861-101
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold">Email</h5>
                <p class="text-secondary mb-0">
                    jelajah.id@gmail.com
                </p>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-4">
        Informasi kontak di atas merupakan placeholder.
        Ganti dengan informasi perusahaan yang sesuai.
    </div>
</section>
@endsection