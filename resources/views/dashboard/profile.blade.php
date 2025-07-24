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
            width: 250px; /* INI YANG MENENTUKAN UKURAN SIDEBAR */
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
            padding: 12px 20px;           /* INI yang mengatur jarak dari kiri-kanan dan atas-bawah */
            border-radius: 10px;
            transition: background 0.3s;
            font-size: 16px;              /* Ukuran teksnya */
        }

        .sidebar ul li a:hover {
            background-color: #8b2c2a;
        }

        .sidebar ul li i {
            margin-right: 10px;           /* INI yang mengatur jarak antara ikon dan tulisan */
            width: 20px;                  /* Lebar tetap ikon */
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
        
        #togglePassword {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }

        .overlay.active {
            display: block;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #600000;
        }

        .header i {
            margin-right: 10px;
        }

        .profile-card {
            background-color: #6A1B1A;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            color: white;
            margin: 0 auto;
            text-align: center;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 10px;
            border-radius: 50%; /* bikin bulat */
        }

        .profile-card h2 {
            margin-bottom: 20px;
        }

        .profile-card form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }

        .profile-card input {
            width: 80%;
            padding: 10px;
            border-radius: 20px; /* ✅ Sudut lebih melengkung */
            border: none;
            font-size: 16px;
            outline: none;
        }

        .profile-card button {
            width: 80%;
            padding: 10px;
            background-color: white;
            color: #6A1B1A;
            font-weight: bold;
            border: none;
            border-radius: 20px; /* Ubah dari 8px ke 20px untuk lengkungan lebih halus */
            cursor: pointer;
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

            .profile-card {
                width: 100%;
                padding: 20px;
                margin-top: 20px;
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
                <a href="{{ route('dashboard.dashboard_karyawan') }}" style="color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                </a>
                PROFILE
            </div>

            <!-- Di dalam <div class="profile-card"> -->
            <div class="profile-card">
                <div style="position: relative; display: inline-block;">
                    <img src="{{ asset('storage/' . $user->foto_profile) }}" alt="Foto Profil" class="profile-photo">

                    <label for="fotoInput" style="
                        position: absolute;
                        bottom: 8px;
                        right: 8px;
                        background-color: #ffffff;
                        border-radius: 50%;
                        padding: 6px;
                        cursor: pointer;
                        box-shadow: 0 0 3px rgba(0,0,0,0.2);
                    ">
                        <i class="fas fa-pen" style="color: #600000; font-size: 12px;"></i>
                    </label>
                </div>
                <input type="file" name="foto_profile" id="fotoInput" accept="image/*" style="display: none;">
                <h2>{{ $user->nama }}</h2>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if (session('success'))
                        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; width: 80%;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ $user->nama }}">
                    <input type="email" name="email" placeholder="Email" value="{{ $user->email }}">
                    <input type="text" name="jenis_kelamin" placeholder="Jenis Kelamin" value="{{ $user->jenis_kelamin }}" readonly>
                    <input type="text" name="divisi" placeholder="Divisi" value="{{ $user->division->name ?? '-' }}" readonly>

                    <div style="position: relative; width: 80%;">
                        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti" id="passwordField" style="width: 100%;">
                        <i class="fas fa-eye" id="togglePassword" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
                    </div>

                    <input type="file" name="foto_profile" id="fotoInput" accept="image/*" style="display: none;">

                    <button type="submit">Update</button>
                </form>
            </div>
        </div>
    </div>
    <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('passwordField');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
    </script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>
