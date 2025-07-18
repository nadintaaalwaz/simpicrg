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
        }

        .title {
            font-size: 24px;
            color: #600000;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .title i {
            margin-right: 10px;
        }

        .search-bar {
            margin: 10px 0 20px 0;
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
                width: 100%;
                text-align: center;
            }

            .main {
                padding: 20px;
            }

            table {
                width: 95%;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <ul>
                <li><i class="fas fa-home"></i> Dashboard</li>
                <li>
                    <a href="{{ route('presensi.index') }}">
                        <i class="fas fa-pen"></i> Presensi
                    </a>
                </li>
                <li><i class="fas fa-file-alt"></i> Pengajuan</li>
                <li><i class="fas fa-history"></i> Riwayat</li>
                <li><i class="fas fa-user"></i> Profile</li>
            </ul>

            <!-- ✅ Form logout -->
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 100px;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main">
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
</body>
</html>
