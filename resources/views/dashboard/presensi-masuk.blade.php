<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Masuk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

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
            width: 240px;
            background-color: #600000;
            color: white;
            padding: 20px;
        }

        .sidebar img {
            width: 120px;
            margin: 0 auto 30px;
            display: block;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 20px 0;
            font-size: 16px;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .main {
            flex: 1;
            background-color: white;
            padding: 30px;
        }

        .header {
            display: flex;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            color: #600000;
            margin-bottom: 30px;
        }

        .header i {
            margin-right: 10px;
            cursor: pointer;
        }

        .form-box {
            background-color: #781f1f;
            color: white;
            padding: 30px;
            width: 500px;
            margin: 0 auto;
            border-radius: 20px;
        }

        .form-box h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-group input[type="text"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 8px;
            border-radius: 15px;
            border: none;
        }

        .note {
            font-size: 11px;
            margin-top: -10px;
            margin-bottom: 15px;
            color: #ddd;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: white;
            color: #781f1f;
            font-weight: bold;
            border: none;
            border-radius: 15px;
            cursor: pointer;
        }

        @media screen and (max-width: 768px) {
            .form-box {
                width: 90%;
            }

            .sidebar {
                width: 100%;
                text-align: center;
            }

            .container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <img src="{{ asset('logo.png') }}" alt="Logo">
            <ul>
                <li><i class="fas fa-home"></i> <a href="{{ route('dashboard.karyawan') }}" style="color: white; text-decoration: none;">Dashboard</a></li>
                <li><i class="fas fa-pen"></i> <a href="{{ route('presensi.index') }}" style="color: white; text-decoration: none;">Presensi</a></li>
                <li><i class="fas fa-history"></i> Riwayat</li>
                <li><i class="fas fa-file-alt"></i> Pengajuan Izin, Cuti, Sakit</li>
                <li><i class="fas fa-user"></i> Profile</li>
            </ul>

            <form action="{{ route('logout') }}" method="POST" style="margin-top: 50px;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; font-size: 16px; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main">
            <div class="header">
                <a href="{{ route('dashboard.karyawan') }}"><i class="fas fa-arrow-left"></i></a>
                PRESENSI MASUK
            </div>

            <div class="form-box">
                <h3>From Presensi Masuk</h3>
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label>Divisi</label>
                        <input type="text" name="divisi" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <input type="text" name="gender" required>
                    </div>
                    <div class="form-group">
                        <label>Upload Foto</label>
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png" required>
                        <div class="note">Hanya Dapat Upload Foto Format JPG, JPEG, PNG.</div>
                    </div>
                    <div class="form-group">
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</body>
</html>
