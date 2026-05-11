<!DOCTYPE html>
<html>
<head>
    <title>Laporan Booking</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA BOOKING BARBERDIP</h2>
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Layanan</th>
                <th>Barber</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
            <tr>
                <td>{{ $b->Id_Booking }}</td>
                <td>{{ $b->customer->Nama ?? '-' }}</td>
                <td>{{ $b->layanan->Nama_Layanan ?? '-' }}</td>
                <td>{{ $b->barber->Nama ?? '-' }}</td>
                <td>{{ $b->Tgl_Booking }}</td>
                <td>{{ $b->Jam_Booking }}</td>
                <td>{{ $b->Status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>