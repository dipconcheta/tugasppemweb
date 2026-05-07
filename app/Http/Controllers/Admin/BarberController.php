<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index()
    {
        $barbers = Barber::withCount('bookings')->latest()->get();
        return view('admin.barbers.index', compact('barbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama'          => 'required|string|max:100',
            'Jenis_Kelamin' => 'required|in:Laki-laki,Perempuan',
            'No_Hp'         => 'required|string|max:15',
            'is_active'     => 'required|boolean',
        ]);

        Barber::create($request->only('Nama', 'Jenis_Kelamin', 'No_Hp', 'is_active'));

        return back()->with('success', 'Barber berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'Nama'          => 'required|string|max:100',
            'Jenis_Kelamin' => 'required|in:Laki-laki,Perempuan',
            'No_Hp'         => 'required|string|max:15',
            'is_active'     => 'required|boolean',
        ]);

        $barber = Barber::findOrFail($id);
        $barber->update($request->only('Nama', 'Jenis_Kelamin', 'No_Hp', 'is_active'));

        return back()->with('success', 'Data barber berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Barber::findOrFail($id)->delete();
        return back()->with('success', 'Barber berhasil dihapus.');
    }

    
}
