<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi - Agustus 2025</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 30px;
        }

        .header {
            text-align: center;
        }

        .logo {
            text-align: center;
            margin-bottom: 5px;
        }

        .logo img {
            width: 200px;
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
            border: 1px solid #eee6e5ff;
            padding: 6px;
            text-align: center;
        }

        th {
            background-color: #eee6e5ff;
            color: #fff;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="logo">
        <img src="{{ public_path('storage/simpi.png') }}" alt="Logo">
    </div>

    <div class="title">REKAP ABSENSI KARYAWAN CANDRATAMA GRANITES</div>
    <div class="subtitle">AGUSTUS 2025</div>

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
                    <td>{{ $data['hari_kerja'] }}</td>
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