<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi - SIMPI-CRG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }
        .container {
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #600000;
            color: white;
            height: 100vh;
            padding: 20px;
        }
        .sidebar img {
            width: 100%;
            margin-bottom: 20px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin: 20px 0;
            font-weight: bold;
        }
        .main-content {
            flex: 1;
            padding: 30px;
        }
        .back {
            font-weight: bold;
            color: #600000;
            margin-bottom: 20px;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            color: #600000;
            margin-bottom: 30px;
        }
        .register-box {
            background-color: #781c1c;
            color: white;
            border-radius: 20px;
            padding: 40px;
            width: 500px;
            margin: 0 auto;
        }
        .register-box h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .form-group label {
            flex: 1;
            text-align: left;
            font-weight: bold;
        }
        .form-group input,
        .form-group select {
            flex: 2;
            padding: 10px 15px;
            border: none;
            border-radius: 20px;
            outline: none;
        }
        .form-group input[type="file"] {
            border-radius: 0;
        }
        .file-note {
            font-size: 11px;
            color: #fff;
            margin-top: 5px;
            margin-left: 125px;
        }
        .submit-btn {
            text-align: center;
            margin-top: 20px;
        }
        .submit-btn button {
            background-color: white;
            color: #600000;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <img src="/logo.png" alt="Logo">
            <ul>
                <li><i class="fas fa-home"></i> Dashboard</li>
                <li><i class="fas fa-pen"></i> Presensi</li>
                <li><i class="fas fa-file-alt"></i> Pengajuan</li>
                <li><i class="fas fa-history"></i> Riwayat</li>
                <li><i class="fas fa-user"></i> Profile</li>
                <li style="margin-top: 100px;"><i class="fas fa-sign-out-alt"></i> Logout</li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="back"><i class="fas fa-arrow-left"></i> REGISTRASI</div>
            <div class="title">SELAMAT DATANG DI WEBSITE SIMPI-CRG</div>

            <form action="{{ url('/register') }}" method="POST" enctype="multipart/form-data" class="register-box">
                @csrf
                <h2 style="display: flex; flex-direction: column; align-items: center;">
                    <i class="fa fa-user" style="font-size: 40px; margin-bottom: 10px;"></i>
                    Registrasi
                </h2>
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin</label>
                    <select name="gender" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="division">Divisi</label>
                    <select name="division" required>
                        <option value="">Pilih</option>
                        <option value="Produksi">Produksi</option>
                        <option value="Gudang">Gudang</option>
                        <option value="HRD">HRD</option>
                        <!-- Tambahkan divisi lainnya sesuai kebutuhan -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="photo">Upload Foto Profil</label>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png" required>
                </div>
                <div class="file-note">Hanya mendukung JPG, JPEG, IMG MAX 2 MB</div>

                <div class="submit-btn">
                    <button type="submit">Daftar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
