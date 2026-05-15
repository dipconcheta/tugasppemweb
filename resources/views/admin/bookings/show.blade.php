@extends('layouts.admin')
@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', 'Informasi lengkap booking #' . $booking->Id_Booking)
@section('content')
<div class="fade-up" style="max-width:680px;">

    <a href="{{ route('admin.bookings.index') }}" style="display:inline-flex;align-items:center;gap:6px;color:#555;font-size:13px;text-decoration:none;margin-bottom:20px;" onmouseover="this.style.color='#ccc'" onmouseout="this.style.color='#555'">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke daftar booking
    </a>

    <div class="card" style="padding:22px;margin-bottom:16px;">
        <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:16px;">
            <div>
                <p style="color:#444;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:4px;">Booking #{{ $booking->Id_Booking }}</p>
                <h2 style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#E5E5E5;">{{ $booking->layanan->Nama_Layanan ?? '-' }}</h2>
            </div>
            <span class="badge b-{{ $booking->Status }}" style="font-size:12px;padding:5px 14px;">{{ ucfirst($booking->Status) }}</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div style="background:#0f0f0f;border:1px solid #1a1a1a;border-radius:9px;padding:14px;">
                <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px;">Customer</p>
                <p style="color:#E5E5E5;font-weight:700;font-size:14px;">{{ $booking->customer->Nama ?? '-' }}</p>
                <p style="color:#555;font-size:12px;margin-top:2px;">{{ $booking->customer->No_Hp ?? '' }}</p>
            </div>
            <div style="background:#0f0f0f;border:1px solid #1a1a1a;border-radius:9px;padding:14px;">
                <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px;">Barber</p>
                <p style="color:#E5E5E5;font-weight:700;font-size:14px;">{{ $booking->barber->Nama ?? '-' }}</p>
                <p style="color:#555;font-size:12px;margin-top:2px;">{{ $booking->barber->No_Hp ?? '' }}</p>
            </div>
            <div style="background:#0f0f0f;border:1px solid #1a1a1a;border-radius:9px;padding:14px;">
                <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px;">Tanggal</p>
                <p style="color:#E5E5E5;font-weight:700;font-size:14px;">{{ \Carbon\Carbon::parse($booking->Tgl_Booking)->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>
            <div style="background:#0f0f0f;border:1px solid #1a1a1a;border-radius:9px;padding:14px;">
                <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:6px;">Jam</p>
                <p style="color:#E5E5E5;font-weight:700;font-size:14px;">{{ \Carbon\Carbon::parse($booking->Jam_Booking)->format('H:i') }} WIB</p>
            </div>
        </div>
    </div>

    @if($booking->pembayaran)
    <div class="card" style="padding:20px;margin-bottom:16px;">
        <p style="color:#555;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:14px;">Pembayaran</p>
        
        <div style="display:flex;gap:20px;">
            <div style="flex:1;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span style="color:#888;font-size:13px;">Total</span>
                    <span style="color:#C9A84C;font-weight:700;font-size:16px;">Rp {{ number_format($booking->pembayaran->Total_Pembayaran,0,',','.') }}</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span style="color:#888;font-size:13px;">Metode</span>
                    <span style="color:#ccc;font-size:13px;text-transform:uppercase;">{{ $booking->pembayaran->Metode_Pembayaran }}</span>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span style="color:#888;font-size:13px;">Status Pembayaran</span>
                    <span class="badge b-{{ $booking->pembayaran->Status_Pembayaran }}">{{ ucfirst($booking->pembayaran->Status_Pembayaran) }}</span>
                </div>
            </div>

            @if($booking->pembayaran->Bukti_Pembayaran)
            <div style="flex-shrink:0;">
                <p style="color:#444;font-size:9px;font-weight:700;text-transform:uppercase;margin-bottom:6px;">Bukti Transfer</p>
                <a href="{{ asset('storage/' . $booking->pembayaran->Bukti_Pembayaran) }}" target="_blank">
                    <img src="{{ asset('storage/' . $booking->pembayaran->Bukti_Pembayaran) }}" 
                         alt="Bukti Pembayaran" 
                         style="width:100px; height:100px; object-fit:cover; border-radius:8px; border:1px solid #1a1a1a; cursor:pointer;"
                         title="Klik untuk memperbesar">
                </a>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if(!in_array($booking->Status, ['completed','cancelled']))
    <div class="card" style="padding:20px;">
        <p style="color:#555;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:14px;">Update Status Booking</p>
        <form method="POST" action="{{ route('admin.bookings.updateStatus', $booking->Id_Booking) }}" style="display:flex;gap:10px;flex-wrap:wrap;">
            @csrf @method('PATCH')
            <select name="status" class="inp" style="max-width:200px;">
                <option value="pending"   {{ $booking->Status=='pending'   ?'selected':'' }}>Pending</option>
                <option value="confirmed" {{ $booking->Status=='confirmed' ?'selected':'' }}>Confirmed</option>
                <option value="completed" {{ $booking->Status=='completed' ?'selected':'' }}>Completed</option>
                <option value="cancelled" {{ $booking->Status=='cancelled' ?'selected':'' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-gold">Simpan</button>

        </form>
    </div>
    @endif

</div>
@endsection