@extends('layouts.customer')

@section('title', 'Beranda — BarberDip')

@section('content')

{{-- ======================== HERO ======================== --}}
<section class="relative overflow-hidden flex items-center" style="min-height:550px;">
    {{-- Background Image dengan Overlay --}}
    <div class="absolute inset-0 z-0">
        {{-- Ganti URL image ini dengan foto interior barbershop-mu yang paling keren --}}
        <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop" 
             class="w-full h-full object-cover opacity-40" alt="Background">
        <div class="absolute inset-0" 
             style="background: linear-gradient(to right, #0A0A0A 20%, transparent 60%), 
                    linear-gradient(to top, #0A0A0A 10%, transparent 40%);">
        </div>
    </div>

    {{-- Decorative Elements (Glow effect) --}}
    <div class="absolute top-0 right-0 w-1/2 h-full opacity-20 pointer-events-none"
         style="background: radial-gradient(circle at 70% 30%, #C9A84C 0%, transparent 70%);">
    </div>

    <div class="relative z-10 w-full pt-12 pb-8 px-6">
        <div class="max-w-xl">
           

            <h1 class="font-display leading-none animate-fade-in-up stagger-2">
                <span class="text-white text-5xl md:text-6xl font-black block tracking-tight">POTONGAN</span>
                <span class="text-white text-5xl md:text-6xl font-black block tracking-tight">RAMBUT</span>
                <div class="flex items-center gap-4">
                    <span class="text-gold text-5xl md:text-6xl font-black italic block">SEMPURNA</span>
                    <div class="hidden md:block h-px flex-1 bg-gradient-to-right from-gold/50 to-transparent"></div>
                </div>
            </h1>

            <p class="text-gray-400 text-sm md:text-base mt-6 leading-relaxed max-w-sm animate-fade-in-up stagger-3">
                Bukan sekadar pangkas biasa. Kami menghadirkan ritual perawatan pria modern dengan sentuhan klasik yang terkurasi.
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-6 animate-fade-in-up stagger-4">
                <a href="#" class="btn-gold group relative inline-flex items-center gap-3 px-8 py-4 rounded-full text-xs uppercase tracking-widest overflow-hidden">
                    <span class="relative z-10">Booking Sekarang</span>
                    <svg class="w-4 h-4 relative z-10 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                
                {{-- Info Ringkas --}}
                <div class="flex items-center gap-3 border-l border-gray-800 pl-6">
                    <div class="text-left">
                        <p class="text-white font-bold text-xs">Buka Hari Ini</p>
                        <p class="text-gray-500 text-[10px]">09:00 — 21:00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- ======================== LAYANAN ======================== --}}
<section class="px-6 py-4">
    <div class="flex items-center justify-between mb-5">
        <h2 class="font-display text-xl font-bold text-white">Layanan Kami</h2>
        <a href="#" class="text-xs font-bold tracking-wider uppercase text-gold hover:underline">Lihat semua</a>
    </div>

    @forelse($layanans->take(3) as $layanan)
        <div class="flex items-center gap-4 p-4 rounded-2xl mb-3"
             style="background:#141414;border:1px solid #2A2A2A;">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0"
                 style="background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);">
                <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-bold truncate">{{ $layanan->Nama_Layanan }}</p>
                <p class="text-gray-500 text-xs mt-0.5">{{ $layanan->deskripsi ?? 'Layanan profesional' }}</p>
            </div>
            <p class="text-gold text-sm font-bold shrink-0">
                Rp {{ number_format($layanan->Harga, 0, ',', '.') }}
            </p>
        </div>
    @empty
        {{-- Placeholder saat database belum diisi --}}
        @foreach(['Haircut Classic' => 35000, 'Fade & Taper' => 45000, 'Beard Trim' => 25000, 'Hair & Beard' => 55000] as $name => $price)
            <div class="flex items-center gap-4 p-4 rounded-2xl mb-3"
                 style="background:#141414;border:1px solid #2A2A2A;">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0"
                     style="background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);">
                    <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-bold">{{ $name }}</p>
                    <p class="text-gray-600 text-xs mt-0.5">Layanan profesional</p>
                </div>
                <a href="#" class="btn-gold px-4 py-2 rounded-xl text-xs uppercase tracking-wider shrink-0">
                    Book
                </a>
            </div>
        @endforeach
    @endforelse
</section>

{{-- ======================== BOOKING TERAKHIR ======================== --}}
@if($lastBooking)
<section class="px-6 py-4">
    <h2 class="font-display text-xl font-bold text-white mb-4">Booking Terakhir</h2>
    <div class="p-5 rounded-2xl" style="background:#141414;border:1px solid #2A2A2A;">
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-white font-bold text-sm">{{ $lastBooking->layanan->Nama_Layanan ?? '-' }}</p>
                <p class="text-gray-500 text-xs mt-1">dengan {{ $lastBooking->barber->Nama ?? '-' }}</p>
            </div>
            @php
                $statusColor = match($lastBooking->Status) {
                    'pending'   => 'bg-yellow-900/40 text-yellow-400 border-yellow-800/50',
                    'confirmed' => 'bg-blue-900/40 text-blue-400 border-blue-800/50',
                    'completed' => 'bg-green-900/40 text-green-400 border-green-800/50',
                    default     => 'bg-red-900/40 text-red-400 border-red-800/50',
                };
            @endphp
            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusColor }}">
                {{ ucfirst($lastBooking->Status) }}
            </span>
        </div>
        <div class="flex items-center gap-4 text-xs text-gray-500">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ \Carbon\Carbon::parse($lastBooking->Tgl_Booking)->isoFormat('D MMM YYYY') }}
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ \Carbon\Carbon::parse($lastBooking->Jam_Booking)->format('H:i') }} WIB
            </span>
        </div>
    </div>
</section>
@endif

{{-- ======================== CTA ======================== --}}
<section class="px-6 py-6 mb-4">
    <div class="p-6 rounded-2xl text-center"
         style="background:linear-gradient(135deg,#1c1400,#241a00);border:1px solid rgba(201,168,76,0.3);">
        <p class="text-xs tracking-[0.3em] text-gold uppercase font-bold mb-2">Siap tampil percaya diri?</p>
        <h3 class="font-display text-xl font-bold text-white mb-4">
            Booking Sekarang &<br>Rasakan Perbedaannya
        </h3>
        <a href="#" class="btn-gold inline-block px-8 py-3 rounded-full text-xs uppercase tracking-widest">
            Mulai Booking
        </a>
    </div>
</section>

@endsection
