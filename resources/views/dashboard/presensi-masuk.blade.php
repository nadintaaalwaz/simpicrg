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
            padding: 30px;
            transition: margin-left 0.3s ease;
            padding-top: 90px !important;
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

        .header i {
            margin-right: 15px;
        }
        
        .form-container {
            background-color: #600000;
            color: white;
            padding: 30px 40px;
            border-radius: 20px;
            max-width: 600px;
            margin: 20px auto;
            text-align: left;
        }

        .form-container h3 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input[type="text"],
        .form-group select {
            width: 100%;
            padding: 12px 15px; 
            border: none;
            border-radius: 20px; 
            font-size: 14px;
            color: black;
            -webkit-appearance: none; 
            -moz-appearance: none;    
            appearance: none;
            background-image: none;
        }

        .form-group input[type="file"] {
            color: white;
        }

        .note {
            font-size: 12px;
            color: #ddd;
            margin-top: 5px;
        }

        .submit-container {
            text-align: right;
            margin-top: 30px;
        }

        .submit-container button {
            background-color: white;
            color: #600000;
            border: none;
            padding: 12px 25px;
            border-radius: 20px; 
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .mobile-navbar {
                display: flex;
            }

            .sidebar {
                left: -250px;
                height: 100%;
                overflow-y: auto;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
                padding-top: 150px; 
            }

            .header {
                position: fixed;
                top: 60px;
                left: 0;
                right: 0;
                z-index: 998;
            }

            .form-container {
                margin-top: 60px; 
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
            <div class="header">
                <a href="{{ route('presensi.index') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PRESENSI MASUK
            </div>

            <div class="form-container">
                <h3>Form Presensi Masuk</h3>
                @if ($errors->any())
                    <div style="margin-bottom: 20px; padding: 15px; background-color: #f8d7da; color: #721c24; border-radius: 5px; border: 1px solid #f5c6cb;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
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

                <style>
                    #video {
                        /* Default kamera depan mirror */
                        transform: scaleX(-1);
                    }
                    /* Saat kamera belakang aktif, hilangkan mirror */
                    .back-camera {
                        transform: scaleX(1) !important;
                    }
                </style>
                                
                <div style="margin-bottom: 20px;">
                    <label>Ambil Foto Presensi</label>
                    <div style="display: flex; gap: 15px; margin-top: 10px;">
                        <button type="button" onclick="startCamera()" style="padding: 10px 20px; background-color: white; color: #600000; font-weight: bold; border-radius: 20px;">
                            <i class="fas fa-camera"></i> Buka Kamera
                        </button>
                        <button type="button" onclick="switchCamera()" style="padding: 10px 20px; background-color: white; color: #600000; font-weight: bold; border-radius: 20px;">
                            <i class="fas fa-sync-alt"></i> Ganti Kamera
                        </button>
                    </div>
                    <p style="margin-top: 10px; font-size: 13px;">Pastikan kamera aktif dan arahkan wajah dengan jelas.</p>
                </div>

                <!-- Video & Canvas -->
                <div style="margin-top: 15px;">
                    <video id="video" autoplay playsinline style="max-width: 100%; border-radius: 10px;"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                </div>
                <!-- Tombol Ambil Foto berbentuk lingkaran dengan icon kamera -->
                <div style="display: flex; justify-content: center; margin-top: 10px;">
                    <button id="btnAmbilFoto" onclick="capturePhoto()"
                        style="width: 60px; height: 60px; border-radius: 50%; background-color: white; border: 2px solid #600000; display: none; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                        <i class="fas fa-camera" style="color: #600000; font-size: 22px;"></i>
                    </button>
                </div>
                <!-- Preview Foto -->
                <div style="margin-top: 15px;">
                    <img id="photoPreview" src="" alt="Preview Foto" style="max-width: 100%; border-radius: 10px; display: none;" />
                </div>

                <!-- Form Submit -->
                <form action="{{ route('presensi.storeMasuk') }}" method="POST" enctype="multipart/form-data" onsubmit="return preparePhoto()">
                    @csrf
                    <input type="hidden" id="foto_masuk" name="foto_masuk">
                    <div class="submit-container">
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let photoPreview = document.getElementById('photoPreview');
        let currentStream;
        let useFrontCamera = true;
        let isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

        async function startCamera() {
            const btnAmbilFoto = document.getElementById('btnAmbilFoto');
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
            }

            try {
                const constraints = {
                    video: {
                        facingMode: useFrontCamera ? 'user' : 'environment'
                    }
                };

                currentStream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = currentStream;

                // Atur mirror sesuai kamera
                if (useFrontCamera) {
                    video.classList.remove("back-camera");
                    video.style.transform = "scaleX(-1)";
                } else {
                    video.classList.add("back-camera");
                    video.style.transform = "scaleX(1)";
                }

                btnAmbilFoto.style.display = 'inline-flex'; 

            } catch (err) {
                console.error(err);
                alert('Gagal mengakses kamera: ' + err.message);
            }
        }

        function switchCamera() {
            if (!isMobile) {
                alert("Fitur ganti kamera hanya tersedia di perangkat HP.");
                return;
            }
            useFrontCamera = !useFrontCamera;
            startCamera();
        }

        function capturePhoto() {
            const btnAmbilFoto = document.getElementById('btnAmbilFoto');

            // Orientasi layar
            let orientation = (screen.orientation || {}).type || screen.mozOrientation || screen.msOrientation;

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            let context = canvas.getContext('2d');

            context.setTransform(1, 0, 0, 1, 0, 0);

            if (useFrontCamera) {
                // Kamera depan mirror
                context.translate(canvas.width, 0);
                context.scale(-1, 1);
            }

            // Jika HP landscape → rotasi hasil
            if (orientation && orientation.includes("landscape")) {
                canvas.width = video.videoHeight;
                canvas.height = video.videoWidth;
                context.translate(canvas.width, 0);
                context.rotate(Math.PI / 2);
            }

            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Reset transform agar teks timestamp tidak ikut mirror
            context.setTransform(1, 0, 0, 1, 0, 0);

            // Tambahkan timestamp
            const date = new Date();
            const tanggal = date.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            const waktu = date.toLocaleTimeString('id-ID', { hour12: false });
            const timeString = `${tanggal}, ${waktu} WIB`;

            context.font = '20px Arial';
            context.fillStyle = 'white';
            context.strokeStyle = 'black';
            context.lineWidth = 2;

            const textWidth = context.measureText(timeString).width;
            const x = canvas.width - textWidth - 20;
            const y = canvas.height - 20;

            context.strokeText(timeString, x, y);
            context.fillText(timeString, x, y);

            // Simpan hasil ke preview + hidden input
            const dataURL = canvas.toDataURL('image/jpeg');
            photoPreview.src = dataURL;
            photoPreview.style.display = 'block';
            document.getElementById('foto_masuk').value = dataURL;

            // Matikan kamera & sembunyikan tombol ambil
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
            }
            btnAmbilFoto.style.display = 'none';

            alert('Foto berhasil diambil');
        }

        function preparePhoto() {
            if (!document.getElementById('foto_masuk').value) {
                alert('Harap ambil foto terlebih dahulu.');
                return false;
            }
            return true;
        }
    </script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>