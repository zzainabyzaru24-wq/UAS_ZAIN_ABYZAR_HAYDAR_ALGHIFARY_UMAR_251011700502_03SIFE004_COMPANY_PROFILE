<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalArtikel = Artikel::count();
        $totalLayanan = Layanan::count();
        $totalProfil = ProfilPerusahaan::count();
        $totalGaleri = Galeri::count();

        $layananAktif = Layanan::where('status', 'Aktif')->count();

        $layananTerbaru = Layanan::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalArtikel',
            'totalLayanan',
            'totalProfil',
            'totalGaleri',
            'layananAktif',
            'layananTerbaru'
        ));
    }
}
