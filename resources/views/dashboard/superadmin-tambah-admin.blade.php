<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin</title>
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

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        .header {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            margin-bottom: 30px;
        }

        .header i {
            margin-right: 10px;
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 80px;
        }

        .form-card {
            background-color: #600000;
            border-radius: 20px;
            padding: 50px;
            max-width: 700px;
            width: 100%;
            color: white;
        }

        .form-group {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .form-group label {
            width: 120px;
            font-size: 16px;
        }

        .form-group input {
            flex: 1;
            padding: 12px;
            border-radius: 20px;
            border: none;
            font-size: 16px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .form-actions button,
        .form-actions a {
            padding: 10px 24px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold; /* ✅ tambah ketebalan teks */
            font-family: Arial, sans-serif; /* ✅ samakan font seperti di dashboard */
            cursor: pointer;
            text-decoration: none;
        }

        .btn-simpan {
            background-color: white;
            color: #600000;
        }

        .btn-batal {
            background-color: white;
            color: #600000;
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
                padding: 20px;
                padding-top: 80px;
            }

            .form-card {
                padding: 30px;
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
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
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
                <a href="{{ route('superadmin.user.management') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Tambah Admin
                </a>
            </div>

            <div class="form-wrapper">
                <div class="form-card">
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-simpan">Simpan</button>
                            <a href="{{ route('superadmin.user.management') }}" class="btn-batal">Batal</a>
                        </div>
                    </form>
                </div>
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
