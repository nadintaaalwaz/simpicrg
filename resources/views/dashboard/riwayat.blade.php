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
            padding: 80px 30px 30px 30px;
            flex: 1;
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
            position: fixed;
            top: 0;
            left: 250px; 
            right: 0;
            height: 60px;
            background-color: #f2f2f2;
            z-index: 100;
            padding: 0 30px;
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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

        .content-card {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .table-responsive-wrapper {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 500px;
            -webkit-overflow-scrolling: touch; 
        }

        .search-container {
            margin-bottom: 15px;
        }

        .actions-container {
            margin-bottom: 20px;
        }

        .search-container input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px; 
        }

        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-grow: 1;
        }

        .filter-form select, 
        .filter-form input[type="number"], 
        .filter-form button, 
        .filter-form a {
            height: 38px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .filter-form button, .filter-form a {
            height: 38px;
            min-width: 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px; 
            font-size: 14px;
            text-decoration: none;
        }

        .filter-form select {
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 30px; 
            background-image: none;
        }

        .filter-form button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .filter-form a {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
        }

        .table-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px; 
        }

        .search-wrapper {
            flex: 1; 
            min-width: 200px; 
        }

        .table-actions input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            width: 100%;
            font-size: 14px;
        }

        .btn-pdf {
            background-color: #600000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none; 
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap; 
        }
        
        .btn-pdf:hover {
            background-color: #8b2c2a;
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
        
        .select-wrapper {
            position: relative;
            display: inline-block;
        }
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding-left: 0;
            margin-top: 20px;
        }

        .pagination li {
            display: inline-block;
        }

        .pagination li a,
        .pagination li span {
            display: inline-flex; /* Menggunakan flex untuk alignment */
            justify-content: center;
            align-items: center;
            width: 40px; /* Lebar tombol */
            height: 40px; /* Tinggi tombol */
            border-radius: 8px; /* Sudut lebih bulat */
            border: 1px solid #ddd;
            background-color: white;
            color: #600000;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination li a:hover {
            background-color: #f0f0f0;
            border-color: #ccc;
        }

        .pagination .active span {
            background-color: #600000;
            color: white;
            border-color: #600000;
        }

        .pagination .disabled span {
            color: #aaa;
            background-color: #f7f7f7;
            border-color: #ddd;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .filter-form button,
            .filter-form a {
                min-width: 90px; /* Menentukan lebar minimal tombol */
                height: 38px;    /* Menentukan tinggi tombol */
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 8px 12px; /* Menyesuaikan padding agar pas */
            }

            .filter-form select, .filter-form input[type="number"] {
                height: 38px; /* Menyamakan tinggi input dan select */
            }
            .mobile-navbar {
                display: flex;
                z-index: 1001;
            }
            .sidebar {
                left: -250px;
                height: 100%;
                overflow-y: auto;
            }
            .sidebar.active {
                left: 0;
            }
            .header{
                position: fixed;
                top: 60px;
                left: 0;
                right: 0;
                height: 60px;
                display: flex;
                align-items: center;
                padding: 0 20px;
                background-color: #f2f2f2;
                border-bottom: 1px solid #ddd;
                z-index: 999;
            }
            .main-content {
                margin-left: 0;
                padding: 130px 15px 15px 15px; /* jarak dari navbar + header */
                flex: 1;
                min-height: calc(100vh - 130px); /* biar area scroll cukup */
                overflow-y: auto;
            }
            .actions-container {
            margin-bottom: 20px;
            }
            .content-card {
                padding: 15px;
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
                <li><a href="{{ route('pengajuan-karyawan') }}"><i class="fas fa-file-alt"></i> Perizinan</a></li>
                <li><a href="{{ route('riwayat') }}" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="header">
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                RIWAYAT PRESENSI
            </div>

        <div class="main-content">
            <div class="actions-container">
                <div class="search-container">
                    <input type="text" id="searchHarian" placeholder="Cari di tabel berdasarkan nama atau tanggal..." onkeyup="filterTable('harian', this.value)">
                </div>

                <div class="filter-container">
                    <form action="{{ route('riwayat') }}" method="GET" class="filter-form">
                    <div class="select-wrapper">  
                        <select name="month">
                            <option value="">Pilih Bulan</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ (request('month') == $i) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="select-wrapper">
                        <input type="number" name="year" placeholder="Masukkan Tahun" 
                            value="{{ request('year') }}" min="1900" max="2100" 
                            style="padding: 10px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px;">
                    </div>

                        <button type="submit">Filter</button>
                        <a href="{{ route('riwayat') }}">Reset</a>
                    </form>
                    
                    <a href="{{ route('riwayat.pdf', ['month' => request('month'), 'year' => request('year')]) }}" class="btn-pdf" target="_blank">
                        <i class="fas fa-file-pdf"></i>
                        Unduh PDF
                    </a>
                </div>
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
                                    @php
                                        // Menentukan style baris berdasarkan status
                                        $rowStyle = '';
                                        if ($harian->status_kehadiran == 'Tidak Hadir') {
                                            $rowStyle = 'background-color: #f8d7da; color: #721c24;'; // Merah muda
                                        } elseif (in_array($harian->status_kehadiran, ['Izin', 'Sakit', 'Cuti'])) {
                                            $rowStyle = 'background-color: #fff3cd; color: #664d03;'; // Kuning muda
                                        }
                                    @endphp
                                    <tr style="{{ $rowStyle }}">
                                        <td>{{ $harian->user->nama }}</td>
                                        <td>{{ $harian->user->division->name ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($harian->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ $harian->jam_masuk ? \Carbon\Carbon::parse($harian->jam_masuk)->format('H:i') : '-' }}</td>
                                        <td style="font-weight: bold;">{{ $harian->status_kehadiran ?? '-' }}</td>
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
                                    <tr><td colspan="8">Tidak ada data untuk periode yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if ($presensiHarian->hasPages())
                            <div class="pagination-wrapper" style="margin-top: 20px; display: flex; justify-content: center;">
                                {{ $presensiHarian->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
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

        function normalizeDate(text) {
            const parts = text.split("-");
            if (parts.length === 3) {
                const [day, month, year] = parts;
                return `${year}-${month}-${day}`; 
            }
            return text;
        }

        function filterTable(tab, searchValue) {
            const table = document.querySelector(`#${tab} table tbody`);
            const rows = table.querySelectorAll('tr');
            const search = searchValue.toLowerCase().trim();

            rows.forEach(row => {
                if (row.cells.length > 1) {
                    const nameCell = row.cells[0];
                    const dateCell = row.cells[2];

                    const nameText = (nameCell.textContent || nameCell.innerText).toLowerCase().trim();
                    const dateText = (dateCell.textContent || dateCell.innerText).toLowerCase().trim();
                    const normalizedDate = normalizeDate(dateText);

                    const showRow = 
                        nameText.includes(search) || 
                        dateText.includes(search) || 
                        normalizedDate.includes(search) ||
                        search === "";
                    
                    row.style.display = showRow ? "" : "none";
                }
            });
        }
    </script>
</body>
</html>