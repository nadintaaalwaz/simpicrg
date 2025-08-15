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

        /* === SIDEBAR === */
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
        
        /* === HEADER & KONTEN UTAMA === */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
            transition: margin-left 0.3s ease;
            padding-top: 80px; 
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
            transition: left 0.3s ease;
        }

        .header i {
            margin-right: 15px;
        }
        
        /* === HAMBURGER MENU & OVERLAY (MOBILE) === */
        .mobile-navbar { display: none; }
        .hamburger { font-size: 24px; cursor: pointer; }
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
        .overlay.active { display: block; }
        
        /* === STRUKTUR FILTER === */
        .filter-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            flex-grow: 1;
        }

        .search-bar-row input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .actions-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .actions-row select,
        .actions-row input {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            height: 38px;
        }

        .actions-row input[name="year"] {
            width: 90px;
        }
        
        .actions-row select.no-arrow {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: none;
        }

        .actions-row button,
        .actions-row a {
            min-width: 90px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            padding: 8px 12px;
        }

        .actions-row button {
            background-color: #007bff;
            color: white;
            border: none;
        }
        .actions-row button:hover {
            background-color: #0056b3;
        }

        .actions-row a {
            background-color: #6c757d;
            color: white;
            border: 1px solid #6c757d;
        }
        .actions-row a:hover {
            background-color: #5a6268;
        }

        .pdf-button-wrapper {
            flex-shrink: 0; 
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
            height: 38px;
            white-space: nowrap;
        }
        .btn-pdf:hover {
            background-color: #8b2c2a;
        }

        /* === TABEL === */
        .table-container {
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

        .table-responsive-wrapper table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px; /* Agar bisa scroll horizontal */
        }

        .table-responsive-wrapper th, .table-responsive-wrapper td {
            padding: 12px 15px;
            white-space: nowrap;
            text-align: left;
        }

        .table-responsive-wrapper th {
            background-color: #600000;
            color: white;
            font-weight: bold;
        }

        .table-responsive-wrapper td {
            border-bottom: 1px solid #eee;
        }
        
        .table-responsive-wrapper tbody tr:last-child td {
            border-bottom: none;
        }

        .table-responsive-wrapper td[style*="center"], 
        .table-responsive-wrapper th[style*="center"] {
            text-align: center;
        }

        /* === PAGINATION === */
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding-left: 0;
            margin: 0;
        }
        .pagination li a,
        .pagination li span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: white;
            color: #888;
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
            color: #ccc;
            background-color: #f7f7f7;
            cursor: not-allowed;
        }

        /* === RESPONSIVE (MOBILE) === */
        @media (max-width: 768px) {
            .mobile-navbar { 
            display: flex;
            background-color: #600000; /* Pastikan mobile navbar memiliki background */
            color: white;
            padding: 10px 20px;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 60px;
        }

        .sidebar { 
            left: -250px; 
        }

        .sidebar.active { 
            left: 0; 
        }

        .main-content {
            margin-left: 0;
            /* Jarak atas sekarang 60px (mobile nav) + 60px (header) = 120px */
            padding: 140px 15px 20px 15px;
        }

        .header {
            left: 0;
            /* Header sekarang berada di bawah mobile nav */
            top: 60px;
            /* Samakan padding dengan versi desktop */
            padding: 0 30px; 
        }

        .filter-container {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }

        .pdf-button-wrapper {
            align-self: flex-end;
        }

        .table-container {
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
                {{-- GANTI SELURUH BLOK INI --}}
                <div class="filter-container">
                    {{-- Form ini membungkus semua input dan tombol agar berfungsi bersama --}}
                    <form action="{{ route('superadmin.monitoring') }}" method="GET" class="filter-form" id="filter-form">
                        {{-- BARIS ATAS: HANYA KOLOM PENCARIAN LEBAR --}}
                        <div class="search-bar-row">
                            <input 
                                type="text" 
                                name="keyword" 
                                value="{{ request('keyword') }}" 
                                placeholder="Cari berdasarkan nama, divisi, atau tanggal..."
                            >
                        </div>
                        {{-- BARIS BAWAH: FILTER LAIN & TOMBOL AKSI --}}
                        <div class="actions-row">
                            <select name="month" class="no-arrow">
                                <option value="">Pilih Bulan</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ (request('month') == $i) ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                                    </option>
                                @endfor
                            </select>

                            <input type="text" name="year" placeholder="Tahun" value="{{ request('year') }}">
                            <button type="submit">Filter</button>
                            <a href="{{ route('superadmin.monitoring') }}">Reset</a>
                        </div>
                    </form>
                    
                    {{-- Tombol Unduh PDF tetap di sisi kanan --}}
                    <div class="pdf-button-wrapper">
                        <a href="{{ route('superadmin.monitoring.pdf', request()->query()) }}" class="btn-pdf" target="_blank">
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
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="keyword"]');
            const filterForm = document.getElementById('filter-form');
            let typingTimer;

            searchInput.addEventListener('keyup', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function() {
                    filterForm.submit();
                }, 500); // Kirim form setelah 0.5 detik tidak mengetik
            });
        });
    </script>
</body>
</html>
