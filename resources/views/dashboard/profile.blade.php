<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Karyawan</title>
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
            width: 250px; /* INI YANG MENENTUKAN UKURAN SIDEBAR */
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
            padding: 12px 20px;           /* INI yang mengatur jarak dari kiri-kanan dan atas-bawah */
            border-radius: 10px;
            transition: background 0.3s;
            font-size: 16px;              /* Ukuran teksnya */
        }

        .sidebar ul li a:hover {
            background-color: #8b2c2a;
        }

        .sidebar ul li i {
            margin-right: 10px;           /* INI yang mengatur jarak antara ikon dan tulisan */
            width: 20px;                  /* Lebar tetap ikon */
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
            padding: 30px;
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
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
        }

        .header i {
            margin-right: 10px;
        }

        .profile-card {
            background-color: #6A1B1A;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            color: white;
            margin: 0 auto;
            text-align: center;
        }

        .profile-photo {
            width: 90px;
            height: 120px;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 10px;
        }

        .profile-card h2 {
            margin-bottom: 20px;
        }

        .profile-card form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }

        .profile-card input {
            width: 80%;
            padding: 10px;
            border-radius: 20px; /* ✅ Sudut lebih melengkung */
            border: none;
            font-size: 16px;
            outline: none;
        }

        .profile-card button {
            width: 80%;
            padding: 10px;
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            border: none;
            border-radius: 20px; /* Ubah dari 8px ke 20px untuk lengkungan lebih halus */
            cursor: pointer;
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

            .profile-card {
                width: 100%;
                padding: 20px;
                margin-top: 20px;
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
                <li><a href="{{ route('dashboard.dashboard_karyawan') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('presensi.index') }}"><i class="fas fa-pen"></i> Presensi</a></li>
                <li><a href="{{ route('pengajuan-karyawan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('riwayat') }}"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PROFILE
            </div>

            <div class="profile-card">
                <img src="{{ asset('/coba.jpg') }}" alt="Foto Profil" class="profile-photo">
                <h2>Nama Pengguna</h2>
                <form>
                    <input type="text" placeholder="Nama Lengkap">
                    <input type="email" placeholder="Email">
                    <input type="text" placeholder="Jenis Kelamin">
                    <input type="text" placeholder="Divisi">
                    <input type="password" placeholder="Password">
                    <button type="submit">Update</button>
                </form>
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
