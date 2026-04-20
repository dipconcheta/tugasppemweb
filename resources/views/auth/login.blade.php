@extends('layouts.app')

@section('title', 'Login — BarberDip')

@section('content')
<div class="min-h-screen flex flex-col" style="background: linear-gradient(160deg, #0A0A0A 0%, #111008 50%, #0A0A0A 100%);">

    {{-- Decorative gold line top --}}
    <div class="h-0.5 w-full" style="background: linear-gradient(90deg, transparent, #C9A84C, transparent);"></div>

    {{-- Content --}}
    <div class="flex-1 flex flex-col items-center justify-center px-6 py-12">

        {{-- Logo --}}
        <div class="mb-10 text-center animate-fade-in-up stagger-1">
            <h1 class="font-display text-3xl font-black tracking-widest text-gold">BARBERDIP</h1>
            <p class="text-gray-600 text-xs tracking-[0.3em] uppercase mt-1">Premium Barbershop</p>
        </div>

        {{-- Card --}}
        <div class="w-full max-w-sm animate-fade-in-up stagger-2" style="background:#111; border:1px solid #222; border-radius:1.25rem; padding:2rem;">

            <h2 class="font-display text-2xl font-bold text-white mb-1 text-center">Masuk</h2>
            <p class="text-gray-500 text-sm mb-7 text-center">Selamat datang kembali</p>

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl text-sm text-red-400 border border-red-800/60" style="background:rgba(127,29,29,0.2);">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        class="input-dark w-full px-4 py-3 rounded-xl text-sm"
                        required
                    >
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            class="input-dark w-full px-4 py-3 pr-11 rounded-xl text-sm"
                            required
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gold">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-gray-600 bg-dark-muted accent-gold w-4 h-4">
                    <label for="remember" class="text-gray-400 text-sm">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-gold w-full py-3.5 rounded-xl text-sm uppercase tracking-widest mt-2">
                    Masuk
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-dark-border"></div>
                <span class="text-gray-600 text-xs">atau</span>
                <div class="flex-1 h-px bg-dark-border"></div>
            </div>

            {{-- Register link --}}
            <p class="text-center text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-gold font-bold hover:text-gold-light ml-1">Daftar sekarang</a>
            </p>
        </div>

        {{-- Bottom tagline --}}
        <p class="text-gray-700 text-xs text-center mt-8 animate-fade-in-up stagger-3">
            Lebih dari sekadar pangkas.
        </p>
    </div>

    {{-- Bottom gold line --}}
    <div class="h-0.5 w-full" style="background: linear-gradient(90deg, transparent, #C9A84C, transparent);"></div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
