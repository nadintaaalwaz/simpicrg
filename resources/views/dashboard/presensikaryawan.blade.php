<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Karyawan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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
            margin: 0;
        }

        .sidebar ul li {
            padding: 12px 20px;
            color: white;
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
            padding: 30px;
            background-color: #f2f2f2;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #6A1B1A;
        }

        .header i {
            margin-right: 10px;
        }

        .welcome {
            font-size: 20px;
            color: #6A1B1A;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .cards {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .card {
            background-color: #6A1B1A;
            color: white;
            padding: 30px;
            border-radius: 20px;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            height: 220px;
        }

        .card i, .card img {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .card .label {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .card .value {
            background-color: white;
            color: black;
            font-size: 28px;
            border-radius: 6px;
            padding: 5px 10px;
            display: inline-block;
        }

        .hamburger {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            font-size: 22px;
            color: #6A1B1A;
            padding: 10px 12px;
            border-radius: 8px;
            z-index: 1001;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                height: 100%;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.active {
                left: 0;
            }

            .hamburger {
                display: block;
            }

            .content {
                padding-top: 60px;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="hamburger" onclick="toggleSidebar(event)">
            <i class="fas fa-bars"></i>
        </div>
        <div class="sidebar">
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <ul>
                <li><i class="fas fa-home"></i> Dashboard</li>
                <li><i class="fas fa-pen"></i> Presensi</li>
                <li><i class="fas fa-file-alt"></i> Pengajuan</li>
                <li><i class="fas fa-history"></i> Riwayat</li>
                <li><i class="fas fa-user"></i> Profile</li>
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
                <div class="hamburger" onclick="toggleSidebar(event)">
                    <i class="fas fa-bars"></i>
                </div>
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #6A1B1A; text-decoration: none;">
                    <i class="fas fa-arrow-left" style="margin-right: 10px;"></i>
                </a>
                PRESENSI
            </div>
            
            <div class="welcome">
                HALO {{ strtoupper($nama) }} SELAMAT DATANG DI WEBSITE SIMPI-CRG
            </div>

            <div class="cards">
                <!-- ✅ Link ditambahkan ke Presensi Masuk -->
                <a href="{{ route('presensi.masuk') }}" style="text-decoration: none;">
                    <div class="card">
                        <div class="label">Presensi Masuk</div>
                        <img src="{{ asset('images/calendar.png') }}" alt="calendar" width="50">
                        <div class="value">{{ date('d') }}</div>
                    </div>
                </a>

                <a href="{{ route('presensi.kegiatan') }}" style="text-decoration: none;">
                <div class="card">
                    <div class="label">Presensi Kegiatan</div>
                    <img src="{{ asset('images/mail.png') }}" alt="mail" width="50">
                    <div class="value">&nbsp;</div> <!-- Kosong tapi tetap ada agar tinggi seragam -->
                </div>
                </a>

                <!-- PRESENSI KELUAR -->
                <a href="{{ route('presensi.keluar') }}" style="text-decoration: none;">
                    <div class="card">
                        <div class="label">Presensi Keluar</div>
                        <img src="{{ asset('images/check.png') }}" alt="check" width="50">
                        <div class="value">&nbsp;</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
<<<<<<< HEAD
    <script>
        function toggleSidebar(event) {
            event.stopPropagation(); 
            document.querySelector('.sidebar').classList.toggle('active');
        }

        document.addEventListener('click', function (event) {
            const sidebar = document.querySelector('.sidebar');
            const hamburger = document.querySelector('.hamburger');

            if (!sidebar.contains(event.target) && !hamburger.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</html>
=======
</html>
>>>>>>> f0820674a1c8a0ef6ca1577335416bd34db0fa43
