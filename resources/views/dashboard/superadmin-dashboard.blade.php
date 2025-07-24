<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin</title>
    <!-- Menggunakan Bootstrap & Font Awesome yang konsisten -->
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
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            overflow-x: hidden;
        }

        .container-fluid {
            display: flex;
            min-height: 100vh;
            padding: 0;
        }

        /* === Menggunakan Semua Gaya Navigasi dari Template Riwayat === */
        .sidebar {
            width: 250px;
            background-color: #600000; /* Warna disamakan */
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
            margin-bottom: 28px;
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

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 0; /* Dihapus agar topbar menempel */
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

        /* === Gaya Konten Super Admin (Tidak Diubah) === */
        .topbar {
            background-color: white;
            padding: 10px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .content-wrapper {
            padding: 30px; /* Padding untuk konten di bawah topbar */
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
            color: #600000;
        }

        .table thead {
            background-color: #600000;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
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
            }
            .topbar {
                display: none; /* Sembunyikan topbar di mobile, karena sudah ada mobile-navbar */
            }
            .content-wrapper {
                padding: 20px;
                padding-top: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar Mobile dari Template Riwayat -->
    <div class="mobile-navbar">
        <div class="hamburger" onclick="toggleSidebar()">&#9776;</div>
    </div>

    <!-- Overlay dari Template Riwayat -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <div class="container-fluid">
        <!-- Sidebar dari Template Riwayat -->
        <div class="sidebar" id="sidebar">
            <div class="logo">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
            </div>
            <ul>
                <li><a href="{{route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Konten Super Admin (Tidak Diubah) -->
        <div class="main-content">
            <div class="topbar">
                <h5>Dashboard Super Admin</h5>
                <span>Selamat datang, Super Admin</span>
            </div>
            
            <div class="content-wrapper">
                <div class="row">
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
        </div>
    </div>
    
    <!-- Script dari Template Riwayat -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>