@extends('layouts.admin')
@section('title', 'Booking')
@section('page-title', 'Manajemen Booking')
@section('page-subtitle', 'Kelola semua booking pelanggan')

@section('content')
<div class="fade-up">

    <div class="card" style="padding:16px 20px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <form method="GET" action="{{ route('admin.bookings.index') }}" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari customer / barber..." class="inp" style="max-width:200px;">
            <select name="status" class="inp" style="max-width:140px;">
                <option value="">Semua Status</option>
                <option value="pending"   {{ request('status')=='pending'   ?'selected':'' }}>Pending</option>
                <option value="confirmed" {{ request('status')=='confirmed' ?'selected':'' }}>Confirmed</option>
                <option value="completed" {{ request('status')=='completed' ?'selected':'' }}>Completed</option>
                <option value="cancelled" {{ request('status')=='cancelled' ?'selected':'' }}>Cancelled</option>
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="inp" style="max-width:160px;">
            <button type="submit" class="btn btn-gold" style="border-radius: 8px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline-block; vertical-align:middle; margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Filter
            </button>
        </form>

        <div style="display:flex; align-items:center; gap:8px; background: rgba(255,255,255,0.03); padding: 4px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
            <p style="font-size: 11px; color: #555; font-weight: 700; margin: 0 8px; text-transform: uppercase; letter-spacing: 1px;">Export</p>
            
            <a href="{{ route('admin.bookings.export-excel', request()->query()) }}" class="btn-export" title="Export Excel" style="background:#1D6F42;">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.187 4.875c.02-.194.121-.375.272-.482L10.759.58a.5.5 0 0 1 .758.424V4.5h3.5a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5H3.5a.5.5 0 0 1-.5-.5v-9.125z"/></svg>
            </a>

            <a href="{{ route('admin.bookings.export-pdf', request()->query()) }}" class="btn-export" title="Export PDF" style="background:#A11B1B;">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/></svg>
            </a>
        </div>
    </div>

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
        @if($bookings->hasPages())
        <div style="padding:14px 20px;border-top:1px solid #1a1a1a;">
            {{ $bookings->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .btn-export {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        transition: all 0.2s;
        opacity: 0.8;
    }
    .btn-export:hover {
        opacity: 1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
</style>
@endsection