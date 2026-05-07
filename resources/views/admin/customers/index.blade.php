@extends('layouts.admin')
@section('title', 'Customer')
@section('page-title', 'Manajemen Customer')
@section('page-subtitle', 'Daftar semua pelanggan terdaftar')

@section('content')
<div class="fade-up">

    <div class="card" style="padding:14px 20px;margin-bottom:16px;">
        <form method="GET" action="{{ route('admin.customers.index') }}" style="display:flex;gap:10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email / no HP..." class="inp" style="max-width:300px;">
            <button type="submit" class="btn btn-gold">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Jenis Kelamin</th>
                        <th>Total Booking</th>
                        <th>Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td style="color:#444;font-size:12px;">{{ $c->Id_Customer }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:30px;height:30px;border-radius:50%;background:#1a1a1a;border:1px solid #252525;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:#C9A84C;">
                                    {{ strtoupper(substr($c->Nama,0,1)) }}
                                </div>
                                <p style="color:#E5E5E5;font-weight:600;font-size:13.5px;">{{ $c->Nama }}</p>
                            </div>
                        </td>
                        <td style="color:#777;font-size:13px;">{{ $c->email }}</td>
                        <td style="color:#777;">{{ $c->No_Hp }}</td>
                        <td style="color:#888;">{{ $c->Jenis_Kelamin }}</td>
                        <td style="color:#ccc;">{{ $c->bookings_count ?? 0 }}</td>
                        <td style="color:#555;font-size:12px;">{{ $c->created_at->isoFormat('D MMM YYYY') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:#444;padding:36px;">Tidak ada customer ditemukan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
        <div style="padding:14px 20px;border-top:1px solid #1a1a1a;">
            {{ $customers->withQueryString()->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
