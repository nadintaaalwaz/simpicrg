<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan</title>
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
        }

        .main-content h1 {
            margin-top: 0;
            margin-bottom: 5px;
            color: #600000;
            font-size: 28px;
        }

        .main-content h3 {
            font-size: 18px;
            font-weight: bold; 
            color: #600000;   
            margin-top: 0;
        }

        .table-container {
            margin-top: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #600000;
            color: white;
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
            display: none;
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
        .logo-mobile-inline {
            display: none;
            vertical-align: middle;
            margin-left: 10px;
            height: 40px;
        }
        .logo-kanan-atas {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 10;
        }

        .logo-kanan-atas img {
            height: 50px;
        }
                        
        @media (max-width: 768px) {
            .mobile-navbar {
                display: flex;
                height: 60px;
            }

            .sidebar {
                left: -250px;
                overflow-y: auto;
                height: 100%;
            }

            .sidebar.active {
                left: 0; 
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
                padding-top: 80px; 
            }

            .main-content h1 {
                font-size: 24px;
            }

            .main-content h3 {
                font-size: 16px;
            }
            .logo-kanan-atas {
                display: none !important; 
            }

            .logo-mobile-inline {
                display: inline-block;
                height: 50px;
                margin-left: 10px;
                vertical-align: middle;
            }

            .welcome-heading {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
            }

            .welcome-heading span {
                flex: 1;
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
            

            <h1>DASHBOARD KARYAWAN</h1>
            <!-- Logo untuk desktop -->
            <div class="logo-kanan-atas">
                <img src="{{ asset('simpi.png') }}" alt="SIMPI Logo">
            </div>
            <h3 class="welcome-heading">
                <span>HALO SELAMAT DATANG {{ strtoupper($nama) }} </span>
                <img src="{{ asset('simpi.png') }}" alt="SIMPI Logo" class="logo-mobile-inline">
            </h3>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>TANGGAL HARI INI</th>
                            <th>JAM MASUK</th>
                            <th>JAM KELUAR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</td>
                            <td>
                                @if(isset($presensi) && $presensi->jam_masuk)
                                    {{ \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i:s') }}
                                @else
                                    <span style="color: red;">Belum Presensi Masuk</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($presensi) && $presensi->jam_keluar)
                                
                                    {{ \Carbon\Carbon::parse($presensi->jam_keluar)->format('H:i:s') }}
                                @else
                                    <span style="color: red;">Belum Presensi Keluar</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
            
            <!-- TAMBAHAN GRAFIK & DAFTAR PENGAJUAN (UI SAJA) -->
            <div style="display: flex; flex-wrap: wrap; gap: 30px; margin-top: 40px;">
                <!-- Grafik Absensi Bulat -->
                <div style="flex: 1; min-width: 300px; background-color: #fff; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 10px;">
                    <h3>Rekap Absensi</h3>
                    <label for="periode">Pilih Periode:</label>
                    {{-- Filter Periode Baru yang Fungsional --}}
                    <select class="form-select w-auto" style="width: auto; border-radius: 6px; padding: 8px 10px;" id="filterPeriode" onchange="window.location.href = '{{ route('dashboard.dashboard_karyawan') }}?periode=' + this.value;">
                        <option value="hari" {{ $periode == 'hari' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="minggu" {{ $periode == 'minggu' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="bulan" {{ $periode == 'bulan' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="tahun" {{ $periode == 'tahun' ? 'selected' : '' }}>Tahun Ini</option>
                    </select>

                    <!-- Chart dipusatkan -->
                    <div style="display: flex; justify-content: center; margin-top: 20px;">
                        <div style="width: 320px; height: 320px;">
                            <canvas id="absensiChart" width="320" height="320"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Daftar Pengajuan dengan Scroll -->
                <div style="flex: 1; min-width: 300px; background-color: #fff; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 10px; max-height: 540px; display: flex; flex-direction: column;">
                    <h3>Daftar Perizinan</h3>

                    <!-- SEARCH FILTER -->
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="searchInput" placeholder="Cari berdasarkan jenis pengajuan atau tanggal..." 
                            style="width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px;">
                    </div>

                    <!-- LIST PENGAJUAN SCROLLABLE -->
                    <div id="pengajuanScroll" class="pengajuan-list" style="overflow-y: auto; flex: 1;">
                        @forelse ($pengajuan as $p)
                            <div class="pengajuan-item" style="border: 1px solid #ccc; border-radius: 8px; padding: 10px; margin-bottom: 15px;">
                                <p style="margin-bottom: 10px;">
                                    <strong>Perizinan</strong> {{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('l, d M Y') }}

                                    {{-- Badge Keterangan (Izin, Sakit, Cuti) dengan warna dinamis --}}
                                    @php
                                        $badgeColor = '#6c757d'; // Default (abu-abu)
                                        if ($p->keterangan == 'Izin') $badgeColor = '#50a5f1'; // Hijau
                                        if ($p->keterangan == 'Sakit') $badgeColor = '#6f42c1'; // Merah
                                        if ($p->keterangan == 'Cuti') $badgeColor = '#f1b44c'; // Kuning
                                    @endphp
                                    <span style="background-color:{{ $badgeColor }}; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; float: right;">
                                        {{ strtoupper($p->keterangan) }}
                                    </span>
                                </p>
                                <p>Nama: <strong>{{ $p->user->nama ?? 'User tidak ditemukan' }}</strong></p>
                                <p>Mulai: <span style="color: green;">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y') }}</span></p>
                                <p>Selesai: <span style="color: red;">{{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}</span></p>
                                
                                {{-- Status Pengajuan dengan warna dinamis --}}
                                @php
                                    $statusColor = 'gray'; // Default
                                    if ($p->status == 'Disetujui') $statusColor = 'green';
                                    if ($p->status == 'Ditolak') $statusColor = 'red';
                                @endphp
                                <p style="font-size: 12px; margin-top: 10px;">
                                    <span style="color: {{ $statusColor }};">
                                        Status: <strong>{{ $p->status }}</strong>
                                    </span>
                                </p>
                            </div>
                        @empty
                            {{-- Tampilkan pesan ini jika tidak ada data pengajuan --}}
                            <div class="pengajuan-item" style="text-align: center; color: #6c757d; padding: 20px;">
                                <p>Belum ada data perizinan.</p>
                            </div>
                        @endforelse
                    </div>

            <!-- CHART JS -->
             @php
                $hadir = $chartData->hadir ?? 0;
                $cuti = $chartData->cuti ?? 0;
                $izin = $chartData->izin ?? 0;
                $sakit = $chartData->sakit ?? 0;
                $belum = $chartData->belum ?? 0;

                // Cek jika belum presensi masuk atau keluar
                if (!isset($presensi) || !$presensi->jam_masuk || !$presensi->jam_keluar) {
                    $belum += 1;
                }
            @endphp
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const ctx = document.getElementById('absensiChart').getContext('2d');

                const absensiChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Hadir', 'Belum Absen', 'Cuti', 'Izin', 'Sakit'],
                        datasets: [{
                            data: [
                                {{ $hadir }},
                                {{ $belum }},
                                {{ $cuti }},
                                {{ $izin }},
                                {{ $sakit }}
                            ],
                            backgroundColor: ['#34c38f', '#f46a6a', '#f1b44c', '#50a5f1', '#6f42c1'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });

                // FILTER FUNCTION UNTUK SEARCH
                document.getElementById("searchInput").addEventListener("keyup", function() {
                    const filter = this.value.toLowerCase();
                    const items = document.querySelectorAll(".pengajuan-item");

                    items.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        item.style.display = text.includes(filter) ? "" : "none";
                    });
                });
            </script>
</body>
</html>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
</html>