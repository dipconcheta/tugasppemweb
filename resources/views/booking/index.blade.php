@extends('layouts.customer')
@section('title', 'Mulai Booking — BarberDip')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">
    <div class="mb-12 text-center">
        <h1 class="font-display text-4xl md:text-5xl font-bold mb-4">Mulai <span class="text-gold">Booking</span></h1>
        <p class="text-gray-400">Pilih barber favorit dan layanan yang Anda inginkan</p>
    </div>

    <form action="{{ route('booking.jadwal') }}" method="GET" id="bookingForm">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
             <div>
                <h2 class="text-xl font-bold mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-gold/10 text-gold flex items-center justify-center text-sm">1</span>
                    Pilih Layanan
                </h2>
                <div class="space-y-4">
                    @foreach($layanans as $l)
                    <label class="relative cursor-pointer block group">
                        <input type="radio" name="layanan_id" value="{{ $l->Id_Layanan }}" class="peer hidden"
                               {{ $selectedLayananId == $l->Id_Layanan ? 'checked' : '' }} required>
                        <div class="p-5 bg-dark-card border border-white/5 rounded-2xl transition-all peer-checked:border-gold peer-checked:bg-gold/5 group-hover:border-white/20 flex justify-between items-center">
                            <div>
                                <p class="font-bold text-white">{{ $l->Nama_Layanan }}</p>
                                <p class="text-sm text-gray-500">{{ $l->deskripsi }}</p>
                            </div>
                            <div class="text-gold font-bold">
                                Rp {{ number_format($l->Harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

          <div>
    <h2 class="text-xl font-bold mb-6 flex items-center gap-3">
        <span class="w-8 h-8 rounded-full bg-gold/10 text-gold flex items-center justify-center text-sm">2</span>
        Pilih Barber
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($barbers as $b)
        <label class="relative cursor-pointer group">
            <input type="radio" name="barber_id" value="{{ $b->Id_Barber }}" class="peer hidden" 
                   {{ $selectedBarberId == $b->Id_Barber ? 'checked' : '' }} required>
            <div class="p-4 bg-dark-card border border-white/5 rounded-2xl transition-all peer-checked:border-gold peer-checked:bg-gold/5 group-hover:border-white/20">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-dark-muted flex items-center justify-center text-gold font-bold overflow-hidden border border-white/10">
                        @if($b->foto)
                            <img src="{{ asset('storage/' . $b->foto) }}" alt="{{ $b->Nama }}" class="w-100 h-100 object-cover">
                        @else
                            {{ substr($b->Nama, 0, 1) }}
                        @endif
                    </div>
                    
                    <div>
                        <p class="font-bold text-white">{{ $b->Nama }}</p>
                        <p class="text-xs text-gray-500">{{ $b->Jenis_Kelamin }}</p>
                    </div>
                </div>
            </div>
        </label>
        @endforeach
    </div>
</div>

        </div>

        <div class="mt-16 flex flex-col items-center gap-4">
            <button type="submit" id="btnNext" 
                    class="px-12 py-4 bg-gold text-dark font-bold rounded-full hover:scale-105 transition-transform disabled:opacity-30 disabled:pointer-events-none shadow-xl shadow-gold/20">
                Lanjut ke Pilih Jadwal
            </button>
            <p id="hintText" class="text-gray-500 text-sm">Silakan pilih barber dan layanan terlebih dahulu</p>
        </div>
    </form>
</div>

<script>
    const form = document.getElementById('bookingForm');
    const btn = document.getElementById('btnNext');
    const hint = document.getElementById('hintText');

    function checkForm() {
        const barberSelected = form.querySelector('input[name="barber_id"]:checked');
        const layananSelected = form.querySelector('input[name="layanan_id"]:checked');
        
        if(barberSelected && layananSelected) {
            btn.disabled = false;
            hint.classList.add('hidden');
        } else {
            btn.disabled = true;
            hint.classList.remove('hidden');
        }
    }

    form.addEventListener('change', checkForm);
    window.addEventListener('DOMContentLoaded', checkForm);
</script>
@endsection