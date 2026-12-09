<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProfilPerusahaanController extends Controller
{
    public function index()
    {
        $profil = ProfilPerusahaan::latest()->get();

        return view('admin.profil.index', compact('profil'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('profil', 'public');
        }

        ProfilPerusahaan::create($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            if ($profil->logo) {
                Storage::disk('public')->delete($profil->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('profil', 'public');
        }

        $profil->update($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        if ($profil->logo) {
            Storage::disk('public')->delete($profil->logo);
        }

        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
