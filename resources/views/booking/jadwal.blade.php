@extends('layouts.customer')
@section('title','Tentukan Jadwal — BarberDip')

@section('content')
<div class="fade-up" style="max-width:1100px;margin:0 auto;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:40px;flex-wrap:wrap;gap:16px;">
        <div>
            <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#444;margin-bottom:12px;">
                <a href="{{ route('layanan.index') }}" style="color:#C9A84C;text-decoration:none;font-weight:600;">Layanan</a>
                <span>›</span>
                <a href="{{ route('barber.index',['layanan_id'=>$layanan->Id_Layanan]) }}" style="color:#C9A84C;text-decoration:none;font-weight:600;">Barber</a>
                <span>›</span>
                <span style="color:#666;">Jadwal</span>
            </div>
            <h1 class="font-display" style="font-size:38px;font-weight:700;">Tentukan Jadwal</h1>
        </div>

        {{-- Barber terpilih --}}
        <div style="display:flex;align-items:center;gap:12px;background:#141414;border:1px solid #1e1e1e;border-radius:10px;padding:12px 16px;">
            <div style="width:44px;height:44px;border-radius:8px;background:#1a1a1a;border:1px solid #2a2a2a;overflow:hidden;flex-shrink:0;">
                @if($barber->foto)
                    <img src="{{ asset('storage/'.$barber->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <svg width="20" height="20" fill="none" stroke="#555" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                @endif
            </div>
            <div>
                <p style="color:#555;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;">Barber Pilihan</p>
                <p style="color:#E5E5E5;font-size:15px;font-weight:700;">{{ $barber->Nama }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('booking.store') }}" id="booking-form">
        @csrf
      <input type="hidden" name="barber_id" value="{{ $barber->Id_Barber }}">
<input type="hidden" name="layanan_id" value="{{ $layanan->Id_Layanan }}">

<input type="hidden" name="Id_Barber" value="{{ $barber->Id_Barber }}">
<input type="hidden" name="Id_Service" value="{{ $layanan->Id_Layanan }}">
 <input type="hidden" name="Tgl_Booking" id="input-tgl">
    <input type="hidden" name="Jam_Booking" id="input-jam">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">

            {{-- ── KALENDER ── --}}
            <div style="background:#141414;border:1px solid #1e1e1e;border-radius:16px;padding:28px;">
                {{-- Nav bulan --}}
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
                    <h3 id="cal-title" class="font-display" style="font-size:20px;font-weight:700;color:#E5E5E5;"></h3>
                    <div style="display:flex;gap:8px;">
                        <button type="button" onclick="changeMonth(-1)" class="btn-ghost" style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:7px;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" onclick="changeMonth(1)" class="btn-ghost" style="width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:7px;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Header hari --}}
                <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:8px;">
                    @foreach(['MIN','SEN','SEL','RAB','KAM','JUM','SAB'] as $d)
                    <div style="text-align:center;font-size:11px;font-weight:700;letter-spacing:0.06em;color:#333;padding:4px 0;">{{ $d }}</div>
                    @endforeach
                </div>

                {{-- Grid hari --}}
                <div id="cal-grid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;"></div>
            </div>

            {{-- ── PILIH WAKTU ── --}}
            <div>
                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:16px;padding:28px;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:22px;">
                        <svg width="16" height="16" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p style="font-size:16px;font-weight:700;color:#E5E5E5;">Pilih Waktu</p>
                    </div>

                    <div id="time-section">
                        <p style="color:#333;font-size:13px;text-align:center;padding:20px 0;">Pilih tanggal terlebih dahulu</p>
                    </div>
                </div>

                {{-- Catatan --}}
                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:12px;padding:16px;display:flex;gap:10px;">
                    <svg width="16" height="16" fill="none" stroke="#C9A84C" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p style="color:#555;font-size:12.5px;line-height:1.6;">
                        Mohon datang 10 menit sebelum jadwal reservasi Anda. Keterlambatan lebih dari 15 menit dapat membatalkan reservasi secara otomatis.
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol konfirmasi --}}
        <div style="margin-top:32px;display:flex;justify-content:center;">
            <button type="button" id="btn-konfirmasi"
                    onclick="konfirmasi()"
                    class="btn-gold"
                    style="padding:14px 40px;font-size:14px;letter-spacing:0.08em;border-radius:8px;opacity:0.4;pointer-events:none;display:flex;align-items:center;gap:8px;">
                Konfirmasi Booking
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
const bookedSlots = @json($bookedSlots ?? []);
let selectedDate = null;
let selectedTime = null;
let currentYear  = new Date().getFullYear();
let currentMonth = new Date().getMonth(); // 0-based

