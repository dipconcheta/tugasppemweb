<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::latest()->get();
        return view('admin.layanans.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_Layanan' => 'required|string|max:100',
            'Harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'is_active'    => 'required|boolean',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'Nama_Layanan.required' => 'Nama layanan wajib diisi.',
            'Nama_Layanan.max'      => 'Nama layanan maksimal 100 karakter.',
            'Harga.required'        => 'Harga layanan wajib diisi.',
            'Harga.numeric'         => 'Harga harus berupa angka.',
            'Harga.min'             => 'Harga tidak boleh kurang dari 0.',
            'is_active.required'    => 'Status layanan harus dipilih.',
            'gambar.image'          => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'          => 'Format gambar harus jpeg, png, atau jpg.',
            'gambar.max'            => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanans', 'public');
        }

        Layanan::create($data);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'Nama_Layanan' => 'required|string|max:100',
            'Harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'is_active'    => 'required|boolean',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'Nama_Layanan.required' => 'Nama layanan wajib diisi.',
            'Harga.required'        => 'Harga layanan wajib diisi.',
            'Harga.numeric'         => 'Harga harus berupa angka.',
            'is_active.required'    => 'Status layanan harus dipilih.',
            'gambar.image'          => 'File yang diunggah harus berupa gambar.',
            'gambar.max'            => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $layanan = Layanan::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($layanan->gambar) {
                Storage::disk('public')->delete($layanan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('layanans', 'public');
        }

        $layanan->update($data);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $layanan = Layanan::findOrFail($id);
        
        if ($layanan->gambar) {
            Storage::disk('public')->delete($layanan->gambar);
        }
        
        $layanan->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}