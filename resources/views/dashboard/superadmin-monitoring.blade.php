<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Presensi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #600000;
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1001;
            transition: left 0.3s ease;
        }

        .sidebar img {
            width: 90%;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            width: 100%;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            border-radius: 10px;
            transition: background 0.3s;
            font-size: 16px;
        }

        .sidebar ul li a:hover {
            background-color: #8b2c2a;
        }

        .sidebar ul li i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .logout-form {
            margin-top: auto;
            width: 100%;
        }

        .logout-form button {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            padding: 12px 20px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            border-radius: 10px;
            transition: background 0.3s;
        }

        .logout-form button:hover {
            background-color: #8b2c2a;
        }

        .logout-form i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        .mobile-navbar {
            display: none;
            background-color: #600000;
            padding: 10px 20px;
            align-items: center;
            justify-content: space-between;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 60px;
        }

        .hamburger {
            font-size: 24px;
            cursor: pointer;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-color: rgba(0,0,0,0.5);
            display: none;
            z-index: 1000;
        }

        .overlay.active {
            display: block;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
        }

        .header i {
            margin-right: 10px;
        }

        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-buttons button {
            padding: 10px 20px;
            border: none;
            background-color: #600000;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .tab-buttons button.active {
            background-color: #8b2c2a;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #600000;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            background-color: #fff;
            border-bottom: 1px solid #ccc;
        }

        @media (max-width: 768px) {
            .mobile-navbar {
                display: flex;
            }

            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
                padding-top: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-navbar">
        <div class="hamburger" onclick="toggleSidebar()">&#9776;</div>
    </div>

    <div class="overlay" onclick="toggleSidebar()"></div>

    <div class="container">
        <div class="sidebar" id="sidebar">
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <ul>
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.superadmin') }}" style="margin-right: 10px; color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Monitoring Presensi
                </a>
            </div>

            <div class="tab-buttons">
                <button class="active" onclick="showTab('harian')">Presensi Harian</button>
                <button onclick="showTab('kegiatan')">Presensi Kegiatan</button>
            </div>

            <!-- Tambahkan pada file dashboard-monitoring.blade.php: -->
<!-- Fokus perubahan hanya pada bagian bawah tombol tab -->

<!-- Tambahkan di bawah .tab-buttons dan di atas setiap tabel -->
<!-- Presensi Harian -->
        <div id="harian" class="tab-content active">
            <div class="search-filter" style="margin-bottom: 20px;">
                <input type="text" id="searchHarian" placeholder="Cari nama, divisi, atau tanggal..." style="padding: 10px; width: 100%; border-radius: 8px; border: 1px solid #ccc; font-size: 16px;">
            </div>
            <div class="table-container">
                <table id="tabelHarian">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($presensiHarian as $harian)
                        <tr>
                            {{-- Pastikan relasi user ada sebelum mengakses propertinya --}}
                            <td>{{ $harian->user->nama ?? 'User tidak ditemukan' }}</td>
                            {{-- Akses nama divisi melalui relasi user lalu division --}}
                            <td>{{ $harian->user->division->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($harian->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($harian->jam_masuk)->format('H:i') }}</td>
                            <td>{{ $harian->jam_keluar ? \Carbon\Carbon::parse($harian->jam_keluar)->format('H:i') : '-' }}</td>
                            <td>{{ $harian->status_kehadiran }}</td>
                            <td>{{ $harian->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">Tidak ada data presensi harian.</td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>
        </div>

        <!-- Presensi Kegiatan -->
        <div id="kegiatan" class="tab-content">
            <div class="search-filter" style="margin-bottom: 20px;">
                <input type="text" id="searchKegiatan" placeholder="Cari nama, divisi, tanggal, kegiatan..." style="padding: 10px; width: 100%; border-radius: 8px; border: 1px solid #ccc; font-size: 16px;">
            </div>
            <div class="table-container">
                <table id="tabelKegiatan">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Tanggal</th>
                            <th>Waktu Kegiatan</th>
                            <th>Kegiatan</th>
                            <th>Foto</th>
                            <th>Gmaps</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($presensiKegiatan as $kegiatan)
                        <tr>
                            <td>{{ $kegiatan->user->nama ?? 'User tidak ditemukan' }}</td>
                            <td>{{ $kegiatan->user->division->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $kegiatan->waktu_kegiatan }}</td>
                            <td>{{ $kegiatan->deskripsi_kegiatan }}</td>
                            <td>
                                @if ($kegiatan->foto)
                                    <img src="{{ asset('storage/' . $kegiatan->foto) }}" alt="Foto Kegiatan" width="100">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($kegiatan->latitude && $kegiatan->longitude)
                                    <a href="https://www.google.com/maps?q={{ $kegiatan->latitude }},{{ $kegiatan->longitude }}" target="_blank">Lihat Lokasi</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">Tidak ada data presensi kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>
        </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        function showTab(tabId) {
            const contents = document.querySelectorAll('.tab-content');
            const buttons = document.querySelectorAll('.tab-buttons button');

            contents.forEach(c => c.classList.remove('active'));
            buttons.forEach(b => b.classList.remove('active'));

            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }
        function setupSearch(inputId, tableId) {
            const searchInput = document.getElementById(inputId);
            const table = document.getElementById(tableId);
            const rows = table.getElementsByTagName("tr");

            searchInput.addEventListener("keyup", function() {
                const filter = searchInput.value.toLowerCase();
                // Loop melalui semua baris tabel (mulai dari 1 untuk lewati header)
                for (let i = 1; i < rows.length; i++) {
                    const cells = rows[i].getElementsByTagName("td");
                    let found = false;
                    for (let j = 0; j < cells.length; j++) {
                        if (cells[j]) {
                            if (cells[j].innerHTML.toLowerCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    if (found) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            });
        }

        // Inisialisasi fungsi pencarian untuk kedua tabel
        document.addEventListener('DOMContentLoaded', function() {
            setupSearch('searchHarian', 'tabelHarian');
            setupSearch('searchKegiatan', 'tabelKegiatan');
        });
    </script>
</body>
</html>
