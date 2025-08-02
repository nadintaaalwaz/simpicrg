<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Presensi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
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

        .sidebar ul li a:hover, .sidebar ul li a.active {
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
            margin-right: 15px;
        }
        
        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .table-responsive-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch; 
        }
        
        .table-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .table-actions input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 100%;
            font-size: 14px;
            margin-top: 5px;
        }

        .table-actions button {
            background-color: #600000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .tab-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: #f3f1f1;
            background-color: #600000;
            transition: background-color 0.3s, color 0.3s;
        }
        .tab-buttons {
            margin-bottom: 10px;
        }
        .tab-buttons button.active {
            background-color: #8b2c2a;
            color: #f3f1f1;
        }

        .table-container p {
            margin-bottom: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            white-space: nowrap;
        }

        th {
            background-color: #600000;
            color: white;
            font-weight: bold;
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
                <li><a href="{{ route('dashboard.dashboard_karyawan') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('presensi.index') }}"><i class="fas fa-pen"></i> Presensi</a></li>
                <li><a href="{{ route('pengajuan-karyawan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('riwayat') }}" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                RIWAYAT PRESENSI
            </div>

            <div class="tab-buttons">
                <button class="active" onclick="showTab('harian')" id="btn-harian">Presensi Harian</button>
                <button onclick="showTab('kegiatan')" id="btn-kegiatan">Presensi Kegiatan</button>
            </div>

            <div id="search-harian" class="table-actions" style="display: block;">
                
                <input type="text" id="searchHarian" placeholder="Search..." onkeyup="filterTable('harian', this.value)">
            </div>
            <div id="search-kegiatan" class="table-actions" style="display: none;">
                
                <input type="text" id="searchKegiatan" placeholder="Search..." onkeyup="filterTable('kegiatan', this.value)">
            </div>

            <div class="table-container">
                <div id="harian" class="tab-content">
                    <p>Menampilkan Seluruh Riwayat Presensi Harian</p>
                    <div class="table-responsive-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Divisi</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Status Kehadiran</th>
                                    <th>Jam Keluar</th>
                                    <th>Foto Masuk</th>
                                    <th>Foto Keluar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($presensiHarian as $harian)
                                <tr>
                                    <td>{{ $harian->user->nama }}</td>
                                    <td>{{ $harian->user->division->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($harian->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($harian->jam_masuk)->format('H:i') }}</td>
                                    <td>{{ $harian->status_kehadiran ?? '-' }}</td>
                                    <td>{{ $harian->jam_keluar ? \Carbon\Carbon::parse($harian->jam_keluar)->format('H:i') : '-' }}</td>
                                    <td>
                                        @if ($harian->foto_masuk)
                                            <a href="{{ asset('storage/' . $harian->foto_masuk) }}" target="_blank" style="color: #600000; text-decoration: none;">Lihat Foto</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($harian->foto_keluar)
                                            <a href="{{ asset('storage/' . $harian->foto_keluar) }}" target="_blank" style="color: #600000; text-decoration: none;">Lihat Foto</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7">Tidak ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

    <div id="kegiatan" class="tab-content" style="display: none;">
        <p>Menampilkan Seluruh Riwayat Presensi Kegiatan</p>
        <div class="table-responsive-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Divisi</th>
                        <th>Tanggal</th>
                        <th>Waktu Kegiatan</th>
                        <th>Deskripsi Kegiatan</th>
                        <th>Foto</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($presensiKegiatan as $kegiatan)
                    <tr>
                        <td>{{ $kegiatan->user->nama }}</td>
                        <td>{{ $kegiatan->user->division->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $kegiatan->waktu_kegiatan }}</td>
                        <td>{{ $kegiatan->deskripsi_kegiatan }}</td>
                        <td>
                            @if ($kegiatan->foto)
                                <a href="{{ asset('storage/' . $kegiatan->foto) }}" target="_blank" style="color: #600000; text-decoration: none;">Lihat Foto</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if ($kegiatan->latitude && $kegiatan->longitude)
                                <a href="https://www.google.com/maps?q={{ $kegiatan->latitude }},{{ $kegiatan->longitude }}" target="_blank" style="color: #60000-0; text-decoration: none;">
                                    Lihat Lokasi
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

                <!-- Tabel Presensi Kegiatan -->
                <div id="kegiatan" class="tab-content" style="display: none;">
                    <p>Menampilkan Seluruh Riwayat Presensi Kegiatan</p>
                    <div class="table-responsive-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Divisi</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Kegiatan</th>
                                    <th>Deskripsi Kegiatan</th>
                                    <th>Foto</th>
                                    <th>Lokasi</th> </tr>
                            </thead>
                            <tbody>
                                @forelse ($presensiKegiatan as $kegiatan)
                                <tr>
                                    <td>{{ $kegiatan->user->nama }}</td>
                                    <td>{{ $kegiatan->user->division->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ $kegiatan->waktu_kegiatan }}</td>
                                    <td>{{ $kegiatan->deskripsi_kegiatan }}</td>
                                    <td>
                                        @if ($kegiatan->foto)
                                            <img src="{{ asset('storage/' . $kegiatan->foto) }}" alt="Foto Kegiatan" width="50">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td> @if ($kegiatan->latitude && $kegiatan->longitude)
                                            <a href="https://www.google.com/maps?q={{ $kegiatan->latitude }},{{ $kegiatan->longitude }}" target="_blank" style="color: #600000; text-decoration: none;">
                                                <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7">Tidak ada data</td></tr> @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        function showTab(tab) {
            const harian = document.getElementById('harian');
            const kegiatan = document.getElementById('kegiatan');
            const searchHarian = document.getElementById('search-harian');
            const searchKegiatan = document.getElementById('search-kegiatan');
            const btnHarian = document.getElementById('btn-harian');
            const btnKegiatan = document.getElementById('btn-kegiatan');

            if (tab === 'harian') {
                harian.style.display = 'block';
                kegiatan.style.display = 'none';
                searchHarian.style.display = 'block';
                searchKegiatan.style.display = 'none';
                btnHarian.classList.add('active');
                btnKegiatan.classList.remove('active');
            } else {
                harian.style.display = 'none';
                kegiatan.style.display = 'block';
                searchHarian.style.display = 'none';
                searchKegiatan.style.display = 'block';
                btnHarian.classList.remove('active');
                btnKegiatan.classList.add('active');
            }
        }

        function normalizeDate(text) {
            // Mengembalikan format date yang disederhanakan untuk pencocokan
            const parts = text.split("-");
            if (parts.length === 3) {
                const [day, month, year] = parts;
                return `${year}-${month}-${day}`; // jadikan yyyy-mm-dd
            }
            return text;
        }

        function filterTable(tab, searchValue) {
            const table = document.querySelector(`#${tab} table tbody`);
            const rows = table.querySelectorAll('tr');
            const search = searchValue.toLowerCase().trim();

            rows.forEach(row => {
                const dateCell = row.cells[2];
                if (dateCell) {
                    const dateText = (dateCell.textContent || dateCell.innerText).toLowerCase().trim();
                    const normalized = normalizeDate(dateText);
                    const showRow =
                        dateText.includes(search) ||
                        normalized.includes(search) ||
                        search === "";
                    row.style.display = showRow ? "" : "none";
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            showTab('harian'); 
        });
    </script>
</body>
</html>
