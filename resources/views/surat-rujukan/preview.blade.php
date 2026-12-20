<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Surat Rujukan – KlinikQ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #111;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0d9488;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            color: #0d9488;
            letter-spacing: 1px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 14px;
        }

        .content p {
            line-height: 1.8;
            margin: 4px 0;
        }

        .signature {
            margin-top: 80px;
            text-align: right;
        }

        .signature p {
            margin: 4px 0;
        }

        .no-print {
            margin-top: 30px;
            text-align: center;
        }

        .btn {
            padding: 10px 20px;
            background: #0d9488;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #0f766e;
        }

        .link {
            margin-left: 12px;
            color: #0d9488;
            text-decoration: none;
            font-size: 14px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>KLINIKQ</h1>
        <p>Surat Rujukan Poliklinik</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
        <p><strong>Nama Pasien:</strong> {{ $data['nama_pasien'] }}</p>
        <p><strong>NIK:</strong> {{ $data['nik'] }}</p>
        <p><strong>Dirujuk ke:</strong> {{ $data['poli_tujuan'] }} — {{ $data['dokter_tujuan'] }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($data['tanggal'])->format('d M Y') }}</p>
        @if(!empty($data['catatan']))
        <p><strong>Catatan:</strong> {{ $data['catatan'] }}</p>
        @endif
    </div>

    <div class="signature">
        <p>Admin KlinikQ</p>
        <br><br><br>
        <p>____________________</p>
    </div>

    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <a class="link" href="{{ route('surat-rujukan.create') }}">Buat ulang</a>
        <a class="link" href="{{ route('reservasi.create') }}">Lanjut ke Buat Reservasi</a>
    </div>

</body>

</html>