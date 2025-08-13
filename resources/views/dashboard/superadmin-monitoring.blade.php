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
            padding-top: 90px !important;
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
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table-responsive-wrapper {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 500px; /* atur tinggi area tabel */
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive-wrapper table {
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
        select.no-arrow {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: none;
            background-color: white;
            border: 1px solid #ccc;
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 8px;
            color: #333;
            cursor: pointer;
            padding-right: 30px;
        }
        /* Styling Pagination Laravel (Bootstrap-4) */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding-left: 0;
        }

        .pagination li {
            display: inline-block;
        }

        .pagination li a,
        .pagination li span {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: white;
            color: #600000;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination li a:hover {
            background-color: #600000;
            color: white;
        }

        .pagination .active span {
            background-color: #600000;
            color: white;
            border-color: #600000;
        }

        .pagination .disabled span {
            color: #aaa;
            background-color: #f2f2f2;
            cursor: not-allowed;
}


        @media (max-width: 768px) {
            .mobile-navbar {
                display: flex;

            }

            .sidebar {
                left: -250px;
                height: 100%;
                overflow-y: auto;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 130px 15px 15px 15px; /* jarak dari navbar + header */
                flex: 1;
                min-height: calc(100vh - 130px); /* biar area scroll cukup */
                overflow-y: auto;

            .header {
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

            .search-filter {
                margin-top: 50px !important;  
            }
        }

            .filter-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
                margin-bottom: 20px;
            }

            .filter-form {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            .filter-form select,
            .filter-form button,
            .filter-form a {
                padding: 8px 12px;
                font-size: 14px;
                border-radius: 8px;
                border: 1px solid #ccc;
                background-color: white;
                color: #333;
                cursor: pointer;
                text-decoration: none;
            }

            .filter-form button {
                background-color: #007bff;
                color: white;
                border: none;
            }

            .filter-form a {
                background-color: #6c757d;
                color: white;
            }

            .btn-pdf {
                background-color: #600000;
                color: white;
                padding: 8px 12px;
                border-radius: 8px;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 14px;
            }
        }
            /* Style tombol filter, reset, dan unduh PDF khusus desktop */
        @media (min-width: 769px) {
            .filter-container {
                display: flex;
                justify-content: space-between; /* Filter di kiri, PDF di kanan */
                align-items: center;
                gap: 10px;
                margin-bottom: 20px;
            }

            .filter-form {
                display: flex;
                gap: 10px;
                align-items: center;
            }

            /* Samakan ukuran Filter & Reset */
            .filter-form button,
            .filter-form a {
                min-width: 90px; /* biar lebarnya konsisten */
                height: 38px;    /* samakan tinggi */
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 8px;
                font-size: 14px;
                text-decoration: none;
                cursor: pointer;
            }

            .filter-form button {
                background-color: #007bff;
                color: white;
                border: none;
            }

            .filter-form a {
                background-color: #6c757d;
                color: white;
            }

            .btn-pdf {
                background-color: #600000;
                color: white;
                padding: 8px 16px;
                border-radius: 8px;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 14px;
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
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Perizinan</a></li>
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

            <!-- Presensi Harian -->
            <div id="harian" class="tab-content active">
                <div class="search-filter" style="margin-bottom: 20px;">
                    <input type="text" id="searchHarian" placeholder="Cari berdasarkan nama, divisi, atau tanggal..." style="padding: 10px; width: 100%; border-radius: 8px; border: 1px solid #ccc; font-size: 16px;">
                </div>

                <div class="filter-container">
                    <form action="{{ route('superadmin.monitoring') }}" method="GET" class="filter-form">
                        <select name="month" class="no-arrow">
                            <option value="">Pilih Bulan</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ (request('month') == $i) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>

                        <input type="text" name="year" placeholder="Masukkan Tahun"
                            value="{{ request('year') }}"
                            style="border: 1px solid #ccc; border-radius: 8px; padding: 8px 12px; font-size: 14px; width: 120px;">

                        <button type="submit">Filter</button>
                        <a href="{{ route('superadmin.monitoring') }}">Reset</a>
                    </form>
                    <div>
                        <a href="{{ route('superadmin.monitoring.pdf', ['month' => request('month'), 'year' => request('year')]) }}" class="btn-pdf" target="_blank" style="margin-left: auto;">
                            <i class="fas fa-file-pdf"></i> Unduh PDF
                        </a>
                    </div>
                </div>
                <div class="table-container">
                    <div class="table-responsive-wrapper">
                        <table id="tabelHarian">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Divisi</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($presensiHarian as $harian)
                                    <tr>
                                        <td>{{ $harian->user->nama ?? 'User tidak ditemukan' }}</td>
                                        <td>{{ $harian->user->division->name ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($harian->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($harian->jam_masuk)->format('H:i') }}</td>
                                        <td>{{ $harian->jam_keluar ? \Carbon\Carbon::parse($harian->jam_keluar)->format('H:i') : '-' }}</td>
                                        <td>{{ $harian->status_kehadiran }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center;">Tidak ada data presensi harian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if ($presensiHarian->hasPages())
                            <div style="margin-top: 15px; display: flex; justify-content: center;">
                                {{ $presensiHarian->links('pagination::bootstrap-4') }}
                            </div>
                        @endif
                    </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            setupSearch('searchHarian', 'tabelHarian');
        });
    </script>
</body>
</html>
