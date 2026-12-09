<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminLaporanController extends Controller
{
    public function layanan()
    {
        $layanan = Layanan::orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('admin.laporan.layanan', compact('layanan'));

        return $pdf->download('laporan-layanan-jelajah.pdf');
    }
}
