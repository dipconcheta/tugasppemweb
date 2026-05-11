@extends('layouts.app')
@section('title', 'Daftar — BarberDip')
@section('content')

<div class="min-h-screen flex flex-col" style="background: linear-gradient(160deg, #0A0A0A 0%, #111008 50%, #0A0A0A 100%);">
    <div class="flex-1 flex flex-col items-center justify-center px-6 py-10">

        <div class="mb-8 text-center animate-fade-in-up stagger-1">
            <h1 class="font-display text-3xl font-black tracking-widest text-gold">BARBERDIP</h1>
            <p class="text-gray-600 text-xs tracking-[0.3em] uppercase mt-1">Premium Barbershop</p>
        </div>

        <div class="w-full max-w-2xl animate-fade-in-up stagger-2" style="background:#111; border:1px solid #222; border-radius:1.25rem; padding:2.5rem;">

            <div class="text-center mb-8">
                <h2 class="font-display text-2xl font-bold text-white mb-1">Buat Akun</h2>
                <p class="text-gray-500 text-sm">Bergabung dengan BarberDip</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Nama Lengkap</label>
                        <input
                            type="text"
                            name="Nama"
                            value="{{ old('Nama') }}"
                            placeholder="Nama lengkap Anda"
                            class="input-dark w-full px-4 py-3 rounded-xl text-sm @error('Nama') border-red-500 @enderror" >
                        @error('Nama')
                            <p class="text-red-500 text-[10px] mt-1 italic">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            class="input-dark w-full px-4 py-3 rounded-xl text-sm @error('email') border-red-500 @enderror" >
                        @error('email')
                            <p class="text-red-500 text-[10px] mt-1 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Nomor HP</label>
                        <input
                            type="tel"
                            name="No_Hp"
                            value="{{ old('No_Hp') }}"
                            placeholder="08xxxxxxxxxx"
                            class="input-dark w-full px-4 py-3 rounded-xl text-sm @error('No_Hp') border-red-500 @enderror"  >
                        @error('No_Hp')
                            <p class="text-red-500 text-[10px] mt-1 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Jenis Kelamin</label>
                        <select
                            name="Jenis_Kelamin"
                            class="input-dark w-full px-4 py-3 rounded-xl text-sm appearance-none cursor-pointer @error('Jenis_Kelamin') border-red-500 @enderror" >
                            <option value="" disabled {{ old('Jenis_Kelamin') ? '' : 'selected' }}>Pilih jenis kelamin</option>
                            <option value="Laki-laki" {{ old('Jenis_Kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('Jenis_Kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('Jenis_Kelamin')
                            <p class="text-red-500 text-[10px] mt-1 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Password</label>
                        <div class="relative">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Min. 8 karakter"
                                class="input-dark w-full px-4 py-3 pr-11 rounded-xl text-sm @error('password') border-red-500 @enderror"
                            >
                            <button type="button" onclick="togglePass('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-[10px] mt-1 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Ulangi password"
                                class="input-dark w-full px-4 py-3 pr-11 rounded-xl text-sm" >
                            <button type="button" onclick="togglePass('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-gold w-full py-3.5 rounded-xl text-sm uppercase tracking-widest mt-8">
                    Buat Akun
                </button>
            </form>

            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-dark-border" style="background: #222;"></div>
                <span class="text-gray-600 text-xs">atau</span>
                <div class="flex-1 h-px bg-dark-border" style="background: #222;"></div>
            </div>

            <p class="text-center text-sm text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-gold font-bold hover:text-gold-light ml-1">Masuk</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePass(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection