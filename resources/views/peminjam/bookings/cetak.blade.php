<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Bukti Peminjaman Ruangan - #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #111; margin: 0; padding: 32px; }
        .container { max-width: 720px; margin: 0 auto; border: 1px solid #cbd5e1; padding: 40px; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 14px; margin-bottom: 24px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { margin: 4px 0 0; font-size: 13px; color: #333; }
        .title { text-align: center; margin-bottom: 24px; }
        .title h3 { margin: 0; text-decoration: underline; font-size: 16px; }
        .title span { font-size: 13px; }
        table.info { width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 15px; }
        table.info td { padding: 6px 4px; vertical-align: top; }
        table.info td.label { width: 190px; }
        .footer { margin-top: 44px; display: flex; justify-content: space-between; font-size: 14px; }
        .sign-box { text-align: center; width: 220px; }
        .sign-space { height: 70px; }
        .no-print { text-align: right; max-width: 720px; margin: 0 auto 14px; }
        .btn-print { background: #1e293b; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-family: sans-serif; font-size: 13px; }
        @media print {
            body { padding: 0; }
            .container { border: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak Dokumen</button>
    </div>

    <div class="container">
        <div class="header">
            <h2>Sistem Informasi Peminjaman Ruangan (SIRUKA)</h2>
            <p>Bukti Resmi Persetujuan Penggunaan Sarana & Prasarana Ruangan</p>
        </div>

        <div class="title">
            <h3>SURAT BUKTI PEMINJAMAN RUANGAN</h3>
            <span>Nomor: {{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}/SIRUKA/{{ $booking->tanggal_pinjam->format('m/Y') }}</span>
        </div>

        <p style="font-size: 15px; line-height: 1.6;">
            Dengan ini menerangkan bahwa permohonan peminjaman ruangan yang diajukan melalui sistem <strong>SIRUKA</strong> telah <strong>DISETUJUI</strong> dengan rincian sebagai berikut:
        </p>

        <table class="info">
            <tr>
                <td class="label">Nama Peminjam</td>
                <td>: {{ $booking->user->name }}</td>
            </tr>
            <tr>
                <td class="label">Email Peminjam</td>
                <td>: {{ $booking->user->email }}</td>
            </tr>
            <tr>
                <td class="label">Ruangan Dipinjam</td>
                <td>: <strong>{{ $booking->room->code }} - {{ $booking->room->name }}</strong> ({{ $booking->room->building }}, Lantai {{ $booking->room->floor }})</td>
            </tr>
            <tr>
                <td class="label">Tanggal Peminjaman</td>
                <td>: {{ $booking->tanggal_pinjam->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Waktu Penggunaan</td>
                <td>: {{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }} WIB</td>
            </tr>
            <tr>
                <td class="label">Keperluan Kegiatan</td>
                <td>: {{ $booking->keperluan }}</td>
            </tr>
            <tr>
                <td class="label">Status Pengajuan</td>
                <td>: <strong>DISETUJUI (APPROVED)</strong></td>
            </tr>
        </table>

        <p style="font-size: 14px; line-height: 1.6;">
            Harap surat bukti ini ditunjukkan kepada petugas pengelola ruangan sebelum kegiatan dimulai dan menjaga kebersihan serta ketertiban fasilitas selama penggunaan berlangsung.
        </p>

        <div class="footer">
            <div class="sign-box">
                <p>Peminjam,</p>
                <div class="sign-space"></div>
                <p><strong><u>{{ $booking->user->name }}</u></strong></p>
            </div>
            <div class="sign-box">
                <p>Dicetak pada {{ now()->format('d/m/Y') }}<br>Pengelola SIRUKA,</p>
                <div class="sign-space"></div>
                <p><strong><u>Admin Pengelola Ruangan</u></strong></p>
            </div>
        </div>
    </div>
</body>
</html>