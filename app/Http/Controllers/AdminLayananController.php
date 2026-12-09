<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLayananController extends Controller
{
    // Menampilkan semua layanan
    public function index()
    {
        $layanans = Layanan::latest()->paginate(10);

        return view('admin.layanan.index', compact('layanans'));
    }

    // Form tambah layanan
    public function create()
    {
        return view('admin.layanan.create');
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'kecepatan' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Nonaktif',
            'jangkauan' => 'required|string|max:255',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('layanan', 'public');

        Layanan::create($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    // Memperbarui layanan
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'kecepatan' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Nonaktif',
            'jangkauan' => 'required|string|max:255',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {

            // Hapus gambar lama jika tersimpan secara lokal
            if ($layanan->gambar &&
                !filter_var($layanan->gambar, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('layanan', 'public');
        }

        $layanan->update($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Menghapus layanan
    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar &&
            !filter_var($layanan->gambar, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($layanan->gambar);
        }

        $layanan->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }
}
