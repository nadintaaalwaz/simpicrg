<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            overflow-x: hidden;
        }

        .container-fluid {
            display: flex;
            min-height: 100vh;
            padding: 0;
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

        .sidebar .logo {
            width: 90%;
            margin-bottom: 28px;
        }
        
        .sidebar .logo img {
            max-width: 100%;
            height: auto;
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
            padding: 0;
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

        .topbar {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1001;
            background-color: white;
            padding: 10px 20px;
            height: 60px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .content-wrapper {
            padding: 30px; 
            padding-top: 100px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            max-width: 300px; 
            margin: auto; 
            aspect-ratio: 1 / 1; 
        }
        .summary-box {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .summary-box i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #600000;
        }

        .table thead {
            background-color: #600000;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
        
        @media (max-width: 768px) {

            .row.mt-4 > .col-md-6 {
                width: 100%;
                max-width: 100%;
            }
            .topbar {
                left: 0 !important;
                top: 60px;
                z-index: 999;
                justify-content: flex-start;
            }
            .topbar span{
                margin-left: auto;
                font-size: 15px;
            }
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
            }
            .content-wrapper {
                padding: 20px;
                padding-top: 140px;
            }
            
        }
    </style>
</head>
<body>
    <!-- Navbar Mobile dari Template Riwayat -->
    <div class="mobile-navbar">
        <div class="hamburger" onclick="toggleSidebar()">&#9776;</div>
    </div>

    <!-- Overlay dari Template Riwayat -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <div class="container-fluid">
        <!-- Sidebar dari Template Riwayat -->
        <div class="sidebar" id="sidebar">
            <div class="logo">
                <img src="{{ asset('/logo.png') }}" alt="Logo">
            </div>
            <ul>
                <li><a href="{{route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Perizinan</a></li>
                <li><a href="{{route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <!-- Konten Super Admin (Tidak Diubah) -->
        <div class="main-content">
            <div class="topbar">
                <h5>Dashboard {{ ucfirst(Auth::user()->role) }}</h5>
                <span>Selamat datang, {{ ucfirst(Auth::user()->role) }}</span>
            </div>
            
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-4">
                        <div class="summary-box">
                            <i class="bi bi-people-fill"></i>
                            <h5>Total Karyawan</h5>
                            <p>{{ $totalKaryawan }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box">
                            <i class="bi bi-calendar-check-fill"></i>
                            <h5>Total Presensi Harian</h5>
                            <p>{{ $totalPresensiHariIni }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box">
                            <i class="bi bi-calendar-x-fill"></i>
                            <h5>Total Hari Libur</h5>
                            <p>{{ $totalHariLibur }}</p>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Tabel Hari Libur</h6>
                    </div>

                    <div class="p-3">
                        <form action="{{ route('superadmin.hari_libur.store') }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-5">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" class="form-control" name="keterangan" id="keterangan" required placeholder="Contoh: Hari Raya Idul Fitri">
                            </div>
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Tambah Hari Libur</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">No</th>
                                        <th style="text-align: center;">Keterangan</th>
                                        <th style="text-align: center;">Tanggal</th>
                                        <th style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hariLibur as $index => $libur)
                                    <tr>
                                        <td style="text-align: center;">{{ $index + 1 }}</td>
                                        <td>{{ $libur->keterangan }}</td>
                                        <td style="text-align: center;">{{ \Carbon\Carbon::parse($libur->tanggal)->format('d-m-Y') }}</td>
                                        <td style="text-align: center;">
                                            <form action="{{ route('superadmin.hari_libur.destroy', $libur->id_libur) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus hari libur ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-delete"><i class="bi bi-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if(session('success'))
                        <div class="alert alert-success m-3">
                            {{ session('success') }}
                        </div>
                        @endif
                    </div>
                </div>
                
<div class="row mt-4">
    <div class="col-12 col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Rekap Absensi</h6>
                
                <select class="form-select w-auto" style="width: auto;" id="filterPeriode" 
                        onchange="window.location.href = '{{ route('dashboard.superadmin') }}?periode=' + this.value;">
                    <option value="hari" {{ $periode == 'hari' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="minggu" {{ $periode == 'minggu' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulan" {{ $periode == 'bulan' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahun" {{ $periode == 'tahun' ? 'selected' : '' }}>Tahun Ini</option>
                </select>

            </div>
            <div class="card-body d-flex flex-column align-items-center">
                <div class="chart-container">
                    <canvas id="absensiChart"></canvas>
                </div>
                <div class="mt-3 w-100">
                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item d-flex justify-content-between"><span>Hadir</span><span>{{ $chartData['hadir'] }} Pegawai</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Terlambat</span><span>{{ $chartData['terlambat'] }} Pegawai</span></li>
                        @if($periode == 'hari')
                        <li class="list-group-item d-flex justify-content-between"><span>Belum Absen</span><span>{{ $chartData['belum_absen'] }} Pegawai</span></li>
                        @endif
                        <li class="list-group-item d-flex justify-content-between"><span>Tidak Hadir</span><span>{{ $chartData['tidak_hadir'] }} Pegawai</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Cuti</span><span>{{ $chartData['cuti'] }} Pegawai</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Izin</span><span>{{ $chartData['izin'] }} Pegawai</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Sakit</span><span>{{ $chartData['sakit'] }} Pegawai</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
                    
                    <div class="col-12 col-md-6 mb-4">
                        <div class="card h-100" style="min-height: 480px;"> 
                            <div class="card-header bg-light">
                                <h6 class="mb-2">Daftar Perizinan</h6>
                                <form method="GET" action="{{ route('dashboard.superadmin') }}">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control" name="nama" value="{{ request('nama') }}" placeholder="Cari Nama...">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <select class="form-control" name="jenis">
                                                <option value="">Semua Jenis</option>
                                                <option value="Izin" {{ request('jenis') == 'Izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="Cuti" {{ request('jenis') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                                <option value="Sakit" {{ request('jenis') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mb-2">
                                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="card-body" style="height: 360px; overflow-y: scroll;">
                                @forelse($pengajuans as $pengajuan)
                                    <div class="pengajuan-item w-100" style="border: 1px solid #eee; border-radius: 8px; padding: 10px; margin-bottom: 15px; text-align: left;">
                                        <p style="margin-bottom: 10px;">
                                            <strong>Perizinan</strong> {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('l, d M Y') }}
                                            @php
                                                $badgeColor = '#6c757d';
                                                if ($pengajuan->keterangan == 'Izin') $badgeColor = '#34c38f';
                                                else if ($pengajuan->keterangan == 'Sakit') $badgeColor = '#f46a6a';
                                                else if ($pengajuan->keterangan == 'Cuti') $badgeColor = '#f1b44c';
                                            @endphp
                                            <span style="background-color:{{ $badgeColor }}; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px; float: right;">
                                                {{ strtoupper($pengajuan->keterangan) }}
                                            </span>
                                        </p>
                                        
                                        <p>Nama: <strong>{{ $pengajuan->user->nama ?? 'User tidak ditemukan' }}</strong></p>
                                        
                                        <p>Mulai: <span style="color: green;">{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }}</span></p>
                                        
                                        <p>Selesai: <span style="color: red;">{{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}</span></p>
                                        
                                        @php
                                            $statusColor = 'gray';
                                            if ($pengajuan->status == 'Disetujui') $statusColor = 'green';
                                            else if ($pengajuan->status == 'Ditolak') $statusColor = 'red';
                                        @endphp
                                        <p style="font-size: 12px; margin-top: 10px; margin-bottom: 0;">
                                            <span style="color: {{ $statusColor }};">
                                                Status: <strong>{{ $pengajuan->status }}</strong>
                                            </span>
                                        </p>
                                    </div>
                                @empty
                                    <div class="text-center text-muted p-3">
                                        <p>Belum ada data perizinan.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Script dari Template Riwayat -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }
    </script>
</body>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('absensiChart').getContext('2d');
        const absensiChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Terlambat', 'Belum Absen','Tidak Hadir', 'Cuti', 'Izin', 'Sakit'],
                datasets: [{
                    label: 'Jumlah',
                    data: [
                        {{ $chartData['hadir'] ?? 0 }}, 
                        {{ $chartData['terlambat'] ?? 0 }}, 
                        {{ $chartData['belum_absen'] ?? 0 }},
                        {{ $chartData['tidak_hadir'] ?? 0 }}, 
                        {{ $chartData['cuti'] ?? 0 }}, 
                        {{ $chartData['izin'] ?? 0 }}, 
                        {{ $chartData['sakit'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#4caf50',   // Hadir
                        '#ffc107',   // Terlambat
                        '#f44336',   // Belum Absen
                        '#343a40',   // Tidak Hadir
                        '#2196f3',   // Cuti
                        '#ff9800',   // Izin
                        '#9c27b0'    // Sakit
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw} Pegawai`;
                            }
                        }
                    }
                }
            }
        });

        // Fungsi updateChartData() sudah tidak diperlukan lagi dan dihapus.
    </script>
</html>
