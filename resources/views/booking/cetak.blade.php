<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Booking #{{ $booking->Id_Booking }} — BarberDip</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f4f4f4; color: #111; font-family: 'Lato', sans-serif; padding: 40px 20px; }
        
        /* Container Struk */
        .ticket { 
            background: #fff; 
            max-width: 500px; 
            margin: 0 auto; 
            padding: 40px; 
            border-radius: 4px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
        }

        .header { text-align: center; margin-bottom: 30px; border-bottom: 1.5px dashed #ddd; padding-bottom: 25px; }
        .brand { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 900; letter-spacing: 0.15em; color: #111; }
        .subtitle { font-size: 11px; color: #C9A84C; letter-spacing: 0.3em; text-transform: uppercase; margin-top: 5px; font-weight: 700; }
        
        .title-badge { 
            display: inline-block; 
            background: #111; 
            color: #fff; 
            padding: 5px 15px; 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 0.1em; 
            margin-top: 15px;
            border-radius: 2px;
        }

        .info-section { margin-bottom: 25px; }
        .row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f9f9f9; font-size: 14px; }
        .label { color: #888; font-weight: 400; }
        .value { font-weight: 700; text-align: right; color: #111; }
        
        /* Status Styling */
        .status-pill {
            background: #f0f0f0;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            text-transform: uppercase;
        }

        .payment-box { 
            background: #fbfbfb; 
            padding: 20px; 
            border-radius: 8px; 
            margin-top: 20px;
            border: 1px solid #eee;
        }
        
        .total-row { 
            display: flex; 
            justify-content: space-between; 
            padding-top: 15px; 
            margin-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 18px; 
            font-weight: 900; 
            color: #111;
        }

        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #aaa; line-height: 1.6; }
        
        /* Utility */
        .gold { color: #C9A84C; }
        .no-print { text-align: center; margin-top: 40px; }
        .btn-print { 
            background: #111; 
            color: #fff; 
            border: none; 
            padding: 14px 32px; 
            font-size: 13px; 
            font-weight: 700; 
            border-radius: 4px; 
            cursor: pointer; 
            transition: 0.3s;
            letter-spacing: 0.1em;
        }
        .btn-print:hover { background: #C9A84C; }

        @media print {
            body { background: #fff; padding: 0; }
            .ticket { box-shadow: none; max-width: 100%; padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="ticket">
        <div class="header">
            <div class="brand">BARBERDIP</div>
            <div class="subtitle">Gentlemen's Rituals</div>
            <div class="title-badge">Bukti Reservasi</div>
        </div>

        <div class="info-section">
            <div class="row">
                <span class="label">ID Reservasi</span>
                <span class="value gold">#{{ str_pad($booking->Id_Booking, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="row">
                <span class="label">Nama Pelanggan</span>
                <span class="value">{{ $booking->customer->Nama }}</span>
            </div>
            <div class="row">
                <span class="label">Layanan</span>
                <span class="value">{{ $booking->layanan->Nama_Layanan }}</span>
            </div>
            <div class="row">
                <span class="label">Barber</span>
                <span class="value">{{ $booking->barber->Nama }}</span>
            </div>
            <div class="row">
                <span class="label">Waktu</span>
                <span class="value">
                    {{ \Carbon\Carbon::parse($booking->Tgl_Booking)->isoFormat('dddd, D MMM YYYY') }}<br>
                    <small style="font-weight:400; color:#888;">Pukul {{ \Carbon\Carbon::parse($booking->Jam_Booking)->format('H:i') }} WIB</small>
                </span>
            </div>
            <div class="row">
                <span class="label">Status</span>
                <span class="value"><span class="status-pill">{{ $booking->Status }}</span></span>
            </div>
        </div>

        @if($booking->pembayaran)
        <div class="payment-box">
            <div class="row" style="border:none; padding: 5px 0;">
                <span class="label">Metode Pembayaran</span>
                <span class="value" style="text-transform:uppercase; font-size:12px;">{{ $booking->pembayaran->Metode_Pembayaran }}</span>
            </div>
            <div class="total-row">
                <span>TOTAL</span>
                <span class="gold">Rp {{ number_format($booking->pembayaran->Total_Pembayaran, 0, ',', '.') }}</span>
            </div>
        </div>
        @endif

        <div class="footer">
            <p>Harap datang 10 menit sebelum jadwal.<br>Terima kasih atas kunjungan Anda.</p>
            <p style="margin-top: 15px; font-style: italic; opacity: 0.6;">
                Dicetak pada {{ now()->isoFormat('D MMMM YYYY, HH:mm') }}
            </p>
        </div>
    </div>

   

</body>
</html>