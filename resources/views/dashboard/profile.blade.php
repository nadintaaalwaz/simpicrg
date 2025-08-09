<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Karyawan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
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
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
            border-bottom: 1px solid #ddd;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header i {
            margin-right: 10px;
        }

        .profile-card {
            background-color: #6A1B1A;
            border-radius: 20px;
            padding: 30px;
            max-width: 600px; 
            margin: 0 auto;
            text-align: center;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 10px;
            border-radius: 50%;
        }

        .profile-card h2 {
            margin-top: 0px;
            margin-bottom: 10px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .profile-card form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }
        .form-group {
            display: flex;
            align-items: center;
            width: 90%;
            gap: 15px; 
        }
        .form-group label {
            width: 120px;
            text-align: left;
            flex-shrink: 0;
            color: white;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            border: none;
            font-size: 16px;
            outline: none;
        }
        .password-wrapper {
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            width: 100%;
        }
        .password-wrapper i {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: #777;
        }
        .form-group .readonly-input {
            background-color: #e9ecef;
            color: #495057;
        }
        .profile-card button {
            width: auto;
            padding: 8px 40px;
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 15px;
        }
        .edit-icon-label {
            position: absolute;
            bottom: 9px;
            right: 9px;
            background-color: #ffffff;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 3px rgba(0,0,0,0.2);
        }
        .edit-icon-label i {
            color: #600000;
            font-size: 12px;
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
            .header {
                top: 60px; 
                left: 0;
                width: 100%;
            }
            .main-content { 
                margin-left: 0; 
                padding: 100px 20px 20px 20px; 
            }
            .profile-card {
                width: 100%; 
                padding: 20px; 
                margin-top: 20px; 
            }
            .form-group { 
                flex-direction: column; 
                align-items: flex-start; 
                width: 100%; 
            }
            .form-group label { 
                width: 100%; 
                margin-bottom: 5px; 
            }
            .form-group input[type="text"],
            .form-group input[type="email"],
            .form-group .password-wrapper { 
                width: 100%; 
            }
            .profile-card {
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
                <li><a href="{{ route('profile') }}" class="active"><i class="fas fa-user"></i> Profile</a></li>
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
                PROFILE
            </div>

            <div class="profile-card">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div style="position: relative; display: inline-block;">
                        <img src="{{ asset('storage/' . $user->foto_profile) }}" alt="Foto Profil" class="profile-photo" id="photoPreview">
                        <label for="fotoInput" class="edit-icon-label">
                            <i class="fas fa-pen"></i>
                        </label>

                    </div>
                    <input type="file" name="foto_profile" id="fotoInput" accept="image/*" style="display: none;">
                    
                    <h2>{{ $user->nama }}</h2>

                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; width: 90%; margin: 0 auto;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <input type="text" id="jenis_kelamin" name="jenis_kelamin" value="{{ $user->jenis_kelamin }}" class="readonly-input" readonly>
                    </div>

                    <div class="form-group">
                        <label for="divisi">Divisi</label>
                        <input type="text" id="divisi" name="divisi" value="{{ $user->division->name ?? '-' }}" class="readonly-input" readonly>
                    </div>

                    <div class="form-group">
                        <label for="passwordField">Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" placeholder="Kosongkan jika tidak ganti" id="passwordField">
                            <i class="fas fa-eye" id="togglePassword"></i>
                        </div>
                    </div>

                    <button type="submit">Update</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        // Script untuk toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('passwordField');
        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });

        // Script untuk preview gambar
        const fotoInput = document.getElementById('fotoInput');
        const photoPreview = document.getElementById('photoPreview');
        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.setAttribute('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });

        // Script untuk sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>
