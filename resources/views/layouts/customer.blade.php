<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BarberDip')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: { DEFAULT: '#C9A84C', light: '#E8C96A', dark: '#A8872E' },
                        dark: { DEFAULT: '#0A0A0A', card: '#141414', border: '#2A2A2A', muted: '#1E1E1E' },
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body: ['"Lato"', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0A0A0A; color: #E5E5E5; font-family: 'Lato', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .btn-gold { background:#C9A84C; color:#0A0A0A; font-weight:700; letter-spacing:0.08em; transition: all 0.2s; }
        .btn-gold:hover { background:#E8C96A; transform:translateY(-1px); }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease forwards; }
        .stagger-1 { animation-delay:0.1s; opacity:0; }
        .stagger-2 { animation-delay:0.2s; opacity:0; }
        .stagger-3 { animation-delay:0.3s; opacity:0; }
        .stagger-4 { animation-delay:0.4s; opacity:0; }
        
        #menu-drawer::-webkit-scrollbar { width: 4px; }
        #menu-drawer::-webkit-scrollbar-thumb { background: #2A2A2A; border-radius: 10px; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-dark">
   <div class="min-h-screen flex flex-col">
        
 <header class="sticky top-0 z-30 flex items-center justify-between px-6 py-4 bg-dark/80 backdrop-blur-md border-b border-white/5">

    <div class="flex flex-col leading-tight">
        <p class="font-display text-lg font-bold tracking-widest text-gold uppercase">
            BARBERDIP
        </p>
        <p class="text-gray-500 text-xs">
            {{ auth()->user()->Nama ?? 'Pelanggan' }}
        </p>
    </div>

    <nav class="hidden md:flex items-center gap-2 absolute left-1/2 -translate-x-1/2">
    <a href="{{ route('home') }}" 
       class="flex items-center gap-2 px-4 py-2 rounded-xl transition-all {{ request()->routeIs('home') ? 'text-gold bg-gold/10 font-bold' : 'text-gray-400 hover:text-gold hover:bg-dark-muted' }}">
        <span>Beranda</span>
    </a>

    <a href="{{ route('layanan.index') }}" 
       class="flex items-center gap-2 px-4 py-2 rounded-xl transition-all {{ request()->routeIs('layanan*') ? 'text-gold bg-gold/10 font-bold' : 'text-gray-400 hover:text-gold hover:bg-dark-muted' }}">
        <span>Layanan</span>
    </a>

    <a href="{{ route('barber.index') }}" 
       class="flex items-center gap-2 px-4 py-2 rounded-xl transition-all {{ request()->routeIs('barber*') ? 'text-gold bg-gold/10 font-bold' : 'text-gray-400 hover:text-gold hover:bg-dark-muted' }}">
        <span>Barber</span>
    </a>

    <a href="{{ route('booking.riwayat') }}" 
       class="flex items-center gap-2 px-4 py-2 rounded-xl transition-all {{ request()->routeIs('bookings*') ? 'text-gold bg-gold/10 font-bold' : 'text-gray-400 hover:text-gold hover:bg-dark-muted' }}">
        <span>Booking Saya</span>
    </a>
</nav>

    <div class="flex items-center gap-4">
        <div class="w-9 h-9 rounded-full bg-dark-muted border border-dark-border flex items-center justify-center">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-bold">
                Keluar
            </button>
        </form>
    </div>
</header>
        <main class="flex-1">
            @if(session('success'))
                <div class="fixed top-20 right-4 z-50 bg-green-900/90 border border-green-700 text-green-200 px-6 py-3 rounded-2xl shadow-2xl backdrop-blur-md animate-fade-in-up" id="flash-msg">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="py-8 px-6 border-t border-white/5 bg-dark-card/30">
           <div class="flex flex-col items-center justify-center gap-4 text-center">
                <p class="text-gray-600 text-[10px] uppercase tracking-widest">
                    © {{ date('Y') }} BarberDip. All Rights Reserved.
                </p>

            </div>
        </footer>
    </div>

    <script>
        const overlay = document.getElementById('menu-overlay');
        const menuBtn = document.getElementById('menu-btn');
        
        setTimeout(() => {
            const msg = document.getElementById('flash-msg');
            if (msg) {
                msg.style.opacity = '0';
                msg.style.transition = 'opacity 0.5s';
                setTimeout(() => msg.remove(), 500);
            }
        }, 3000);
    </script>
    @stack('scripts')
</body>
</html>