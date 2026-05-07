@extends('layouts.customer')
@section('title','Pilih Layanan — BarberDip')
@section('content')
@php 
    // Mengambil barber_id dari URL jika user mulai dari pilih Barber dulu
    $bid = request('barber_id'); 
@endphp

<div class="fade-up" style="max-width:1100px;margin:0 auto;">

    <div style="margin-bottom:40px;">
        <h1 class="font-display" style="font-size:42px;font-weight:700;color:#E5E5E5;margin-bottom:12px;">Pilih Layanan</h1>
        <p style="color:#666;font-size:15px;max-width:400px;line-height:1.7;">
            Kurasi ritual perawatan Anda. Setiap layanan dirancang untuk memberikan ketenangan dan kesempurnaan.
        </p>
    </div>

    {{-- Info jika sudah pilih barber --}}
    @if($bid)
    <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);border-radius:8px;padding:8px 16px;margin-bottom:32px;">
        <svg width="14" height="14" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        <span style="color:#C9A84C;font-size:13px;font-weight:600;">Barber Terpilih Telah Tersimpan</span>
    </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
        @forelse($layanans as $l)
        <div class="service-card" style="background:#141414; border:1px solid #222; border-radius:16px; overflow:hidden;">
            <div style="height:190px;background:linear-gradient(135deg,#1c1500,#2a1f00);overflow:hidden;position:relative;">
                @if($l->gambar)
                    <img src="{{ asset('storage/'.$l->gambar) }}" alt="{{ $l->Nama_Layanan }}"
                         style="width:100%;height:100%;object-fit:cover;opacity:0.85;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <svg width="48" height="48" fill="none" stroke="rgba(201,168,76,0.25)" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                  d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                        </svg>
                    </div>
                @endif
            </div>

            <div style="padding:20px;">
                <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:10px;">
                    <h3 style="color:#E5E5E5;font-size:17px;font-weight:700;">{{ $l->Nama_Layanan }}</h3>
                    <span class="text-gold" style="font-size:15px;font-weight:700;white-space:nowrap;margin-left:10px;">
                        {{ number_format($l->Harga/1000,0) }}K
                    </span>
                </div>
                @if($l->deskripsi)
                <p style="color:#666;font-size:13px;line-height:1.6;margin-bottom:16px;height:40px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">{{ $l->deskripsi }}</p>
                @endif

                {{-- 
                    LOGIKA FIX: 
                    Jika $bid ada -> Lanjut ke JADWAL (karena dua data sudah lengkap)
                    Jika $bid TIDAK ada -> Ke halaman BARBER (untuk pilih barber dulu)
                --}}
                <a href="{{ $bid ? route('booking.jadwal', ['layanan_id' => $l->Id_Layanan, 'barber_id' => $bid]) : route('barber.index', ['layanan_id' => $l->Id_Layanan]) }}"
                   class="btn-gold"
                   style="display:block;text-align:center;padding:12px;font-size:13px;text-decoration:none;letter-spacing:0.08em;border-radius:8px;font-weight:700;">
                    PILIH LAYANAN
                </a>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px;color:#444;">
            <p style="font-size:15px;">Belum ada layanan tersedia.</p>
        </div>
        @endforelse
    </div>

</div>
@endsection