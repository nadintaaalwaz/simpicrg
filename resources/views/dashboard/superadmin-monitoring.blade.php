<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monitoring Kehadiran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Font Awesome & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 240px;
            background-color: #600000;
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .logo img {
            max-width: 100%;
            height: auto;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 20px;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar ul li a i {
            margin-right: 10px;
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-form a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .logout-form a i {
            margin-right: 10px;
        }

        .main-content {
            flex-grow: 1;
            background-color: #f8f9fa;
            padding: 30px;
        }

        .header-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .table-responsive {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                flex-direction: row;
                justify-content: space-between;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div>
            <div class="logo">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
            </div>
            <ul>
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="#"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <a href="#" onclick="this.closest('form').submit()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header Judul -->
        <div class="header-bar">
            <a href="{{ route('dashboard.superadmin') }}" class="text-decoration-none text-dark">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="mb-0">Monitoring Kehadiran</h5>
        </div>

        <!-- Search dan Filter -->
        <div class="d-flex align-items-center mb-3 flex-wrap flex-md-nowrap gap-2">
            <input type="text" class="form-control flex-grow-1" placeholder="Search...">
            
            <select class="form-select" style="width: 180px; min-width: 120px;">
                <option selected>Filter</option>
                <option value="nama">Nama</option>
                <option value="tanggal">Tanggal</option>
            </select>
        </div>

        <!-- Tabel Dummy -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Rina Aulia</td>
                        <td>2025-07-17</td>
                        <td>08:00</td>
                        <td>17:00</td>
                        <td>Hadir</td>
                    </tr>
                    <!-- Tambahkan data dinamis di sini -->
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
