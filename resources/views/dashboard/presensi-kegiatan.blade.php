<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Kegiatan</title>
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

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            display: block;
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

        .form-container {
            background-color: #6A1B1A;
            color: white;
            padding: 30px;
            border-radius: 20px;
            width: 500px;
            max-width: 90%;
            margin: 0 auto;
            text-align: left;
        }

        .form-container h3 {
            text-align: center;
            margin-bottom: 25px;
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
        }

        .form-group input[type="file"] {
            padding: 5px;
        }

        .note {
            font-size: 12px;
            color: #ddd;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        .form-group button {
            background-color: white;
            color: #6A1B1A;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            float: right;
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

            <!-- Logout Form -->
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="header">
                <a href="{{ route('presensi.index') }}" style="color: #6A1B1A; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PRESENSI KEGIATAN
            </div>

            <div class="form-container">
                <h3>Form Presensi Kegiatan</h3>
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama">
                    </div>
                    <div class="form-group">
                        <label for="divisi">Divisi</label>
                        <select id="divisi" name="divisi">
                            <option value="">-- Pilih Divisi --</option>
                            <option value="Produksi">Produksi</option>
                            <option value="Marketing">Marketing</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="foto">Upload Foto</label>
                        <input type="file" id="foto" name="foto">
                        <div class="note">Hanya Dapat Upload Foto Format JPG, JPEG, PNG.</div>
                    </div>
                    <div class="form-group">
                        <label for="lokasi">Lokasi Saya</label>
                        <textarea id="lokasi" name="lokasi" rows="3"></textarea>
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