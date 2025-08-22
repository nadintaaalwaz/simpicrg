<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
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

        .main-content {
            margin-left: 250px;
            padding: 80px 30px 30px 30px;
            flex: 1;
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

        .search-filter {
            margin-bottom: 15px;
        }

        .search-filter input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table-responsive-wrapper {
            max-height: calc(100vh - 250px); /* sesuaikan 250px dengan total tinggi header + search */
            overflow-y: auto;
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
            vertical-align: middle;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-hapus {
            background-color: #b30000;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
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
        
        .alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: .25rem; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }

        @media (min-width: 769px) {
            .add-admin-button {
                justify-content: flex-start !important;
            }

            .search-filter {
                margin-top: 5px !important; /* Perpendek jarak antara header dan search */
            }
        }

        @media (max-width: 768px) {
            .mobile-navbar {
                display: flex;
                z-index: 1001;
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
                margin-top: 5px !important; 
            }

            .add-admin-button {
                justify-content: flex-start !important;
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
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <ul>
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Perizinan</a></li>
                <li><a href="{{ route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}" class="active"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.superadmin') }}" style="margin-right: 10px; color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> User Management
                </a>
            </div> 
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="search-filter">
                <input type="text" id="searchInput" placeholder="Cari berdasarkan nama atau email...">
            </div>

            @if(Auth::user()->role === 'superadmin')
            <div class="add-admin-button" style="display: flex; justify-content: flex-end; align-items: center; margin-top: 20px; margin-bottom: 10px;">
                <a href="{{ route('superadmin.user.create') }}" style="background-color: #600000; color: white; padding: 10px 16px; border-radius: 8px; text-decoration: none;">
                    + Tambah Admin
                </a>
            </div>
            @endif

            
            <div class="table-container">
                <div class="table-responsive-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="text-align: center;">Nama Lengkap</th>
                                <th style="text-align: center;">Email</th>
                                <th style="text-align: center;">Password</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->nama }}</td>
                                    <td style="text-align: center;">{{ $user->email }}</td>
                                    <td style="text-align: center;">********</td>
                                    <td>
                                        <div class="action-buttons" style="display: flex; justify-content: center; align-items: center; gap: 8px;">
                                            @if(Auth::user()->role === 'superadmin')
                                                <a href="{{ route('superadmin.user.edit', $user->id_user) }}" class="btn-edit">Edit</a>
                                                <form action="{{ route('superadmin.user.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-hapus">Hapus</button>
                                                </form>
                                            @elseif(Auth::user()->role === 'admin' && $user->role === 'karyawan')
                                                <form action="{{ route('superadmin.user.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-hapus">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center;">Tidak ada data admin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination --}}
                <div style="margin-top: 15px; display: flex; justify-content: center;">
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        document.getElementById('searchInput').addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = document.querySelector('table');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                for (let j = 0; j < cells.length - 1; j++) { // Loop semua sel kecuali kolom aksi
                    if (cells[j].textContent.toLowerCase().includes(filter)) {
                        found = true;
                        break;
                    }
                }
                rows[i].style.display = found ? '' : 'none';
            }
        });
    </script>
</body>
</html>
