<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Karyawan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            overflow-x: hidden;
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

        .logout-form i {
             margin-right: 10px;
             width: 20px;
             text-align: center;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 90px 30px 30px 30px; /* sesuaikan agar tidak ketimpa header */
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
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
            z-index: 999;
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header i.fa-arrow-left {
            margin-right: 15px;
        }

        .welcome {
            font-family: 'Poppins', sans-serif;
            font-size: 30px;
            color: #600000;
            font-weight: bold;
            margin-bottom: 20px;
            margin-top: 30px;
            margin-left: 30px;
        }
        
        .cards {
            display: flex;
            gap: 80px; 
            justify-content: center;
            flex-wrap: wrap;
            margin-top: auto;
            margin-bottom: 200px;
        }

        .card {
            background-color: #600000;
            color: white;
            padding: 20px;
            border-radius: 20px;
            width: 260px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: transform 0.2s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }

        .card .label {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .card i {
            font-size: 56px;
            margin-bottom: 15px;
        }
        .welcome {
            font-size: 30px;
            color: #600000;
            font-weight: bold;
            margin-bottom: 30px;
            margin-top: 30px;
            text-align: center;
            padding: 0 10px;
            word-wrap: break-word;
        }
        .jam-kerja-box {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 60px;
            background: #eef2f7;
            border-radius: 30px;
            padding: 20px 40px;
            max-width: 600px;
            margin: 0 auto 20px auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .smile-bounce {
            animation: realBounce 1s infinite;
            display: inline-block;
            }

            @keyframes realBounce {
            0%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-10px);
            }
            50% {
                transform: translateY(-20px);
            }
            70% {
                transform: translateY(-10px);
            }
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
            .header {
                top: 60px;
                left: 0;
                right: 0;
                margin-left: 0;
                padding: 15px 20px;
            }
            .main-content {
                margin-left: 0;
                padding: 110px 20px 20px 20px;
            }

            .cards {
                gap: 30px;
                margin-top: 20px;
                margin-bottom: 20px;
            }

            .card {
                width: 220px;
                height: 160px;
            }

            .card .label {
                font-size: 16px;
            }

            .card i {
                font-size: 48px;
            }

            /* Spacing time & presensi */
            .time-section {
                text-align: center;
                margin-top: 0;
                margin-bottom: 20px; /* ✅ Pastikan jarak tidak terlalu jauh */
            }

            .jam-kerja-box {
                flex-direction: row;
                flex-wrap: wrap;               /* ✅ Biarkan wrap jika terlalu sempit */
                gap: 20px;
                justify-content: center;       /* ✅ Tengah */
                align-items: center;
                padding: 15px 20px;
                border-radius: 20px;
                max-width: 90%;                /* ✅ Agar tidak terlalu lebar */
                margin: 0 auto 20px auto;      /* ✅ Posisi tengah + jarak bawah */
            }

            .jam-kerja-box div {
                text-align: center;
                flex: 1;
            }

            .jam-kerja-box i {
                font-size: 32px !important;
                color: #600000;
                text-align: center;
                width: 100%;
            }

            .header {
                margin-bottom: 0px;
            }

            #tanggal-indonesia {
                font-size: 20px !important;
            }

            #jam-sekarang {
                font-size: 32px !important;
            }

            .jam-kerja-box div[style*="font-size: 28px"] {
                font-size: 22px !important;
            }

            .jam-kerja-box div[style*="font-size: 18px"] {
                font-size: 14px !important;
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
                <li><a href="{{ route('pengajuan-karyawan') }}"><i class="fas fa-file-alt"></i> Perizinan</a></li>
                <li><a href="{{ route('riwayat') }}"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="{{ route('profile') }}"><i class="fas fa-user"></i> Profile</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            {{-- Notifikasi Success --}}
        @if (session('success'))
            <div style="margin: 20px; padding: 15px; background-color: #d4edda; color: #155724; border-radius: 5px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if (session('error'))
            <div style="margin: 20px; padding: 15px; background-color: #f8d7da; color: #721c24; border-radius: 5px; border: 1px solid #f5c6cb;">
                {{ session('error') }}
            </div>
        @endif

            <div class="header">
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PRESENSI
            </div>
            
            <div class="welcome">
                HALO {{ strtoupper($nama) }} SILAHKAN PRESENSI
                <i class="fa-solid fa-face-smile smile-bounce" style="color: #600000; margin-left: 8px;"></i>
            </div>

            <div class="time-section" style="text-align: center; margin-top: 5px;">
                <div id="tanggal-indonesia" style="font-size: 28px; font-weight: 600; color: #222; margin-bottom: 10px;"></div>
                <div id="jam-sekarang" style="font-size: 48px; font-weight: bold; color:#600000; margin-bottom: 20px;"></div>

                <div class="jam-kerja-box">
                    <div style="text-align: center;">
                        <div style="font-size: 18px; color: #555;">Jam Masuk</div>
                        <div style="font-size: 28px; font-weight: bold; color:#600000;">08:00</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <i class="fas fa-clock" style="font-size: 36px; color: #600000;"></i>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 18px; color: #555;">Jam Pulang</div>
                        <div style="font-size: 28px; font-weight: bold; color: #600000;">16:30</div>
                    </div>
                </div>
            </div>
            <div class="cards">
                <a href="{{ route('presensi.cekMasuk') }}" class="presensi-link" data-label="Presensi Masuk" style="text-decoration: none;">
                    <div class="card">
                        <div class="label">Presensi Masuk</div>
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                </a>

                <a href="{{ route('presensi.cekKeluar') }}" class="presensi-link" data-label="Presensi Keluar" style="text-decoration: none;">
                    <div class="card">
                        <div class="label">Presensi Keluar</div>
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <script>
        const tanggalElement = document.getElementById('tanggal-indonesia');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const hariIni = new Date().toLocaleDateString('id-ID', options);
        tanggalElement.innerText = hariIni;

        function updateJam() {
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0');
            const menit = now.getMinutes().toString().padStart(2, '0');
            const detik = now.getSeconds().toString().padStart(2, '0');
            document.getElementById('jam-sekarang').innerText = `${jam}:${menit}:${detik} WIB`;
        }

        setInterval(updateJam, 1000);
        updateJam();
    </script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
    <script>
        const isLibur = @json($isLibur);
        const namaLibur = @json($namaLibur);
        const jenisPengajuanAktif = @json($jenisPengajuanAktif);

        if (isLibur) {
            document.querySelectorAll('.presensi-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert(`Hari ini libur: ${namaLibur}. Presensi dinonaktifkan.`);
                });
            });
        }

         // Blok presensi Masuk dan Kegiatan jika sedang ada pengajuan aktif (cuti, izin, sakit)
        if (jenisPengajuanAktif) {
            document.querySelectorAll('.presensi-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    alert(`Anda sedang mengajukan ${jenisPengajuanAktif}. Presensi dinonaktifkan.`);
                });
            });
        }
    </script>
</body>
</html>