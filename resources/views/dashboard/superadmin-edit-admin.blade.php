<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        .header {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            margin-bottom: 30px;
        }

        .header i {
            margin-right: 10px;
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        .form-card {
            background-color: #600000;
            border-radius: 20px;
            padding: 50px;
            max-width: 700px;
            width: 100%;
            color: white;
        }

        .form-group {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .form-group label {
            width: 150px;
            font-size: 16px;
        }
        
        /* === PERUBAHAN CSS DIMULAI DI SINI === */
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select { /* Menambahkan select ke styling */
            flex: 1;
            padding: 12px;
            border-radius: 20px;
            border: none;
            font-size: 16px;
            color: #333; /* Warna teks di dalam input */
        }
        
        /* Style untuk dropdown agar panah hilang */
        .form-group select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: none; /* Menghapus gambar panah default */
            padding-left: 20px; /* Samakan padding dengan input lain */
        }
        
        .password-wrapper {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 40px; 
        }

        .password-wrapper .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
        /* === AKHIR PERUBAHAN CSS === */
        
        .form-group .form-text {
            flex: 1;
            padding-left: 10px;
            font-size: 12px;
            color: #f0f0f0;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .form-actions button,
        .form-actions a {
            padding: 10px 24px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-simpan {
            background-color: white;
            color: #600000;
        }

        .btn-batal {
            background-color: white;
            color: #600000;
        }
        
        .invalid-feedback {
            color: #ffcdd2;
            font-size: 0.9em;
            padding-left: 150px;
            margin-top: -20px;
            margin-bottom: 15px;
            display: block;
        }

        /* === CSS UNTUK RESPONSIVE SIDEBAR === */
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
            .form-card {
                padding: 30px;
            }
        }
        /* ================================= */
    </style>
</head>
<body>
    <!-- === HTML UNTUK RESPONSIVE SIDEBAR === -->
    <div class="mobile-navbar">
        <div class="hamburger" onclick="toggleSidebar()">&#9776;</div>
    </div>
    <div class="overlay" onclick="toggleSidebar()"></div>
    <!-- =================================== -->

    <div class="container">
        <div class="sidebar" id="sidebar">
            <img src="{{ asset('/logo.png') }}" alt="Logo">
            <ul>
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}" class="active"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('superadmin.user.management') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Edit Admin
                </a>
            </div>

            <div class="form-wrapper">
                <div class="form-card">
                    <form action="{{ route('superadmin.user.update', $user->id_user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                        </div>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        
                        <!-- === PERUBAHAN HTML: RADIO MENJADI DROPDOWN === -->
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <!-- ============================================= -->

                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password">
                                <i class="fas fa-eye-slash toggle-password"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label></label>
                            <span class="form-text">Kosongkan jika tidak ingin mengubah password.</span>
                        </div>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="password_confirmation" name="password_confirmation">
                                <i class="fas fa-eye-slash toggle-password"></i>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                            <a href="{{ route('superadmin.user.management') }}" class="btn-batal">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- === JAVASCRIPT UNTUK RESPONSIVE SIDEBAR === -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        const togglePasswordIcons = document.querySelectorAll('.toggle-password');
        togglePasswordIcons.forEach(icon => {
            icon.addEventListener('click', function () {
                const passwordInput = this.previousElementSibling;
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
    <!-- ======================================= -->
</body>
</html>
