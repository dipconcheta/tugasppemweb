@extends('layouts.customer')
@section('title','Booking Saya — BarberDip')

@push('styles')
<style>
    /* Styling Badge Status */
    .badge-pending { background: rgba(234, 179, 8, 0.1); color: #eab308; border: 1px solid rgba(234, 179, 8, 0.2); }
    .badge-confirmed { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
    .badge-completed { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2); }
    .badge-cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    
    .btn-ghost:hover { background: rgba(201, 168, 76, 0.1); color: #C9A84C; border-color: #C9A84C; }
</style>
@endpush

@section('content')
<div class="fade-up" style="max-width:900px;margin:0 auto; padding: 20px;">

    <div style="margin-bottom:36px;">
        <h1 class="font-display" style="font-size:38px;font-weight:700;margin-bottom:10px; color: #E5E5E5;">Booking Saya</h1>
        <p style="color:#666;font-size:14px;">Riwayat dan status semua booking Anda.</p>
    </div>

    {{-- Filter tabs --}}
    <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;">
        @foreach([''=>'Semua','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val => $label)
        <a href="{{ route('booking.riwayat', $val ? ['status'=>$val] : []) }}"
           style="padding:8px 18px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;transition:all 0.15s;
                  {{ request('status')===$val ? 'background:#C9A84C;color:#000;' : 'background:#141414;color:#666;border:1px solid #1e1e1e;' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    @if($bookings->count() > 0)
    <div style="display:flex;flex-direction:column;gap:14px;">
        @foreach($bookings as $b)
        <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:22px;display:flex;align-items:center;gap:20px;flex-wrap:wrap; transition:border-color 0.15s;"
             onmouseover="this.style.borderColor='#2a2a2a'" onmouseout="this.style.borderColor='#1e1e1e'">
            
            {{-- Icon --}}
            <div style="width:50px;height:50px;border-radius:12px;background:rgba(201,168,76,0.08);border:1px solid rgba(201,168,76,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="22" height="22" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
            </div>

            {{-- Info utama --}}
            <div style="flex:1;min-width:200px;">
                <p style="color:#E5E5E5;font-size:15px;font-weight:700;margin-bottom:4px;">{{ $b->layanan->Nama_Layanan ?? '-' }}</p>
                <p style="color:#666;font-size:13px;">
                    dengan <span style="color:#999;font-weight:600;">{{ $b->barber->Nama ?? '-' }}</span>
                </p>
            </div>

            {{-- Tanggal --}}
            <div style="text-align:center;min-width:110px;">
                <p style="color:#ccc;font-size:13.5px;font-weight:600;">{{ \Carbon\Carbon::parse($b->Tgl_Booking)->isoFormat('D MMM YYYY') }}</p>
                <p style="color:#555;font-size:12px;margin-top:3px;">{{ \Carbon\Carbon::parse($b->Jam_Booking)->format('H:i') }} WIB</p>
            </div>

            {{-- Harga --}}
            <div style="text-align:right;min-width:90px;">
                <p style="color:#C9A84C; font-size:14px;font-weight:700;">
                    Rp {{ $b->layanan ? number_format($b->layanan->Harga,0,',','.') : '-' }}
                </p>
            </div>

            {{-- Status --}}
            <span style="padding:5px 14px;border-radius:99px;font-size:11px;font-weight:700;display:inline-block; text-transform: uppercase; letter-spacing: 0.05em;" 
                  class="badge-{{ $b->Status }}">
                {{ $b->Status }}
            </span>

            {{-- Aksi --}}
            <div style="display:flex;gap:8px;">
                {{-- Tombol Bayar jika masih pending --}}
                @if($b->Status === 'pending')
                <a href="{{ route('booking.detail', $b->Id_Booking) }}"
                   class="btn-gold" style="padding:8px 16px;font-size:12px;text-decoration:none;letter-spacing:0.06em;border-radius:7px; background: #C9A84C; color: #000; font-weight: 700;">
                    Detail
                </a>
                @endif

                {{-- Tombol Cetak jika sudah dikonfirmasi atau selesai --}}
                @if($b->Status === 'confirmed' || $b->Status === 'completed')
                <a href="{{ route('booking.cetak', $b->Id_Booking) }}" target="_blank"
                   class="btn-ghost" style="padding:8px 16px;font-size:12px;text-decoration:none;display:flex;align-items:center;gap:5px; border: 1px solid #1e1e1e; color: #666; border-radius: 7px; transition: 0.2s;">
                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($bookings->hasPages())
    <div style="margin-top:24px;">{{ $bookings->withQueryString()->links() }}</div>
    @endif

    @else
    <div style="text-align:center;padding:80px 40px;background:#141414;border:1px solid #1e1e1e;border-radius:16px;">
        <svg width="48" height="48" fill="none" stroke="rgba(201,168,76,0.25)" style="margin:0 auto 16px;" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p style="color:#555;font-size:15px;font-weight:600;">Belum ada booking</p>
        <p style="color:#333;font-size:13px;margin-top:6px;margin-bottom:24px;">Yuk buat booking pertama Anda!</p>
        <a href="{{ route('layanan.index') }}" class="btn-gold" style="display:inline-block;padding:12px 28px;font-size:13px;text-decoration:none;letter-spacing:0.08em;border-radius:8px; background: #C9A84C; color: #000; font-weight: 700;">
            Booking Sekarang
        </a>
    </div>
    @endif

</div>
@endsection