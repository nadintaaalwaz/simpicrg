<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background-color: #600000;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            transform: translateX(0);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar.hide {
            transform: translateX(-100%);
        }

        .sidebar img {
            width: 120px;
            margin: 0 auto 30px;
            display: block;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 20px 0;
            font-size: 16px;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
        }

        .main {
            flex: 1;
            background-color: #eee;
            padding: 30px;
            margin-left: 240px;
            transition: margin-left 0.3s ease;
        }

        .main.full {
            margin-left: 0;
        }

        .hamburger {
            display: none;
            font-size: 24px;
            color: #600000;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .title {
            font-size: 24px;
            color: #600000;
            font-weight: bold;
            display: flex;
            align-items: center;
            margin-left: 20px ;
        }

        .title i {
            margin-right: 10px;
        }

        .search-bar {
            margin: 10px 20px 20px 20px;
        }

        .search-bar input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .welcome {
            margin-top: 10px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            margin-left: 20px;
        }

        .table-container {
            margin-top: 60px;
            display: flex;
            justify-content: center;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            background-color: #fff;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #600000;
            color: white;
        }

        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                transform: translateX(-100%);
                width: 240px;
                height: 100vh;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .hamburger {
                display: block;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            table {
                width: 100%;
                font-size: 14px;
            }
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .sidebar ul li a:hover {
            background-color: #8B0000;
        }

        .sidebar ul li i {
            width: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <ul>
                <li>
                    <a href="#">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('presensi.index') }}">
                        <i class="fas fa-pen"></i> Presensi
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-file-alt"></i> Pengajuan
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-history"></i> Riwayat
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-user"></i> Profile
                    </a>
                </li>
            </ul>

            <form action="{{ route('logout') }}" method="POST" style="margin-top: 100px;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer; display: flex; align-items: center; padding: 10px; border-radius: 8px;">
                    <i class="fas fa-sign-out-alt" style="margin-right: 10px;"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main" id="main">
            <div class="hamburger" id="hamburger"><i class="fas fa-bars"></i></div>

            <div class="title">
                DASHBOARD KARYAWAN
            </div>

            <div class="search-bar">
                <input type="text" placeholder="Search...">
            </div>

            <div class="welcome">
                HALO SELAMAT DATANG ({{ strtoupper($nama) }}) DI WEBSITE SIMPI-CRG
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>TANGGAL HARI INI</th>
                            <th>JAM MASUK</th>
                            <th>JAM KELUAR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</td>
                            <td>08:00</td>
                            <td>17:00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const hamburger = document.getElementById('hamburger');
        const main = document.getElementById('main');

        // Tampilkan / sembunyikan sidebar saat hamburger diklik
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation(); // mencegah event bubbling
            sidebar.classList.toggle('show');
        });

        // Sembunyikan sidebar saat klik di luar sidebar
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !hamburger.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>
