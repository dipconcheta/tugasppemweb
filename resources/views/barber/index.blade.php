@extends('layouts.customer')
@section('title','Pilih Barber — BarberDip')
@section('content')

@php 
    $lid = request('layanan_id'); 
@endphp
<div class="fade-up" style="max-width:1100px;margin:0 auto;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:32px;font-size:13px;color:#444;">
        <a href="{{ route('layanan.index') }}" style="color:#C9A84C;text-decoration:none;font-weight:600;">Layanan</a>
        <span>›</span>
        <span style="color:#666;">Pilih Barber</span>
    </div>

    {{-- Layanan terpilih badge --}}
    @if($layanan)
    <div style="display:inline-flex;align-items:center;gap:10px;background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.2);border-radius:8px;padding:8px 16px;margin-bottom:32px;">
        <svg width="14" height="14" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
        <span style="color:#C9A84C;font-size:13px;font-weight:600;">{{ $layanan->Nama_Layanan }}</span>
        <span style="color:#666;font-size:12px;">· Rp {{ number_format($layanan->Harga,0,',','.') }}</span>
    </div>
    @endif

    <div style="margin-bottom:40px;">
        <h1 class="font-display" style="font-size:42px;font-weight:700;color:#E5E5E5;margin-bottom:12px;">Pilih Barber</h1>
        <p style="color:#666;font-size:15px;line-height:1.7;">
            Temukan ahli pangkas kami yang berdedikasi untuk menciptakan tampilan terbaik Anda.
        </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;">
        @forelse($barbers as $b)
        <div class="barber-card" style="background:#141414; border:1px solid #222; border-radius:16px; overflow:hidden;">
            {{-- Foto barber --}}
            <div style="height:240px;background:linear-gradient(180deg,#1c1c1c,#111);overflow:hidden;position:relative;">
                @if($b->foto)
                    <img src="{{ asset('storage/'.$b->foto) }}" alt="{{ $b->Nama }}"
                         style="width:100%;height:100%;object-fit:cover;object-position:top;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:flex-end;justify-content:center;padding-bottom:20px;">
                        <div style="width:90px;height:90px;border-radius:50%;background:rgba(201,168,76,0.1);border:2px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;">
                            <svg width="40" height="40" fill="none" stroke="rgba(201,168,76,0.4)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    </div>
                @endif
                {{-- Icon badge --}}
                <div style="position:absolute;top:12px;right:12px;width:32px;height:32px;border-radius:8px;background:rgba(10,10,10,0.8);border:1px solid #2a2a2a;display:flex;align-items:center;justify-content:center;">
                    <svg width="14" height="14" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
            </div>

            <div style="padding:16px;">
                <h3 style="color:#E5E5E5;font-size:16px;font-weight:700;margin-bottom:4px;">{{ $b->Nama }}</h3>
                <div style="display:flex;align-items:center;gap:5px;margin-bottom:14px;">
                    <svg width="12" height="12" fill="#eab308" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <span style="color:#eab308;font-size:12px;font-weight:700;">4.{{ rand(7,9) }}</span>
                    <span style="color:#555;font-size:11px;">({{ rand(100,300) }}+ Review)</span>
                </div>

                {{-- FIX: Link diarahkan ke jadwal dengan membawa ID Barber dan ID Layanan --}}
               <a href="{{ $lid ? route('booking.jadwal', ['barber_id' => $b->Id_Barber, 'layanan_id' => $lid]) : route('layanan.index', ['barber_id' => $b->Id_Barber]) }}"
   class="btn-gold"
   style="display:block;text-align:center;padding:11px;font-size:12px;text-decoration:none;letter-spacing:0.1em;border-radius:7px;text-transform:uppercase;font-weight:700;">
    Pilih Barber
</a>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px;color:#444;">
            <p>Belum ada barber tersedia.</p>
        </div>
        @endforelse
    </div>

</div>
@endsection