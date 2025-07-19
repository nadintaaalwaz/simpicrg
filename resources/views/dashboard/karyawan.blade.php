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
            width: 250px;
            background-color: #6A1B1A;
            color: white;
            padding: 20px 0;
            height: 100vh;
        }

        .sidebar img {
            display: block;
            margin: 0 auto 20px;
            width: 100px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 12px 20px;
            font-size: 16px;
        }

        .sidebar ul li:hover {
            background-color: #8b2c2a;
            cursor: pointer;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar form.logout-form {
            margin-top: 100px;
            padding: 0 20px;
        }

        .sidebar form.logout-form button {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            padding: 12px 0;
            text-align: left;
            width: 100%;
        }

        .mobile-navbar {
            display: none;
            background-color: #6A1B1A;
            padding: 15px 20px;
            color: white;
            font-size: 24px;
            position: relative;
            z-index: 2;
        }

        .toggle-btn {
            cursor: pointer;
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

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -250px;
                top: 0;
                bottom: 0;
                transition: left 0.3s ease;
                z-index: 1;
            }

            .sidebar.active {
                left: 0;
            }

            .mobile-navbar {
                display: block;
            }

            .container {
                flex-direction: column;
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
        <div class="sidebar">
            @include('dashboard.karyawan')
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <ul>
                <li><i class="fas fa-home"></i> Dashboard</li>
                <li><i class="fas fa-pen"></i> Presensi</li>
                <li><i class="fas fa-file-alt"></i> Pengajuan</li>
                <li><i class="fas fa-history"></i> Riwayat</li>
                <li><i class="fas fa-user"></i> Profile</li>
            </ul>

            <!-- Logout Form -->
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Navbar Mobile -->
        <div class="mobile-navbar">
            <i class="fas fa-bars toggle-btn"></i>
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

    <!-- Script Toggle -->
    <script>
        const toggleBtn = document.querySelector('.toggle-btn');
        const sidebar = document.querySelector('.sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        document.addEventListener('click', function (e) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>
