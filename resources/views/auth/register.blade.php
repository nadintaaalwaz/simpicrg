<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registrasi - SIMPI-CRG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css" />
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
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #600000;
            color: white;
            height: 135vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar img {
            width: 90%;
            margin-bottom: 0px;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-top: 60px;
        }

        .main-content h3 {
            font-size: 22px;
            font-weight: bold;
            color: #600000;
            margin-bottom: 30px;
            text-align: center;
            margin-top: 0px;
        }
        .register-box {
        background-color: #600000;
        padding: 40px;
        border-radius: 20px;
        color: white;
        width: 500px;           /* ✅ Lebar besar untuk desktop */
        max-width: 100%;
        box-shadow: 0 0 25px rgba(255, 0, 0, 0.4); /* Efek glow emas */
        }
        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: row;
            align-items: center;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 0;
            margin-right: 15px;
            width: 150px;
            flex-shrink: 0;
        }

        .form-group input,
        .form-group select,
        .form-group .password-wrapper,
        .form-group .input-wrapper {
            flex: 1;
        }

        .form-group input,
        .form-group select {
            padding: 12px 15px;
            border: none;
            border-radius: 20px;
            background-color: white;
            color: black;
            font-size: 14px;
            width: 100%;
        }
        /* Efek bayangan emas untuk input, select, dan file upload */
        .form-group input,
        .form-group select,
        .form-group .password-wrapper input,
        .input-wrapper input[type="file"] {
            box-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
            transition: box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group .password-wrapper input:focus,
        .input-wrapper input[type="file"]:focus {
            outline: none;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.8);
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        #togglePassword {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }

        .file-note {
            font-size: 11px;
            color: #fff;
            margin-top: 5px;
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
            font-size: 18px;
        }

        /* CSS BARU UNTUK LINK LOGIN */
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: rgb(255, 216, 20);
            font-weight: bold;
            text-decoration: underline;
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
        }

        .mobile-navbar img {
            height: 30px;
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
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 999;
        }

        .overlay.active {
            display: block;
        }

        select {
            background-repeat: no-repeat;
            background-position: right 1.2em center;
            background-size: 12px;
            padding-right: 3em;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        .simpi-logo {
            height: 40px;
        }
        /* Efek glow emas di box form */
        .register-box {
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.3); /* gold glow */
        transition: box-shadow 0.3s ease-in-out;
        position: relative;
        z-index: 1;
        }

        .register-box:hover {
        box-shadow: 0 0 15px rgba(255, 0, 0, 0.8);
        }

        /* Animasi lucu untuk user image */
        @keyframes tuingTuing {
        0%, 100% {
            transform: rotate(0deg) scale(1);
        }
        25% {
            transform: rotate(5deg) scale(1.05);
        }
        50% {
            transform: rotate(-5deg) scale(0.95);
        }
        75% {
            transform: rotate(3deg) scale(1.02);
        }
        }

        .user-image-tuing {
        width: 65px;
        height: 65px;
        display: block;
        margin: 0 auto 10px;
        animation: tuingTuing 2s infinite ease-in-out;
        }
        .bubble {
        position: absolute;
        border-radius: 50%;
        animation: floatBubble 8s infinite ease-in-out;
        z-index: 0;
        opacity: 0.6;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        @keyframes floatBubble {
        0% {
            transform: translateY(0) scale(1);
            opacity: 0.7;
        }
        50% {
            transform: translateY(-100px) scale(1.2);
            opacity: 0.3;
        }
        100% {
            transform: translateY(0) scale(1);
            opacity: 0.6;
        }
        }

        .bubble1 { width: 30px; height: 30px; left: 10%; top: 85%; background-color: #ff6b6b; animation-delay: 0s; }
        .bubble2 { width: 40px; height: 40px; left: 80%; top: 90%; background-color: #6bc5ff; animation-delay: 2s; }
        .bubble3 { width: 25px; height: 25px; left: 25%; top: 88%; background-color: #ffe66d; animation-delay: 1s; }
        .bubble4 { width: 35px; height: 35px; left: 70%; top: 75%; background-color: #a29bfe; animation-delay: 3s; }
        .bubble5 { width: 28px; height: 28px; left: 50%; top: 95%; background-color: #55efc4; animation-delay: 4s; }

        .bubble6 { width: 35px; height: 35px; left: 15%; top: 5%; background-color: #74b9ff; animation-delay: 1s; }
        .bubble7 { width: 40px; height: 40px; left: 85%; top: 3%; background-color: #fab1a0; animation-delay: 2s; }
        .bubble8 { width: 30px; height: 30px; left: 40%; top: 0%; background-color: #fd79a8; animation-delay: 0.5s; }

        @media screen and (max-width: 768px) {
            .mobile-navbar {
                display: flex;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100vh;
                background-color: #600000;
                transition: left 0.3s ease;
                z-index: 1001;
            }

            .sidebar.active {
                left: 0;
            }

            .container {
                display: block;
                padding-top: 60px;
            }

            .main-content {
                padding: 10px;
                width: 100%;
                margin-top: 0;
            }

            .form-group {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group label {
                width: auto;
                margin-right: 0;
                margin-bottom: 6px;
            }

            .register-box {
                width: 90%;
                max-width: 340px;
                padding: 25px;
            }

            .register-box h2 {
                font-size: 20px;
            }

            .form-group label {
                font-size: 14px;
            }

            .form-group input,
            .form-group select {
                font-size: 14px;
                padding: 10px 12px;
            }

            .password-wrapper input {
                padding-right: 40px;
            }

            .submit-btn button {
                font-size: 16px;
                padding: 8px 16px;
            }

            .file-note {
                font-size: 10px;
                margin-left: 0;
            }
            .simpi-logo {
                height: 28px;
            }
        }
    </style>
</head>

<body>
    <div class="mobile-navbar">
        <div class="hamburger" onclick="toggleSidebar()">☰</div>
    </div>

    <div class="overlay" onclick="toggleSidebar()"></div>

    <div class="container">
        <div class="sidebar" id="sidebar">
            <img src="/logo.png" alt="Logo" />
        </div>

        <div class="main-content">
            <h3 style="text-align:center;">
                SILAHKAN BUAT AKUN ANDA DI 
                <img src="/simpi.png" alt="SIMPI-CRG" style="height:40px; vertical-align:middle;" class="simpi-logo">
            </h3>

            <!-- Bubble animasi latar belakang -->
            <div class="bubble bubble1"></div>
            <div class="bubble bubble2"></div>
            <div class="bubble bubble3"></div>
            <div class="bubble bubble4"></div>
            <div class="bubble bubble5"></div>
            <div class="bubble bubble6"></div>
            <div class="bubble bubble7"></div>
            <div class="bubble bubble8"></div>

            <form action="{{ url('/register') }}" method="POST" enctype="multipart/form-data" class="register-box">
                @csrf
                <h2 style="display: flex; flex-direction: column; align-items: center;">
                    <img src="/user.png" alt="User Icon Lucu" class="user-image-tuing" />
                    <span>Registrasi</span>
                </h2>

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" name="name" required />
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div style="flex: 1;">
                        <input type="email" name="email" required id="email" />
                        <div id="email-error" style="color: #ffcccc; font-size: 12px; margin-top: 5px;"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="gender">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="division">Divisi</label>
                    <select name="divisi_id" required>
                        <option value="">Pilih</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id_divisi }}">{{ $division->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" required id="password" />
                        <i class="fa-solid fa-eye" id="togglePassword"></i>
                    </div>
                </div>
                <div id="password-error" style="color: #ffcccc; font-size: 12px; margin-top: -10px; margin-bottom: 10px;"></div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" required id="password_confirmation" style="padding-right: 45px;" />
                        <i class="fa-solid fa-eye" id="toggleConfirmPassword" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #777;"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="photo">Upload Foto Profil</label>
                    <div class="input-wrapper">
                        <input type="file" name="foto_profile" accept=".jpg,.jpeg,.png" required id="foto_profile" />
                        <div class="file-note">Hanya mendukung JPG, JPEG, PNG, max 2MB</div>
                        <div class="file-error" id="foto_error" style="color: #ffcccc; font-size: 12px; margin-top: 5px;"></div>
                    </div>
                </div>

                <div class="submit-btn">
                    <button type="submit">Registrasi</button>
                </div>

                <div class="login-link">
                    Anda sudah memiliki akun? <a href="{{ route('login') }}">Login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#password_confirmation');

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
    <script>
        document.getElementById('foto_profile').addEventListener('change', function () {
            const fileInput = this;
            const file = fileInput.files[0];
            const errorDiv = document.getElementById('foto_error');

            if (file && file.size > 2 * 1024 * 1024) {
                errorDiv.textContent = 'Ukuran foto melebihi 2MB. Silakan unggah foto yang lebih kecil.';
                fileInput.value = ''; // Reset input file
            } else {
                errorDiv.textContent = '';
            }
        });
    </script>
    <script>
        const passwordInput = document.getElementById('password');
        const submitButton = document.querySelector('button[type="submit"]');
        const passwordError = document.getElementById('password-error');

        passwordInput.addEventListener('input', function () {
            const passwordValue = passwordInput.value;

            if (passwordValue.length < 8) {
                passwordError.textContent = 'Password minimal harus 8 karakter.';
                submitButton.disabled = true;
                submitButton.style.opacity = 0.6;
                submitButton.style.cursor = 'not-allowed';
            } else {
                passwordError.textContent = '';
                submitButton.disabled = false;
                submitButton.style.opacity = 1;
                submitButton.style.cursor = 'pointer';
            }
        });
    </script>
    <script>
        const emailInput = document.getElementById('email');
        const emailError = document.getElementById('email-error');
        const submitBtn = document.querySelector('button[type="submit"]');

        let emailTimeout = null;

        emailInput.addEventListener('input', function () {
            clearTimeout(emailTimeout);

            emailTimeout = setTimeout(() => {
                const email = emailInput.value;

                if (!email) return;

                fetch(`/check-email?email=${encodeURIComponent(email)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.exists) {
                            emailError.textContent = 'Email ini sudah terdaftar.';
                            submitBtn.disabled = true;
                            submitBtn.style.opacity = 0.6;
                            submitBtn.style.cursor = 'not-allowed';
                        } else {
                            emailError.textContent = '';
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = 1;
                            submitBtn.style.cursor = 'pointer';
                        }
                    })
                    .catch(() => {
                        emailError.textContent = 'Terjadi kesalahan saat mengecek email.';
                    });
            }, 500); // tunda sedikit agar tidak terlalu sering request
        });
    </script>
</body>
</html>