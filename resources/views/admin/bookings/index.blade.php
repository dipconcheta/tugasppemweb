@extends('layouts.admin')
@section('title', 'Booking')
@section('page-title', 'Manajemen Booking')
@section('page-subtitle', 'Kelola semua booking pelanggan')

@section('content')
<div class="fade-up">

    {{-- Filter & Search --}}
    <div class="card" style="padding:16px 20px;margin-bottom:18px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <form method="GET" action="{{ route('admin.bookings.index') }}" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari customer / barber..." class="inp" style="max-width:240px;">
            <select name="status" class="inp" style="max-width:160px;">
                <option value="">Semua Status</option>
                <option value="pending"   {{ request('status')=='pending'   ?'selected':'' }}>Pending</option>
                <option value="confirmed" {{ request('status')=='confirmed' ?'selected':'' }}>Confirmed</option>
                <option value="completed" {{ request('status')=='completed' ?'selected':'' }}>Completed</option>
                <option value="cancelled" {{ request('status')=='cancelled' ?'selected':'' }}>Cancelled</option>
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="inp" style="max-width:160px;">
            <button type="submit" class="btn btn-gold" style="white-space:nowrap;">Filter</button>
            @if(request()->hasAny(['search','status','tanggal']))
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="card">
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Barber</th>
                        <th>Tanggal & Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td style="color:#444;font-size:12px;">{{ $b->Id_Booking }}</td>
                        <td>
                            <p style="color:#E5E5E5;font-weight:600;font-size:13.5px;">{{ $b->customer->Nama ?? '-' }}</p>
                            <p style="color:#444;font-size:11px;">{{ $b->customer->No_Hp ?? '' }}</p>
                        </td>
                        <td style="color:#bbb;">{{ $b->layanan->Nama_Layanan ?? '-' }}</td>
                        <td style="color:#bbb;">{{ $b->barber->Nama ?? '-' }}</td>
                        <td style="white-space:nowrap;">
                            <p style="color:#ccc;font-size:13px;">{{ \Carbon\Carbon::parse($b->Tgl_Booking)->isoFormat('D MMM YYYY') }}</p>
                            <p style="color:#555;font-size:11px;">{{ \Carbon\Carbon::parse($b->Jam_Booking)->format('H:i') }} WIB</p>
                        </td>
                        <td><span class="badge b-{{ $b->Status }}">{{ ucfirst($b->Status) }}</span></td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $b->Id_Booking) }}"
                               class="btn btn-sm btn-ghost" style="text-decoration:none;">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:#444;padding:36px;">Tidak ada data booking</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        @if($bookings->hasPages())
        <div style="padding:14px 20px;border-top:1px solid #1a1a1a;">
            {{ $bookings->withQueryString()->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
