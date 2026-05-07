<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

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
        ]);

        Layanan::create($request->only('Nama_Layanan', 'Harga', 'deskripsi', 'is_active'));

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'Nama_Layanan' => 'required|string|max:100',
            'Harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'is_active'    => 'required|boolean',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($request->only('Nama_Layanan', 'Harga', 'deskripsi', 'is_active'));

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Layanan::findOrFail($id)->delete();
        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
