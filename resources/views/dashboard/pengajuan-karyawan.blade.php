<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan</title>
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

        .sidebar ul li a:hover, .sidebar ul li a.active {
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
            padding: 90px 30px 30px 30px;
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
        .form-box button,
        .form-box textarea {
            padding: 10px;
            border-radius: 20px;
            border: none;
            font-size: 16px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        .form-box button {
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            cursor: pointer;
        }
        
        .date-inputs-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        
        .date-inputs-container > div { flex: 1; }
        .date-inputs-container label { font-weight: bold; display: block; margin-bottom: 5px; }
        .date-inputs-container input { width: 100%; }
        
        .file-upload-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .file-upload-container > label { font-weight: bold; width: 150px; flex-shrink: 0; }
        .file-upload-button-wrapper { flex: 1; display: flex; align-items: center; gap: 10px; }
        
        .custom-file-upload {
            background-color: #FFD700;
            color: #333;
            padding: 10px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .custom-file-upload i { margin-right: 8px; }

        .note-bawah {
            margin-top: 10px;
            font-size: 14px;
            color: #6A1B1A;
            font-style: italic;
            text-align: center;
        }
        .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px; 
        }

        .table-responsive-wrapper {
            overflow-y: auto;
            max-height: 400px; 
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .table-responsive-wrapper table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        .table-responsive-wrapper th {
            background-color: #600000;
            color: white;
            padding: 12px 15px;
            text-align: center;
            white-space: nowrap;
            border-bottom: 1px solid #ddd;
        }

        .table-responsive-wrapper td {
            padding: 12px 15px;
            color: #333;
            white-space: nowrap;
            border-bottom: 1px solid #eee;
            text-align: left; 
        }

        .table-responsive-wrapper td[style*="center"] {
            text-align: center;
        }

        .table-responsive-wrapper tr:last-child td {
            border-bottom: none;
        }

        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding-left: 0;
            margin: 0;
        }
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .pagination li {
            display: inline-block;
        }
        .pagination li a,
        .pagination li span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: white;
            color: #888; 
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .pagination li a:hover {
            background-color: #f0f0f0;
            border-color: #ccc;
        }
        .pagination .active span {
            background-color: #600000;
            color: white;
            border-color: #600000;  
        }
        .pagination .disabled span {
            color: #ccc; 
            background-color: #f7f7f7;
            border-color: #ddd;
            cursor: not-allowed;
        }
    
        @media (max-width: 768px) {
            body, html {
                overflow-x: hidden; /* cegah scroll samping global */
            }

            .mobile-navbar { display: flex; }
            .sidebar { 
                left: -250px;
                height: 100%;
                overflow: auto; 
            }
            .sidebar.active { 
                left: 0; 
            }
            .header {
                left: 0;
                top: 60px;
            }
            .main-content {
                margin-left: 0;
                padding: 140px 15px 20px 15px;
                overflow-x: hidden; /* hilangkan scroll global di main-content */
            }
            .form-box {
                padding: 20px;
                width: 100%;
            }
            .form-wrapper {
                width: 100%;
                padding: 0;
            }
            .file-upload-container {
                flex-direction: column; /* Susun ke bawah saat mobile */
                align-items: flex-start;
                gap: 10px;
            }
            .file-upload-button-wrapper {
                flex-wrap: wrap;
            }
            .custom-file-upload {
                padding: 8px 50px;
                font-size: 15px;
            }
            #file-name {
                font-size: 12px;
                word-break: break-word;
                max-width: 100%;
            }
            .table-container {
                padding: 10px;
            }
            .table-responsive-wrapper {
                max-height: 60vh;
                overflow-x: auto; /* scroll horizontal khusus tabel */
                -webkit-overflow-scrolling: touch;
            }
            .table-responsive-wrapper table {
                min-width: 700px; /* pastikan tabel cukup lebar untuk trigger scroll */
            }
            .pagination-wrapper {
                padding: 0 10px;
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
                <li><a href="{{ route('pengajuan-karyawan') }}" class="active"><i class="fas fa-file-alt"></i> Perizinan</a></li>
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
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a> 
                FORM PERIZINAN
            </div>
            
            @if(session('success'))
                <div style="margin-bottom: 20px; padding: 15px; background-color: #d4edda; color: #155724; border-radius: 8px; border: 1px solid #c3e6cb;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="form-wrapper">
                <div class="form-box">
                    <h2>Form Perizinan</h2>
                    <form id="formPengajuan" method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="text" value="{{ Auth::user()->nama }}" readonly>
                        <input type="text" value="{{ Auth::user()->division?->name ?? 'Belum dipilih' }}" readonly>
                        <select name="keterangan" id="keterangan" onchange="toggleTanggal()" required>
                            <option value="">-- Pilih Keterangan --</option>
                            <option value="Cuti" {{ old('keterangan') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                            <option value="Izin" {{ old('keterangan') == 'Izin' ? 'selected' : '' }}>Izin</option>
                            <option value="Sakit" {{ old('keterangan') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        </select>
                        <div id="tanggal-container" style="display: none; flex-direction: column; gap: 10px;">
                            <div class="date-inputs-container">
                                <div>
                                    <label for="tanggal_mulai">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
                                </div>
                                <div>
                                    <label for="tanggal_selesai">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="file-upload-container">
                            <label>Unggah Lampiran (PDF/JPG/PNG)</label>
                            <div class="file-upload-button-wrapper">
                                <label for="fileUpload" class="custom-file-upload">
                                    <i class="fas fa-upload"></i> Pilih File
                                </label>
                                <span id="file-name" style="color: #fff;">Tidak ada file dipilih</span>
                            </div>
                            <input id="fileUpload" name="bukti" type="file" accept=".pdf, .jpg, .jpeg, .png" style="display: none;" onchange="showFileName()">
                        </div>
                        <textarea name="keterangan_tambahan" placeholder="Keterangan tambahan (Detail alasan, kontak, dll)" rows="3" style="resize: vertical;">{{ old('keterangan_tambahan') }}</textarea>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary" onclick="return confirmSubmit(event)">Ajukan</button>
                            <button type="reset" class="btn btn-secondary">Batalkan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="note-bawah">
                Riwayat Pengajuan Anda
            </div>
            
            <div class="table-container">
                <div class="table-responsive-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="text-align: center;">Jenis Perizinan</th>
                                <th style="text-align: center;">Tanggal</th>
                                <th style="text-align: center;">Keterangan Tambahan</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($pengajuans) > 0)
                                @foreach($pengajuans as $pengajuan)
                                    <tr>
                                        <td>{{ $pengajuan->keterangan }}</td>
                                        <td style="text-align: center;">{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d-m-Y') }} - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d-m-Y') }}</td>
                                        <td>{{ $pengajuan->keterangan_tambahan ?? '-' }}</td>
                                        <td>{{ $pengajuan->status }}</td>
                                        <td style="text-align: center;">
                                            @if($pengajuan->bukti)
                                                <a href="{{ asset('storage/' . $pengajuan->bukti) }}" target="_blank" style="color: #600000; text-decoration: none;">Lihat</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" style="text-align: center;">Anda belum memiliki riwayat pengajuan.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div> 
                
                @if ($pengajuans->hasPages())
                    <div class="pagination-wrapper">
                        {{ $pengajuans->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>

        </div>
    </div>
    <script>
        function toggleTanggal() {
            const keterangan = document.getElementById('keterangan').value;
            const tanggalContainer = document.getElementById('tanggal-container');
            if (keterangan === 'Cuti' || keterangan === 'Izin' || keterangan === 'Sakit') {
                tanggalContainer.style.display = 'flex';
            } else {
                tanggalContainer.style.display = 'none';
            }
        }
        function showFileName() {
            const fileInput = document.getElementById('fileUpload');
            const fileNameSpan = document.getElementById('file-name');
            if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
            } else {
                fileNameSpan.textContent = "Tidak ada file dipilih";
            }
        }
        function confirmSubmit(event) {
            // Cek validitas form sebelum konfirmasi
            const form = document.getElementById('formPengajuan');
            if (!form.checkValidity()) {
                // Jika form tidak valid, browser akan menampilkan pesan error bawaan
                form.reportValidity();
                return;
            }
            
            event.preventDefault();

            if (confirm("Apakah Anda yakin ingin mengajukan perizinan ini?")) {
                form.submit();
            } else {
                return false;
            }
        }
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        // Jalankan saat halaman dimuat untuk memastikan state awal benar
        document.addEventListener('DOMContentLoaded', function() {
            toggleTanggal();
            // Menandai menu aktif di sidebar
            const currentUrl = window.location.href;
            const sidebarLinks = document.querySelectorAll('.sidebar ul li a');
            sidebarLinks.forEach(link => {
                if (currentUrl.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
            // Pastikan link "Perizinan" selalu aktif di halaman ini
            const perizinanLink = document.querySelector('a[href*="pengajuan-karyawan"]');
            if (perizinanLink) {
                 // Hapus dulu semua class active
                sidebarLinks.forEach(link => link.classList.remove('active'));
                // Tambahkan class active ke link perizinan
                perizinanLink.classList.add('active');
            }
        });
    </script>
</body>
</html>