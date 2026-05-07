@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data BarberDip hari ini')
@section('content')
<div class="fade-up">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin-bottom:28px;">
        <div class="card" style="padding:20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <p style="color:#555;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">Total Booking</p>
                <div style="width:34px;height:34px;border-radius:9px;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#E5E5E5;">{{ $totalBooking }}</p>
            <p style="color:#555;font-size:11px;margin-top:4px;">{{ $bookingHariIni }} booking hari ini</p>
        </div>
        <div class="card" style="padding:20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <p style="color:#555;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">Customer</p>
                <div style="width:34px;height:34px;border-radius:9px;background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.2);display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" fill="none" stroke="#60a5fa" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p style="font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#E5E5E5;">{{ $totalCustomer }}</p>
            <p style="color:#555;font-size:11px;margin-top:4px;">Pelanggan terdaftar</p>
        </div>
        <div class="card" style="padding:20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <p style="color:#555;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">Pendapatan</p>
                <div style="width:34px;height:34px;border-radius:9px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);display:flex;align-items:center;justify-content:center;">
                    <svg width="16" height="16" fill="none" stroke="#4ade80" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#4ade80;">Rp {{ number_format($totalPendapatan,0,',','.') }}</p>
            <p style="color:#555;font-size:11px;margin-top:4px;">Total terbayar</p>
        </div>
    </div>

    <div class="card" style="margin-bottom:22px;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #1a1a1a;">
            <p style="font-size:14px;font-weight:700;">Booking Terbaru</p>
            <a href="{{ route('admin.bookings.index') }}" style="color:#C9A84C;font-size:12px;font-weight:700;text-decoration:none;">Lihat semua</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead><tr><th>#</th><th>Customer</th><th>Layanan</th><th>Barber</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($bookingTerbaru as $b)
                <tr>
                    <td style="color:#444;font-size:12px;">{{ $b->Id_Booking }}</td>
                    <td style="color:#E5E5E5;font-weight:600;">{{ $b->customer->Nama ?? '-' }}</td>
                    <td>{{ $b->layanan->Nama_Layanan ?? '-' }}</td>
                    <td>{{ $b->barber->Nama ?? '-' }}</td>
                    <td style="white-space:nowrap;">{{ \Carbon\Carbon::parse($b->Tgl_Booking)->isoFormat('D MMM') }} <span style="color:#555;">{{ \Carbon\Carbon::parse($b->Jam_Booking)->format('H:i') }}</span></td>
                    <td><span class="badge b-{{ $b->Status }}">{{ ucfirst($b->Status) }}</span></td>
                    <td><a href="{{ route('admin.bookings.show', $b->Id_Booking) }}" style="color:#C9A84C;font-size:12px;font-weight:700;text-decoration:none;">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#444;padding:28px;">Belum ada booking</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid #1a1a1a;">
                <p style="font-size:13.5px;font-weight:700;">Barber Aktif</p>
                <a href="{{ route('admin.barbers.index') }}" style="color:#C9A84C;font-size:12px;font-weight:700;text-decoration:none;">Kelola</a>
            </div>
            <div style="padding:6px 8px;">
                @forelse($barbers as $barber)
                <div style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:8px;transition:background 0.15s;" onmouseover="this.style.background='#191919'" onmouseout="this.style.background='transparent'">
                    <div style="width:34px;height:34px;border-radius:50%;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="15" height="15" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div style="flex:1;"><p style="color:#ddd;font-size:13px;font-weight:600;">{{ $barber->Nama }}</p><p style="color:#444;font-size:11px;">{{ $barber->Jenis_Kelamin }}</p></div>
                    <span class="badge b-active" style="font-size:10px;">Aktif</span>
                </div>
                @empty
                <p style="color:#444;font-size:13px;text-align:center;padding:20px;">Belum ada barber</p>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid #1a1a1a;">
                <p style="font-size:13.5px;font-weight:700;">Layanan</p>
                <a href="{{ route('admin.layanans.index') }}" style="color:#C9A84C;font-size:12px;font-weight:700;text-decoration:none;">Kelola</a>
            </div>
            <div style="padding:6px 8px;">
                @forelse($layanans as $layanan)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:10px;border-radius:8px;" onmouseover="this.style.background='#191919'" onmouseout="this.style.background='transparent'">
                    <p style="color:#ddd;font-size:13px;font-weight:600;">{{ $layanan->Nama_Layanan }}</p>
                    <p style="color:#C9A84C;font-size:13px;font-weight:700;">Rp {{ number_format($layanan->Harga,0,',','.') }}</p>
                </div>
                @empty
                <p style="color:#444;font-size:13px;text-align:center;padding:20px;">Belum ada layanan</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
