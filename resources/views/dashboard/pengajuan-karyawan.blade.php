<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }

        .container {
            display: flex;
            min-height: 100vh;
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
            padding: 30px 40px;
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

        .form-wrapper {
            display: flex;
            justify-content: center;
        }

        .form-box {
            background-color: #6A1B1A;
            color: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 600px;
            width: 100%;
            margin-bottom: 30px;
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-box form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-box input,
        .form-box select,
        .form-box button {
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
            outline: none;
        }

        .form-box button {
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            cursor: pointer;
        }

        .form-box .note {
            font-size: 12px;
            color: #fff;
            margin-top: -10px;
        }

        .note-bawah {
            margin-top: 10px;
            font-size: 14px;
            color: #6A1B1A;
            font-style: italic;
            text-align: center;
        }

        .table-container {
            display: flex;
            justify-content: center;
        }

        table {
            width: 80%;
            max-width: 800px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .form-box {
                width: 100%;
                padding: 20px;
            }

            .table-container table {
                width: 100%;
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
                    <li><a href="#"><i class="fas fa-pen"></i> Presensi</a></li>
                    <li><a href="#"><i class="fas fa-history"></i> Riwayat</a></li>
                    <li><a href="#"><i class="fas fa-file-alt"></i> Pengajuan Izin, Cuti, Sakit</a></li>
                    <li><a href="#"><i class="fas fa-user"></i> Profile</a></li>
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
                <i class="fas fa-arrow-left"></i> FORM PENGAJUAN
            </div>

            <div class="form-wrapper">
                <div class="form-box">
                    <h2>Form Pengajuan</h2>
                    <form>
                        <input type="text" placeholder="Nama Lengkap">
                        <input type="text" placeholder="Divisi">
                        <select>
                            <option value="">Keterangan</option>
                            <option value="Izin">Izin</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                        <input type="date" placeholder="Tanggal Mulai">
                        <label class="note">File input (JPEG/PNG/PDF), wajib hanya jika sakit, opsional jika lain</label>
                        <input type="file">
                        <button type="submit">Ajukan</button>
                    </form>
                </div>
            </div>

            <div class="note-bawah">
                Isi form diatas dengan lengkap dan dengan bukti yang akurat
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data bisa di-loop dari backend -->
                        <tr>
                            <td>1</td>
                            <td>2025-07-21</td>
                            <td>Sakit</td>
                            <td>Disetujui</td>
                            <td><a href="#">Lihat</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
