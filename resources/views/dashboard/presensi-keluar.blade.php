<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Presensi Keluar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #6A1B1A;
            color: white;
            padding: 20px 0;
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

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar form.logout-form {
            margin-top: 100px;
            padding: 0 20px;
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
            background-color: #f2f2f2;
        }

        .header {
            font-size: 20px;
            font-weight: bold;
            color: #6A1B1A;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }

        .header i {
            margin-right: 10px;
            cursor: pointer;
        }

        .form-container {
            background-color: #6A1B1A;
            padding: 30px;
            border-radius: 20px;
            max-width: 500px;
            margin: 0 auto;
            color: white;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input[type="text"],
        .form-group input[type="file"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 10px;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #ddd;
        }

        .submit-button {
            text-align: center;
        }

        .submit-button button {
            padding: 8px 20px;
            background-color: white;
            color: #6A1B1A;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <img src="{{ asset('/logo.png') }}" alt="Logo">
        <ul>
            <li><a href="{{ route('dashboard.dashboard_karyawan') }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('presensi.index') }}"><i class="fas fa-pen"></i> Presensi</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
            <li><a href="{{ route('riwayat') }}"><i class="fas fa-history"></i> Riwayat</a></li>
            <li><a href="#"><i class="fas fa-user"></i> Profile</a></li>
        </ul>

        </ul>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="header">
            <a href="{{ route('presensi.index') }}"><i class="fas fa-arrow-left"></i></a>
            PRESENSI KELUAR
        </div>

        <div class="form-container">
            <h2>Form Presensi Keluar</h2>
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label for="divisi">Divisi</label>
                    <select name="divisi" id="divisi" required>
                        <option value="" disabled selected>-- Pilih Divisi --</option>
                        <option value="Produksi">Produksi</option>
                        <option value="Pemasaran">Pemasaran</option>
                        <option value="Keuangan">Keuangan</option>
                        <option value="SDM">SDM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required>
                        <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Upload Foto</label>
                    <input type="file" name="foto">
                    <small>Hanya Dapat Upload Foto Format JPG, JPEG, IMG.</small>
                </div>
                <div class="submit-button">
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>