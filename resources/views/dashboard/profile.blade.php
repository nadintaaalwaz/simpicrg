<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            display: flex;
            min-height: 100vh;
            flex-direction: row;
        }

        .sidebar {
            width: 250px;
            background-color: #6A1B1A;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-inner {
            padding: 20px 0;
            display: flex;
            flex-direction: column;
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

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            display: block;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar form.logout-form {
            padding: 0 20px 20px 20px;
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

        .content {
            flex: 1;
            padding: 40px;
        }

        .header {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #6A1B1A;
            margin-bottom: 20px;
        }

        .header i {
            margin-right: 10px;
        }

        .profile-card {
            background-color: #6A1B1A;
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 500px;
            color: white;
            margin: 0 auto;
            text-align: center;
        }

        .profile-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .profile-card h2 {
            margin-bottom: 20px;
        }

        .profile-card form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .profile-card input {
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
            outline: none;
        }

        .profile-card button {
            padding: 10px;
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .note {
            font-size: 12px;
            color: #6A1B1A;
            text-align: center;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
                align-items: flex-start;
            }

            .sidebar-inner {
                flex-direction: row;
                overflow-x: auto;
                padding: 10px;
            }

            .sidebar ul {
                display: flex;
                flex-direction: row;
                gap: 10px;
            }

            .sidebar ul li {
                padding: 10px;
                font-size: 14px;
            }

            .sidebar form.logout-form {
                padding: 10px;
            }

            .profile-card {
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-inner">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
                <ul>
                    <li><a href="{{ route('dashboard.dashboard_karyawan') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="{{ route('presensi.index') }}"><i class="fas fa-pen"></i> Presensi</a></li>
                    <li><a href="{{ route('riwayat') }}"><i class="fas fa-history"></i> Riwayat</a></li>
                    <li><a href="#"><i class="fas fa-file-alt"></i> Pengajuan Izin, Cuti, Sakit</a></li>
                    <li><a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a></li>
                </ul>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="content">
            <div class="header">
                <i class="fas fa-arrow-left"></i> PROFILE
            </div>

            <div class="profile-card">
                <div class="icon">
                    <i class="fas fa-user-circle"></i>
                </div>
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
</body>
</html>
