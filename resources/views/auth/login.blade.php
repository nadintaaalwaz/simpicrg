<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - SIMPI-CRG</title>
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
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
      height: 100vh;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .sidebar img {
      width: 90%;
      margin-bottom: 20px;
    }

    .main-content {
      flex: 1;
      padding: 30px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .main-content h3 {
      font-size: 22px;
      font-weight: bold;
      color: #600000;
      margin-bottom: 20px;
      text-align: center;
    }

    .login-box {
      background-color: #600000;
      padding: 40px;
      border-radius: 20px;
      color: white;
      width: 400px;
      max-width: 100%;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
      font-weight: bold;
    }

    .icon-user {
      text-align: center;
      font-size: 50px;
      margin-bottom: 10px;
    }
    
    .password-wrapper {
        position: relative;
        width: 90%;
        margin: 10px auto;
    }

    .form-input {
      width: 100%; 
      padding: 15px;
      border: none;
      border-radius: 50px;
      display: block;
      transition: background-color 0.3s ease;
    }
    
    input[type="email"].form-input {
        width: 90%;
        margin: 10px auto;
    }

    .password-wrapper .form-input {
        padding-right: 45px;
    }
    
    .form-input.password-visible {
        background-color: #f0f8ff;
    }

    #togglePassword {
        position: absolute;
        top: 50%;
        right: 20px;
        transform: translateY(-50%);
        cursor: pointer;
        color: #777;
    }

    label {
      display: block;
      width: 80%;
      margin: 10px auto 0;
      font-weight: bold;
      text-align: center;
    }

    button {
      background-color: white;
      color: #600000;
      padding: 10px 20px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      margin-top: 13px;
      font-size: 16px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    /* === PERUBAHAN CSS DI SINI === */
    .register-link {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
      color: white; /* Atur warna teks di sekitarnya */
    }

    .register-link a {
      color: rgb(255, 216, 20); /* Ubah warna link */
      font-weight: bold;
      text-decoration: underline; /* Tambahkan garis bawah */
      /* Hapus gaya tombol */
      background: none;
      padding: 0;
      border-radius: 0;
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
      background-color: rgba(0,0,0,0.5);
      display: none;
      z-index: 999;
    }

    .overlay.active {
      display: block;
    }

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
        padding: 20px;
        width: 100%;
        margin-top: 0;
      }

      .login-box {
        width: 100%;
        max-width: 400px;
      }
      
      .password-wrapper {
        width: 100%;
      }

      input[type="email"].form-input,
      label {
        width: 100%;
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
        SELAMAT DATANG DI WEBSITE
        <img src="/simpi.png" alt="SIMPI-CRG" style="height:40px; vertical-align:middle;" class="simpi-logo">
      </h3>
      @if ($errors->any())
        <div style="color:red; text-align:center; margin-bottom:10px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
      @endif

      <form action="{{ url('/login') }}" method="POST" class="login-box">
        @csrf
        <div class="icon-user">
          <i class="fi fi-sr-user"></i>
        </div>
        <h2>Login</h2>
        @csrf <!-- Token CSRF -->

        <label for="email">Email</label>
        <input type="email" name="email" placeholder="Email" required class="form-input" />

        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" name="password" placeholder="Password" required id="password" class="form-input" />
          <i class="fa-solid fa-eye" id="togglePassword"></i>
        </div>

        <button type="submit">Submit</button>

        <div class="register-link">
          Anda belum memiliki akun? <a href="{{ route('register') }}">Registrasi</a>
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
      
      password.classList.toggle('password-visible', type === 'text');
      
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>
</html>