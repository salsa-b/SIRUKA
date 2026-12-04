<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Peminjaman Ruangan ({{ $startDate }} s/d {{ $endDate }})</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111; font-size: 12px; padding: 24px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; }
        .meta { margin-bottom: 10px; font-size: 12px; }
        .sign { margin-top: 36px; float: right; text-align: center; width: 220px; }
        .sign-space { height: 60px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align: right; margin-bottom: 12px;">
        <button onclick="window.print()" style="padding: 6px 14px; cursor: pointer;">Cetak Halaman</button>
    </div>

    <div class="header">
        <h2>Laporan Rekapitulasi Peminjaman Ruangan - SIRUKA</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @if($status) | Filter Status: {{ strtoupper($status) }} @endif
        </p>
    </div>

    <div class="meta">
        Total Transaksi: <strong>{{ $bookings->count() }}</strong> |
        Disetujui: <strong>{{ $bookings->where('status', 'approved')->count() }}</strong> |
        Pending: <strong>{{ $bookings->where('status', 'pending')->count() }}</strong> |
        Ditolak: <strong>{{ $bookings->where('status', 'rejected')->count() }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Ruangan</th>
                <th>Peminjam</th>
                <th>Keperluan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $booking)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $booking->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</td>
                    <td>{{ $booking->room->nama_ruangan }}</td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->keperluan }}</td>
                    <td>{{ strtoupper($booking->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data peminjaman pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="sign">
        <p>Dicetak pada {{ now()->format('d/m/Y') }}<br>Mengetahui, Admin SIRUKA</p>
        <div class="sign-space"></div>
        <p><strong>_______________________</strong></p>
    </div>
</body>
</html>