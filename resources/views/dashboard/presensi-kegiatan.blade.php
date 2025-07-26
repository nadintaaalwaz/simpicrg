<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Kegiatan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tambahkan ini di dalam <head> -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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

        /* === Gaya Navigasi === */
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
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 20px; 
            font-size: 14px;
            color: black;
        }
        
        .form-group select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: none;
        }
        
        .form-group textarea {
            resize: vertical;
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

        .camera-button {
            background-color: #ffffff;
            color: #600000;
            border: 2px solid #600000;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .camera-button:hover {
            background-color: #600000;
            color: #ffffff;
        }

        .modern-capture {
            background-color: #600000;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .modern-capture:hover {
            background-color: #8b2c2a;
            transform: scale(1.05);
        }

        
        .camera-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .camera-button-modern {
            background-color: white;
            color: #7c0a02; /* Merah khas tema */
            border: none;
            padding: 10px 16px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: 0.2s ease;
        }

        .camera-button-modern:hover {
            background-color: #f0f0f0;
        }

        .camera-button-modern i {
            margin-right: 8px;
            font-size: 18px;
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
        }
    </style>
</head>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    window.onload = function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showMap, showError);
        } else {
            document.getElementById("map-container").innerHTML = "<p>Geolocation tidak didukung oleh browser Anda.</p>";
        }
    }

    function showMap(position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;

        // Simpan ke hidden input
        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lon;

        // Kosongkan isi map-container dan ganti dengan div untuk Leaflet
        document.getElementById("map-container").innerHTML = '<div id="leaflet-map" style="height: 300px; border-radius: 15px;"></div>';

        const map = L.map('leaflet-map').setView([lat, lon], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([lat, lon]).addTo(map)
            .bindPopup('Lokasi Anda di sini')
            .openPopup();
    }


    function showError(error) {
        let message = "";
        switch(error.code) {
            case error.PERMISSION_DENIED:
                message = "Izin lokasi ditolak oleh pengguna.";
                break;
            case error.POSITION_UNAVAILABLE:
                message = "Informasi lokasi tidak tersedia.";
                break;
            case error.TIMEOUT:
                message = "Permintaan lokasi melebihi waktu tunggu.";
                break;
            case error.UNKNOWN_ERROR:
                message = "Terjadi kesalahan lokasi yang tidak diketahui.";
                break;
        }
        document.getElementById("map-container").innerHTML = `<p>${message}</p>`;
    }
</script>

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
                <a href="{{ route('presensi.index') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PRESENSI KEGIATAN
            </div>

            <div class="form-container">
                <h3>Form Presensi Kegiatan</h3>
                <form action="{{ route('presensi.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ Auth::user()->nama }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="divisi">Divisi</label>
                        <input type="text" name="divisi" value="{{ Auth::user()->division->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <input type="text" name="jenis_kelamin" value="{{ Auth::user()->jenis_kelamin }}" readonly>

                    </div>
                    <div class="form-group">
                        <label for="deskripsi_kegiatan">Deskripsi Kegiatan</label>
                        <textarea id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="4" placeholder="Tuliskan deskripsi kegiatan Anda di sini..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="foto">Upload Foto</label>
                        <div class="camera-buttons">
                            <button type="button" class="camera-button-modern" onclick="openCamera()">
                                <i class="fas fa-camera"></i> Buka Kamera
                            </button>
                            <button type="button" class="camera-button-modern" onclick="switchCamera()">
                                <i class="fas fa-sync-alt"></i> Ganti Kamera
                            </button>
                        </div>
                        <video id="video" width="100%" autoplay style="margin-top:10px; border-radius:10px; display:none;"></video>
                        <canvas id="canvas" style="display:none;"></canvas>
                        <img id="preview" style="margin-top:15px; max-width:100%; display:none; border-radius:10px;" />
                        <div id="editContainer" style="display: none; text-align: center; margin-top: 20px;">
                            <img id="editableImage" style="max-width: 100%; max-height: 400px;" />
                        </div>
                        <!-- Input file disembunyikan -->
                        <input type="file" id="foto" name="foto" accept="image/*" style="display:none;">
                    </div>
                    <div class="form-group">
                        <label for="map">Lokasi Saya</label>
                        <div id="map-container" style="border-radius: 20px; overflow: hidden;">
                            <img id="map" src="" alt="Peta Lokasi Anda" style="width: 100%; height: auto; border-radius: 10px;">
                        </div>
                        <small class="note">Peta lokasi Anda akan tampil otomatis saat halaman dimuat.</small>
                    </div>

                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <div class="submit-container">
                        <button type="submit">Submit</button>
                    </div>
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
    <script>
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let preview = document.getElementById('preview');
        let fileInput = document.getElementById('foto');
        let currentStream;
        let usingBackCamera = true; // default: belakang

        function stopCurrentStream() {
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
            }
        }

        function openCamera(facing = "environment") {
            stopCurrentStream();
            navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: facing } }
            })
            .then(stream => {
                currentStream = stream;
                video.style.display = 'block';
                video.srcObject = stream;

                if (!document.getElementById('captureBtn')) {
                    const captureBtn = document.createElement('button');
                    captureBtn.innerHTML = '<i class="fas fa-camera"></i> Ambil Foto';
                    captureBtn.type = 'button';
                    captureBtn.id = 'captureBtn';
                    captureBtn.className = 'camera-button modern-capture'; // Tambahkan class CSS
                    captureBtn.style.display = 'block';
                    captureBtn.style.margin = '20px auto 0';
                    video.parentNode.appendChild(captureBtn);

                    captureBtn.addEventListener('click', capturePhoto);
                }
            })
            .catch(err => {
                alert("Gagal membuka kamera: " + err);
            });
        }

        function capturePhoto() {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0);

            // Tambahkan timestamp
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const timestamp = `${days[now.getDay()]}, ${now.toLocaleDateString('id-ID')} ${now.toLocaleTimeString('id-ID')} WIB`;

            ctx.font = "18px Arial";
            ctx.fillStyle = "white";
            ctx.strokeStyle = "black";
            ctx.lineWidth = 3;
            const textWidth = ctx.measureText(timestamp).width;
            const x = canvas.width - textWidth - 20;
            const y = canvas.height - 20;
            ctx.strokeText(timestamp, x, y);
            ctx.fillText(timestamp, x, y);

            // Stop kamera
            stopCurrentStream();
            video.style.display = 'none';
            canvas.style.display = 'none';

            const imageDataURL = canvas.toDataURL('image/jpeg');
            preview.src = imageDataURL;
            preview.style.display = 'block';

            fetch(imageDataURL)
                .then(res => res.blob())
                .then(blob => {
                    const file = new File([blob], `foto_${Date.now()}.jpg`, { type: 'image/jpeg' });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    fileInput.files = dataTransfer.files;

                    alert("Foto berhasil diambil!");
                });
        }

        function switchCamera() {
            usingBackCamera = !usingBackCamera;
            openCamera(usingBackCamera ? "environment" : "user");
        }
    </script>
    <!-- CropperJS JS -->
    <script src="https://unpkg.com/cropperjs/dist/cropper.min.js"></script>
</body>
</html>