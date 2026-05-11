<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarberController extends Controller
{
    public function index()
    {
        $barbers = Barber::latest()->get();
        return view('admin.barbers.index', compact('barbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama'          => 'required|string|max:100',
            'Jenis_Kelamin' => 'required|in:Laki-laki,Perempuan',
            'No_Hp'         => 'required|string|max:15',
            'is_active'     => 'required|boolean',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'Nama.required'          => 'Nama lengkap barber wajib diisi.',
            'Nama.max'               => 'Nama barber maksimal 100 karakter.',
            'Jenis_Kelamin.required' => 'Silakan pilih jenis kelamin.',
            'Jenis_Kelamin.in'       => 'Pilihan jenis kelamin tidak valid.',
            'No_Hp.required'         => 'Nomor HP wajib diisi.',
            'No_Hp.max'              => 'Nomor HP maksimal 15 angka.',
            'is_active.required'     => 'Status aktif/nonaktif harus dipilih.',
            'foto.image'             => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'             => 'Format foto harus jpeg, png, atau jpg.',
            'foto.max'               => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barbers', 'public');
        }

        Barber::create($data);

        return back()->with('success', 'Barber berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'Nama'          => 'required|string|max:100',
            'Jenis_Kelamin' => 'required|in:Laki-laki,Perempuan',
            'No_Hp'         => 'required|string|max:15',
            'is_active'     => 'required|boolean',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'Nama.required'          => 'Nama lengkap barber wajib diisi.',
            'Jenis_Kelamin.required' => 'Jenis kelamin harus dipilih.',
            'No_Hp.required'         => 'Nomor HP tidak boleh kosong.',
            'foto.image'             => 'Pastikan file yang dipilih adalah gambar.',
            'foto.max'               => 'Ukuran foto tidak boleh lebih dari 2MB.',
        ]);

        $barber = Barber::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($barber->foto) {
                Storage::disk('public')->delete($barber->foto);
            }
            $data['foto'] = $request->file('foto')->store('barbers', 'public');
        }

        $barber->update($data);

        return back()->with('success', 'Data barber berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $barber = Barber::findOrFail($id);
        
        if ($barber->foto) {
            Storage::disk('public')->delete($barber->foto);
        }
        
        $barber->delete();
        return back()->with('success', 'Barber berhasil dihapus.');
    }
}