const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

const timeSlots = {
    'Pagi':         ['09:00','10:00','11:00'],
    'Siang & Sore': ['13:00','14:00','15:00','16:00','17:00','18:00'],
    'Malam':        ['19:00','20:00'],
};

function renderCalendar() {
    const title = document.getElementById('cal-title');
    const grid  = document.getElementById('cal-grid');
    title.textContent = monthNames[currentMonth] + ' ' + currentYear;
    grid.innerHTML = '';

    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const daysInMonth  = new Date(currentYear, currentMonth+1, 0).getDate();
    const daysInPrev   = new Date(currentYear, currentMonth, 0).getDate();
    const today = new Date(); today.setHours(0,0,0,0);

    // Prev month filler
    for (let i=0; i<firstDay; i++) {
        const d = document.createElement('div');
        d.className = 'cal-day other-month';
        d.textContent = daysInPrev - firstDay + 1 + i;
        grid.appendChild(d);
    }

    // Current month
    for (let d=1; d<=daysInMonth; d++) {
        const date = new Date(currentYear, currentMonth, d);
        const el = document.createElement('div');
        el.className = 'cal-day';
        el.textContent = d;

        if (date < today) {
            el.classList.add('disabled');
        } else {
            const dateStr = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
            if (date.toDateString() === today.toDateString()) el.classList.add('today');
            if (selectedDate === dateStr) el.classList.add('selected');
            el.addEventListener('click', () => selectDate(dateStr));
        }
        grid.appendChild(el);
    }
}

function selectDate(dateStr) {
    selectedDate = dateStr;
    selectedTime = null;
    document.getElementById('input-tgl').value = dateStr;
    document.getElementById('input-jam').value = '';
    renderCalendar();
    renderTimeSlots();
    updateBtn();
}

function renderTimeSlots() {
    const sec = document.getElementById('time-section');
    if (!selectedDate) { sec.innerHTML = '<p style="color:#333;font-size:13px;text-align:center;padding:20px 0;">Pilih tanggal terlebih dahulu</p>'; return; }

    let html = '';
    for (const [group, times] of Object.entries(timeSlots)) {
        html += `<p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:10px;">${group}</p>`;
        html += `<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:20px;">`;
        for (const t of times) {
            const key   = selectedDate + ' ' + t;
            const taken = bookedSlots.includes(key);
            const sel   = selectedTime === t;
            html += `<div class="time-slot ${taken?'slot-taken':''} ${sel?'selected':''}"
                         onclick="${taken?'':'selectTime(\''+t+'\')'}">${t}</div>`;
        }
        html += `</div>`;
    }
    sec.innerHTML = html;
}

function selectTime(t) {
    selectedTime = t;
    document.getElementById('input-jam').value = t + ':00';
    renderTimeSlots();
    updateBtn();
}

function updateBtn() {
    const btn = document.getElementById('btn-konfirmasi');
    const ok  = selectedDate && selectedTime;
    btn.style.opacity       = ok ? '1' : '0.4';
    btn.style.pointerEvents = ok ? 'auto' : 'none';
}

function konfirmasi() {
    if (selectedDate && selectedTime) {
        document.getElementById('booking-form').submit();
    }
}

function changeMonth(dir) {
    currentMonth += dir;
    if (currentMonth > 11) { currentMonth = 0; currentYear++; }
    if (currentMonth < 0)  { currentMonth = 11; currentYear--; }
    renderCalendar();
}

// Init
renderCalendar();
</script>
@endpush
