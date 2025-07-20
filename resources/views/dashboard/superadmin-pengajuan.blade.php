<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Cuti / Izin / Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: maroon;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .logo {
            text-align: center;
            padding: 20px;
        }

        .sidebar .logo img {
            max-width: 100px;
        }

        .sidebar nav a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar nav a:hover {
            background-color: #8b0000;
        }

        .sidebar .logout {
            padding: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
        }

        .header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: white;
            padding: 15px 20px;
            border-bottom: 1px solid #ccc;
        }

        .header-bar h5 {
            margin: 0;
        }

        .filter-search {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-container {
            margin-top: 20px;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
        }

        .form-control {
            max-width: 300px;
        }

        .btn-filter {
            background-color: maroon;
            color: white;
        }

        .btn-filter:hover {
            background-color: #8b0000;
        }

        table thead {
            background-color: maroon;
            color: white;
        }

        table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div>
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </div>
            <nav>
                <a href="#"><i class="bi bi-house"></i> Dashboard</a>
                <a href="{{ route('superadmin.pengajuan') }}"><i class="bi bi-file-earmark-text"></i> Pengajuan</a>
                <a href="#"><i class="bi bi-bar-chart"></i> Monitoring</a>
                <a href="#"><i class="bi bi-person-lines-fill"></i> User Management</a>
            </nav>
        </div>
        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-light btn-sm text-danger w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <a href="{{ route('dashboard.superadmin') }}" class="text-decoration-none text-dark">
                <i class="bi bi-arrow-left"></i> 
            </a>
            <h5 class="mb-0">PENGAJUAN CUTI / IZIN / SAKIT</h5>
            <div></div>
        </div>


        <div class="filter-search d-flex justify-content-between">
            <input type="text" class="form-control" placeholder="Search...">
            <button class="btn btn-filter">Filter ▼</button>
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
                    <!-- Tambahkan data lainnya di sini -->
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
