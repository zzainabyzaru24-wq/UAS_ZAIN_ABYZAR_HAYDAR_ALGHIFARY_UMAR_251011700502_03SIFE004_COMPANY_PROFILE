<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_layanan' => 'Jelajah Fiber Home 20',
                'kategori' => 'Internet Rumah',
                'kecepatan' => '20 Mbps',
                'harga' => 150000,
                'deskripsi' => 'Internet fiber untuk browsing, belajar, dan kebutuhan sehari-hari.',
                'gambar' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Perumahan'
            ],
            [
                'nama_layanan' => 'Jelajah Fiber Home 50',
                'kategori' => 'Internet Rumah',
                'kecepatan' => '50 Mbps',
                'harga' => 250000,
                'deskripsi' => 'Koneksi stabil untuk streaming dan banyak perangkat.',
                'gambar' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Perumahan'
            ],
            [
                'nama_layanan' => 'Jelajah Fiber Home 100',
                'kategori' => 'Internet Rumah',
                'kecepatan' => '100 Mbps',
                'harga' => 400000,
                'deskripsi' => 'Internet berkecepatan tinggi untuk keluarga modern.',
                'gambar' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800',
                'status' => 'Aktif',
                'jangkauan' => 'Perumahan'
            ],
            [
                'nama_layanan' => 'Jelajah Gaming',
                'kategori' => 'Gaming',
                'kecepatan' => '150 Mbps',
                'harga' => 500000,
                'deskripsi' => 'Koneksi untuk gaming online dan aktivitas digital.',
                'gambar' => 'https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Perumahan'
            ],
            [
                'nama_layanan' => 'Jelajah UMKM',
                'kategori' => 'Bisnis',
                'kecepatan' => '50 Mbps',
                'harga' => 350000,
                'deskripsi' => 'Mendukung operasional toko dan usaha kecil.',
                'gambar' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Area Bisnis'
            ],
            [
                'nama_layanan' => 'Jelajah Business Pro',
                'kategori' => 'Bisnis',
                'kecepatan' => '100 Mbps',
                'harga' => 650000,
                'deskripsi' => 'Internet untuk kantor dan bisnis yang berkembang.',
                'gambar' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Area Bisnis'
            ],
            [
                'nama_layanan' => 'Jelajah Corporate',
                'kategori' => 'Perusahaan',
                'kecepatan' => '200 Mbps',
                'harga' => 1200000,
                'deskripsi' => 'Koneksi untuk mendukung aktivitas perusahaan.',
                'gambar' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Perkantoran'
            ],
            [
                'nama_layanan' => 'Jelajah Dedicated',
                'kategori' => 'Dedicated Internet',
                'kecepatan' => '300 Mbps',
                'harga' => 2000000,
                'deskripsi' => 'Layanan koneksi khusus untuk kebutuhan bisnis intensif.',
                'gambar' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Perkantoran'
            ],
            [
                'nama_layanan' => 'Jelajah Managed WiFi',
                'kategori' => 'Infrastruktur Jaringan',
                'kecepatan' => 'Sesuai kebutuhan',
                'harga' => 850000,
                'deskripsi' => 'Layanan pengelolaan jaringan WiFi untuk kantor.',
                'gambar' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Gedung dan kantor'
            ],
            [
                'nama_layanan' => 'Jelajah Network Enterprise',
                'kategori' => 'Infrastruktur Jaringan',
                'kecepatan' => '500 Mbps',
                'harga' => 3500000,
                'deskripsi' => 'Solusi jaringan untuk perusahaan dengan kebutuhan konektivitas besar.',
                'gambar' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=600',
                'status' => 'Aktif',
                'jangkauan' => 'Area Enterprise'
            ],
        ];

        foreach ($data as $item) {
            Layanan::updateOrCreate(
                ['nama_layanan' => $item['nama_layanan']],
                $item
            );
        }
    }
}
