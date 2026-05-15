@extends('layouts.customer')
@section('title','Detail Booking — BarberDip')
@section('content')
<div class="fade-up" style="max-width:900px;margin:0 auto; padding: 20px;">

    <div style="margin-bottom: 24px;">
        <a href="{{ route('booking.jadwal', ['barber_id' => $booking->Id_Barber, 'layanan_id' => $booking->Id_Service]) }}" 
           style="color: #666; text-decoration: none; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; transition: 0.2s;"
           onmouseover="this.style.color='#C9A84C'" onmouseout="this.style.color='#666'">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Jadwal
        </a>
    </div>

    <div style="text-align:center;margin-bottom:44px;">
        <h1 class="font-display" style="font-size:40px;font-weight:700;color:#E5E5E5;margin-bottom:12px;">Detail Booking</h1>
        <p style="color:#666;font-size:14px;max-width:480px;margin:0 auto;line-height:1.7;">
            Harap tinjau detail booking Anda sebelum melanjutkan ke pembayaran untuk memastikan semua informasi sudah sesuai.
        </p>
    </div>

    <form method="POST" action="{{ route('pembayaran.store', $booking->Id_Booking) }}" enctype="multipart/form-data">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;margin-bottom:20px;">

            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:22px;">
                    <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:14px;">Layanan Terpilih</p>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
                        <p style="color:#E5E5E5;font-size:17px;font-weight:700;">{{ $booking->layanan->Nama_Layanan }}</p>
                        <p class="text-gold" style="font-size:16px;font-weight:700;">{{ number_format($booking->layanan->Harga/1000,0) }}.000</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:#0f0f0f;border-radius:10px;border:1px solid #1a1a1a;">
                        <div style="width:42px;height:42px;border-radius:8px;background:#1a1a1a;border:1px solid #252525;overflow:hidden;flex-shrink:0;">
                            @if($booking->barber->foto)
                                <img src="{{ asset('storage/'.$booking->barber->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                    <svg width="18" height="18" fill="none" stroke="#555" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/></svg>
                                </div>
                            @endif
                        </div>
                        <div>
                            <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;">Barber</p>
                            <p style="color:#E5E5E5;font-size:14px;font-weight:700;">{{ $booking->barber->Nama }}</p>
                        </div>
                    </div>
                </div>

                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:22px;display:flex;align-items:center;gap:16px;">
                    <div style="width:44px;height:44px;border-radius:10px;background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p style="color:#444;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:4px;">Jadwal</p>
                        <p style="color:#E5E5E5;font-size:15px;font-weight:700;">{{ \Carbon\Carbon::parse($booking->Tgl_Booking)->isoFormat('dddd, D MMM') }}</p>
                        <p style="color:#888;font-size:13px;margin-top:2px;">{{ \Carbon\Carbon::parse($booking->Jam_Booking)->format('H:i') }} WIB</p>
                    </div>
                </div>

                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:22px;">
                    <p style="color:#E5E5E5;font-size:14px;font-weight:700;margin-bottom:14px;">Metode Pembayaran</p>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <label class="pay-method" id="pm-transfer">
                            <input type="radio" name="Metode_Pembayaran" value="transfer" onchange="selectPM(this)" checked>
                            <div style="width:34px;height:34px;border-radius:8px;background:#1a1a1a;border:1px solid #252525;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="16" height="16" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-width="2"/></svg>
                            </div>
                            <div style="flex:1;">
                                <p style="color:#E5E5E5;font-size:13.5px;font-weight:700;">Transfer Bank</p>
                                <p style="color:#555;font-size:11px;margin-top:2px;">BCA, Mandiri, BNI</p>
                            </div>
                        </label>
                        <label class="pay-method" id="pm-qris">
                            <input type="radio" name="Metode_Pembayaran" value="qris" onchange="selectPM(this)">
                            <div style="width:34px;height:34px;border-radius:8px;background:#1a1a1a;border:1px solid #252525;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="16" height="16" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" stroke-width="2"/></svg>
                            </div>
                            <div style="flex:1;">
                                <p style="color:#E5E5E5;font-size:13.5px;font-weight:700;">QRIS / E-Wallet</p>
                                <p style="color:#555;font-size:11px;margin-top:2px;">GoPay, OVO, Dana</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:16px;position:sticky;top:72px;">
                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:24px;">
                    <p style="color:#E5E5E5;font-size:15px;font-weight:700;margin-bottom:14px;">Bukti Pembayaran</p>
                    <div style="position:relative;border:2px dashed #2a2a2a;border-radius:10px;padding:20px;text-align:center;transition:all 0.3s;" id="dropzone">
                        <input type="file" name="Bukti_Pembayaran" id="fileInput" accept="image/*" required 
                               style="position:absolute;top:0;left:0;width:100%;height:100%;opacity:0;cursor:pointer;">
                        <div id="filePreview" style="display:none;margin-bottom:12px;">
                            <img src="" id="imgPreview" style="max-width:100%;max-height:150px;border-radius:8px;border:1px solid #333;">
                        </div>
                        <div id="uploadPlaceholder">
                            <svg width="24" height="24" fill="none" stroke="#555" viewBox="0 0 24 24" style="margin-bottom:8px;"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <p style="color:#888;font-size:12px;margin:0;">Klik atau seret foto bukti transfer</p>
                            <p style="color:#444;font-size:10px;margin-top:4px;">JPG, PNG (Maks. 2MB)</p>
                        </div>
                    </div>
                    @error('Bukti_Pembayaran')
                        <p style="color:#ff4d4d;font-size:11px;margin-top:8px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="background:#141414;border:1px solid #1e1e1e;border-radius:14px;padding:24px;">
                    <p style="color:#E5E5E5;font-size:15px;font-weight:700;margin-bottom:20px;">Detail Pembayaran</p>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span style="color:#888;font-size:13.5px;">Subtotal Layanan</span>
                        <span style="color:#ccc;font-size:13.5px;">Rp {{ number_format($booking->layanan->Harga,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                        <span style="color:#888;font-size:13.5px;">Biaya Layanan</span>
                        <span style="color:#ccc;font-size:13.5px;">Rp 2.000</span>
                    </div>
                    <div style="height:1px;background:#1e1e1e;margin-bottom:16px;"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
                        <span style="color:#E5E5E5;font-size:14px;font-weight:700;">Total Pembayaran</span>
                        <span class="text-gold font-display" style="font-size:20px;font-weight:700;">
                            Rp {{ number_format($booking->layanan->Harga + 2000, 0, ',', '.') }}
                        </span>
                    </div>
                    <input type="hidden" name="Total_Pembayaran" value="{{ $booking->layanan->Harga + 2000 }}">
                    <button type="submit" class="btn-gold" style="width:100%;padding:14px;font-size:14px;letter-spacing:0.1em;border-radius:9px; cursor: pointer;">
                        KONFIRMASI PEMBAYARAN
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function selectPM(radio) {
    document.querySelectorAll('.pay-method').forEach(el => el.classList.remove('selected'));
    radio.closest('.pay-method').classList.add('selected');
}

const fileInput = document.getElementById('fileInput');
const filePreview = document.getElementById('filePreview');
const imgPreview = document.getElementById('imgPreview');
const uploadPlaceholder = document.getElementById('uploadPlaceholder');
const dropzone = document.getElementById('dropzone');

fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        uploadPlaceholder.style.display = 'none';
        filePreview.style.display = 'block';
        dropzone.style.borderColor = '#C9A84C';
        
        reader.addEventListener('load', function() {
            imgPreview.setAttribute('src', this.result);
        });
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection