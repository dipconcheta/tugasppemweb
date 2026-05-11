<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email tidak boleh kosong.',
            'email.email'       => 'Format email yang Anda masukkan tidak valid.',
            'password.required' => 'Password tidak boleh kosong.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'Nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => ['required', 'confirmed', Password::min(8)],
            'Jenis_Kelamin' => 'required|in:Laki-laki,Perempuan',
            'No_Hp'         => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
        ], [
            'Nama.required'          => 'Nama lengkap wajib diisi.',
            'Nama.max'               => 'Nama lengkap terlalu panjang (maksimal 100 karakter).',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'password.required'      => 'Password wajib diisi.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok dengan password utama.',
            'password.min'           => 'Password terlalu pendek (minimal 8 karakter).',
            'Jenis_Kelamin.required' => 'Silakan pilih jenis kelamin Anda.',
            'Jenis_Kelamin.in'       => 'Pilihan jenis kelamin tidak valid.',
            'No_Hp.required'         => 'Nomor HP wajib diisi agar kami bisa menghubungi Anda.',
            'No_Hp.max'              => 'Nomor HP maksimal 15 karakter.',
            'No_Hp.regex'            => 'Format nomor HP hanya boleh berisi angka, spasi, dan simbol (+ atau -).',
        ]);

        User::create([
            'Nama'          => $request->Nama,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'Jenis_Kelamin' => $request->Jenis_Kelamin,
            'No_Hp'         => $request->No_Hp,
            'role'          => 'customer',
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat! Silakan masuk untuk melanjutkan.')
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    private function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }
}