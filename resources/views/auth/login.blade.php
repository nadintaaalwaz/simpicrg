<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMPI-CRG</title>

    <!-- Tambahkan ini jika menggunakan ikon Flaticon UIcons -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .container {
            display: flex;
            height: 100vh;
        }
        .sidebar {
            background-color: #600000;
            width: 20%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-direction: column;
        }
        .sidebar img {
            width: 230px;
            margin-bottom: 550px;
        }
        .content {
            width: 75%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .login-box {
            background-color: #600000;
            padding: 50px;
            border-radius: 20px;
            color: white;
            width: 400px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: bold;
        }
        input[type="email"],
        input[type="password"] {
            width: 80%;
            padding: 20px;
            margin: 8px auto;
            border: none;
            border-radius: 50px;
            display: block;
        }
        button {
            background-color: white;
            color: #600000;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
        }
        .register-link {
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }
        .register-link a {
            background: white;
            color: #600000;
            padding: 5px 10px;
            border-radius: 15px;
            text-decoration: none;
        }
        .content h3 {
            font-size: 30px;
            font-weight: bold;
            color: #600000;
            margin-bottom : 20px;
        }
        label {
            display: block;
            width: 80%;
            margin: 10px auto 0;
            font-weight: bold;
            text-align: center;
        }
        .icon-user {
            text-align: center;
            font-size: 50px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <img src="/logo.png" alt="Logo"> {{-- Ganti logo sesuai file --}}
        </div>
        <div class="content">
            <h3>SELAMAT DATANG DI WEBSITE SIMPI-CRG</h3>
            <form action="{{ url('/login') }}" method="POST" class="login-box">
                @csrf
                <div class="icon-user">
                    <i class="fi fi-sr-user"></i>
                </div>
                <h2>Login</h2>

                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Email" required>

                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <div style="text-align: center;">
                    <button type="submit">Submit</button>
                </div>

                <div class="register-link">
                    Anda belum memiliki akun? <a href="{{ route('register') }}">Registrasi</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
