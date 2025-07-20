<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti / Izin / Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            overflow-x: hidden;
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

        .sidebar .logo {
            width: 90%;
            margin-bottom: 20px;
        }
        
        .sidebar .logo img {
            max-width: 100%;
            height: auto;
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

        /* === PERUBAHAN PADDING DI SINI === */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 15px; /* Padding dikurangi lagi agar lebih ke kiri */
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

        .filter-search {
            margin-bottom: 20px;
        }

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
        }
        
        table thead {
            background-color: #600000;
            color: white;
        }

        table td {
            vertical-align: middle;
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
                padding: 10px; /* Padding disesuaikan lagi untuk mobile */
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
            <div class="logo">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
            </div>
            <ul>
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="#"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.superadmin') }}" class="text-decoration-none" style="color: #600000;">
                    <i class="fas fa-arrow-left"></i> 
                </a>
                PENGAJUAN CUTI / IZIN / SAKIT
            </div>

            <div class="filter-search d-flex justify-content-between">
                <input type="text" class="form-control" placeholder="Search...">
                <button class="btn btn-dark">Filter ▼</button>
            </div>

            <div class="table-container">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Keterangan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Dewi Lestari</td>
                            <td>HRD</td>
                            <td>Sakit</td>
                            <td>2025-07-19</td>
                            <td>Menunggu</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>