<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'deskripsi',
        'alamat',
        'email',
        'telepon',
        'website',
        'logo',
        'visi',
        'misi',
    ];
}
