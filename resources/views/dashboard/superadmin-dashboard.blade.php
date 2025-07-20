<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: maroon;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .nav-section {
            padding-top: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
        }

        .sidebar a:hover {
            background-color: #8b0000;
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .logo img {
            max-width: 100px;
            height: auto;
        }

        .sidebar .logout-section {
            padding: 20px;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
        }

        .topbar {
            background-color: white;
            padding: 10px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-box {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .summary-box i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: maroon;
        }

        .table thead {
            background-color: maroon;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="nav-section">
            <div class="logo">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
            </div>
                <a href="#"><i class="fas fa-home"></i> Dashboard</a>
                <a href="#"><i class="fas fa-file-alt"></i> Pengajuan</a>
                <a href="#"><i class="fas fa-chart-line"></i> Monitoring</a>
                <a href="#"><i class="fas fa-users-cog"></i> User Management</a>
        </div>
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST" class="text-center">
                @csrf
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h5>Dashboard Super Admin</h5>
            <span>Selamat datang, Super Admin</span>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="summary-box">
                    <i class="bi bi-people-fill"></i>
                    <h5>Total Karyawan</h5>
                    <p>--</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box">
                    <i class="bi bi-calendar-check-fill"></i>
                    <h5>Total Presensi</h5>
                    <p>--</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-box">
                    <i class="bi bi-calendar-x-fill"></i>
                    <h5>Total Hari Libur</h5>
                    <p>--</p>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0">Tabel Hari Libur</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Libur</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Tahun Baru</td>
                            <td>2025-01-01</td>
                            <td>
                                <form action="#" method="POST" onsubmit="return confirm('Yakin ingin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Hari Raya</td>
                            <td>2025-04-21</td>
                            <td>
                                <form action="#" method="POST" onsubmit="return confirm('Yakin ingin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
