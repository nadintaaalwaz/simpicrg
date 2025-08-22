<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi - {{ $bulan ?? 'Agustus 2025' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
        }

        .kop-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .kop-header img {
            width: 100%;        /* Lebar penuh */
            height: auto;       /* Jaga proporsi gambar */
            display: block;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
            font-size: 14px;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            color: #000;
        }

        th {
            background-color: #e8e8e8;
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="kop-header">
        <img src="{{ public_path('kopsurat.jpg') }}" alt="Kop Surat">
    </div>

    <div class="title">REKAP ABSENSI KARYAWAN CANDRATAMA GRANITES</div>
    <div class="subtitle">{{ $labelBulan }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 25%;">Nama</th>
                <th style="width: 10%;">Hari Kerja</th>
                <th style="width: 10%;">Sakit</th>
                <th style="width: 10%;">Izin</th>
                <th style="width: 10%;">Cuti</th>
                <th style="width: 20%;">Tanpa Keterangan</th>
                <th style="width: 10%;">Total Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $data['nama'] }}</td>
                    <td>24</td>
                    <td>{{ $data['sakit'] }}</td>
                    <td>{{ $data['izin'] }}</td>
                    <td>{{ $data['cuti'] }}</td>
                    <td>{{ $data['tanpa_keterangan'] }}</td>
                    <td>{{ $data['total_kehadiran'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
