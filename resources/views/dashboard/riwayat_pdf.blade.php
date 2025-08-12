<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - {{ $user->nama }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif; /* Font yang umum untuk dokumen formal */
            font-size: 11px;
            color: #000;
        }
        .header, .sub-header, .period {
            text-align: center;
            font-weight: bold;
        }
        .header { font-size: 16px; margin-bottom: 5px; }
        .sub-header { font-size: 14px; margin-bottom: 2px; }
        .period { font-size: 12px; margin-bottom: 25px; }
        .info-container {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 1px;
            vertical-align: top;
        }
        .info-label {
            width: 15%;
        }
        .download-date {
            text-align: right;
        }
        .summary-container {
            margin-top: 25px;
            border: 1px solid #000;
            padding: 10px;
        }
        .summary-container table {
            width: 100%;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .main-table th, .main-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        .main-table thead th {
            background-color: #e8e8e8;
            font-weight: bold;
        }
        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('kopsurat.jpg') }}" style="width: 100%; height: auto;">
    </div>
    <div class="sub-header">REKAP ABSENSI KARYAWAN CANDRATAMA GRANITES</div>
    <div class="period">{{ $period }}</div>
    <div class="info-container">
        <table style="width: 100%;">
            <tr>
                <td style="width: 60%;">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Nama Lengkap</td>
                            <td>: {{ $user->nama }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Divisi</td>
                            <td>: {{ $user->division->name ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 40%;" class="download-date">
                    Kediri, {{ $tanggalDownload }}
                </td>
            </tr>
        </table>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Tanggal/Bulan</th>
                <th style="width: 15%;">Hari Kerja</th>
                <th style="width: 15%;">Jam Masuk</th>
                <th style="width: 15%;">Jam Keluar</th>
                <th>Status Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @php $counter = 1; @endphp
            @forelse ($dailyRecords as $record)
                @php
                    // Lewati hari libur di PDF agar lebih ringkas
                    if (in_array($record->status_kehadiran, ['Libur Nasional', 'Libur Akhir Pekan'])) {
                        continue;
                    }
                @endphp
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td class="text-left">{{ \Carbon\Carbon::parse($record->tanggal)->isoFormat('D MMMM YYYY') }}</td>
                    <td>24</td> 
                    <td>{{ $record->jam_masuk ? \Carbon\Carbon::parse($record->jam_masuk)->format('H:i') : '-' }}</td>
                    <td>{{ $record->jam_keluar ? \Carbon\Carbon::parse($record->jam_keluar)->format('H:i') : '-' }}</td>
                    <td>{{ $record->status_kehadiran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data absensi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="summary-container">
        <table>
            <tr>
                <td style="width: 20%;"><strong>Total Kehadiran</strong>: {{ $summary['hadir'] ?? 0 }} hari</td>
                <td style="width: 20%;"><strong>Tidak Hadir</strong>: {{ $summary['tidak_hadir'] ?? 0 }} hari</td>
                <td style="width: 20%;"><strong>Izin</strong>: {{ $summary['izin'] ?? 0 }} hari</td>
                <td style="width: 20%;"><strong>Sakit</strong>: {{ $summary['sakit'] ?? 0 }} hari</td>
                <td style="width: 20%;"><strong>Cuti</strong>: {{ $summary['cuti'] ?? 0 }} hari</td>
            </tr>
        </table>
    </div>
</body>
</html>