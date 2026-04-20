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
        .text-gold { color: #C9A84C; }
        .bg-gold { background-color: #C9A84C; }
        .border-gold { border-color: #C9A84C; }
        .btn-gold { background:#C9A84C; color:#0A0A0A; font-weight:700; letter-spacing:0.08em; transition: background 0.2s, transform 0.1s; }
        .btn-gold:hover { background:#E8C96A; transform:translateY(-1px); }
        .card-dark { background:#141414; border:1px solid #2A2A2A; }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease forwards; }
        .stagger-1 { animation-delay:0.1s; opacity:0; }
        .stagger-2 { animation-delay:0.2s; opacity:0; }
        .stagger-3 { animation-delay:0.3s; opacity:0; }
        .stagger-4 { animation-delay:0.4s; opacity:0; }
        .stagger-5 { animation-delay:0.5s; opacity:0; }
        .stagger-6 { animation-delay:0.6s; opacity:0; }
        .hero-overlay { background: linear-gradient(to bottom, rgba(10,10,10,0.3) 0%, rgba(10,10,10,0.7) 60%, #0A0A0A 100%); }
        /* Bottom nav active */
        .nav-active { color: #C9A84C !important; }
        .nav-active svg { stroke: #C9A84C !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

    {{-- Top Navbar --}}
    <header class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-5 py-4" style="background: linear-gradient(to bottom, rgba(10,10,10,0.95), transparent);">
        <button class="text-gray-300 hover:text-white" id="menu-btn">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <span class="font-display text-lg font-bold tracking-widest text-gold">BARBERDIP</span>

        <div class="w-9 h-9 rounded-full bg-dark-muted border border-dark-border flex items-center justify-center overflow-hidden">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
    </header>

    {{-- Slide Menu --}}
    <div id="slide-menu" style="position:fixed;inset:0;z-index:9999;display:none;">
        {{-- Overlay --}}
        <div id="menu-overlay" onclick="closeMenu()"
             style="position:absolute;inset:0;background:rgba(0,0,0,0.7);"></div>

        {{-- Drawer --}}
        <div id="menu-drawer"
             style="position:absolute;left:0;top:0;bottom:0;width:280px;background:#141414;border-right:1px solid #2A2A2A;display:flex;flex-direction:column;transform:translateX(-100%);transition:transform 0.3s ease;z-index:10000;">

            {{-- Header --}}
            <div style="padding:24px 20px 20px;border-bottom:1px solid #2A2A2A;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <p style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;letter-spacing:0.15em;color:#C9A84C;">BARBERDIP</p>
                    <p style="color:#666;font-size:13px;margin-top:4px;">{{ auth()->user()->Nama ?? 'Pelanggan' }}</p>
                </div>
                <button onclick="closeMenu()" style="color:#555;padding:4px;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#555'">
                    <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Nav Items --}}
            <nav style="flex:1;padding:16px 12px;overflow-y:auto;">
                <a href="{{ route('home') }}"
                   style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;color:#ccc;text-decoration:none;margin-bottom:4px;transition:background 0.2s,color 0.2s;"
                   onmouseover="this.style.background='#1E1E1E';this.style.color='#C9A84C'"
                   onmouseout="this.style.background='transparent';this.style.color='#ccc'">
                    <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span style="font-size:14px;font-weight:600;">Beranda</span>
                </a>
                <a href="#"
                   style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;color:#ccc;text-decoration:none;margin-bottom:4px;transition:background 0.2s,color 0.2s;"
                   onmouseover="this.style.background='#1E1E1E';this.style.color='#C9A84C'"
                   onmouseout="this.style.background='transparent';this.style.color='#ccc'">
                    <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span style="font-size:14px;font-weight:600;">Layanan</span>
                </a>
                <a href="#"
                   style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;color:#ccc;text-decoration:none;margin-bottom:4px;transition:background 0.2s,color 0.2s;"
                   onmouseover="this.style.background='#1E1E1E';this.style.color='#C9A84C'"
                   onmouseout="this.style.background='transparent';this.style.color='#ccc'">
                    <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span style="font-size:14px;font-weight:600;">Barber</span>
                </a>
                <a href="#"
                   style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;color:#ccc;text-decoration:none;margin-bottom:4px;transition:background 0.2s,color 0.2s;"
                   onmouseover="this.style.background='#1E1E1E';this.style.color='#C9A84C'"
                   onmouseout="this.style.background='transparent';this.style.color='#ccc'">
                    <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span style="font-size:14px;font-weight:600;">Booking Saya</span>
                </a>
            </nav>

            {{-- Logout --}}
            <div style="padding:16px;border-top:1px solid #2A2A2A;">
                {{-- Info user --}}
                <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;margin-bottom:8px;background:#1a1a1a;border-radius:10px;border:1px solid #2A2A2A;">
                    <div style="width:36px;height:36px;border-radius:50%;background:#222;border:1px solid #333;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:18px;height:18px;color:#666;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div style="min-width:0;">
                        <p style="color:#E5E5E5;font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->Nama ?? '' }}</p>
                        <p style="color:#555;font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            style="width:100%;display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:10px;color:#f87171;background:transparent;border:none;cursor:pointer;font-size:14px;font-weight:600;transition:background 0.2s;"
                            onmouseover="this.style.background='rgba(127,29,29,0.3)'"
                            onmouseout="this.style.background='transparent'">
                        <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Page Content --}}
    <main>
        @if(session('success'))
            <div class="fixed top-20 left-4 right-4 z-40 bg-green-900/80 border border-green-700 text-green-300 px-4 py-3 rounded-xl text-sm backdrop-blur-sm animate-fade-in-up" id="flash-msg">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

   {{-- ======================== FOOTER ======================== --}}
<footer class="mt-12 pt-12 pb-8 border-t border-white/5" style="background: #080808;">
    <div class="px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            {{-- Brand Section --}}
            <div class="space-y-4">
                <div>
                    <h2 class="font-display text-2xl font-black tracking-widest text-gold">BARBERDIP</h2>
                    <p class="text-gray-600 text-[10px] tracking-[0.3em] uppercase mt-1">Premium Barbershop</p>
                </div>
                <p class="text-gray-500 text-sm leading-relaxed max-w-xs">
                    Menghadirkan standar baru dalam perawatan pria. Keahlian klasik dipadukan dengan kenyamanan modern.
                </p>
               
            </div>

            {{-- Jam Operasional --}}
            <div class="space-y-4">
                <h3 class="text-white font-bold text-sm uppercase tracking-widest">Jam Operasional</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex justify-between text-gray-500">
                        <span>Senin — Jumat</span>
                        <span class="text-gray-300">09:00 - 21:00</span>
                    </li>
                    <li class="flex justify-between text-gray-500">
                        <span>Sabtu — Minggu</span>
                        <span class="text-gray-300">10:00 - 22:00</span>
                    </li>
                </ul>
                <div class="pt-4">
                    <p class="text-gray-600 text-xs italic">*Tutup pada hari libur nasional</p>
                </div>
            </div>

            {{-- Lokasi --}}
            <div class="space-y-4">
                <h3 class="text-white font-bold text-sm uppercase tracking-widest">Kontak & Lokasi</h3>
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Jl. Kemang Raya No. 123, Jakarta Selatan</p>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <p class="text-gray-500 text-sm">+62 812 7350 7037</p>
                </div>
            </div>

        </div>

        {{-- Garis Pembatas Bawah --}}
        <div class="mt-12 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-600 text-[10px] uppercase tracking-widest">
                © {{ date('Y') }} BarberDip. All Rights Reserved.
            </p>
            <div class="flex gap-6 text-[10px] uppercase tracking-widest font-bold">
                <a href="#" class="text-gray-600 hover:text-gold transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="text-gray-600 hover:text-gold transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
    
    
</footer>
    <script>
        const menuBtn  = document.getElementById('menu-btn');
        const slideMenu = document.getElementById('slide-menu');
        const drawer   = document.getElementById('menu-drawer');

        function openMenu() {
            slideMenu.style.display = 'block';
            document.body.style.overflow = 'hidden';
            // Trigger reflow sebelum animasi
            drawer.getBoundingClientRect();
            drawer.style.transform = 'translateX(0)';
        }

        function closeMenu() {
            drawer.style.transform = 'translateX(-100%)';
            document.body.style.overflow = '';
            setTimeout(() => {
                slideMenu.style.display = 'none';
            }, 300);
        }

        menuBtn.addEventListener('click', openMenu);

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });

        // Auto-hide flash message
        setTimeout(() => {
            const msg = document.getElementById('flash-msg');
            if (msg) { msg.style.opacity = '0'; msg.style.transition = 'opacity 0.5s'; setTimeout(() => msg.remove(), 500); }
        }, 3000);
    </script>
    @stack('scripts')
</body>
</html>
