<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan</title>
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
            z-index: 1002;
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
            width: calc(100% - 250px);
            display: flex;
            flex-direction: column;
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

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 30px; /* jarak dari tepi */
            margin-top: 150px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-responsive-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch; 
        }

        .search-filter {
            position: fixed;
            top: 60px;
            left: 250px;
            right: 0;
            background-color: #f2f2f2;
            padding: 15px 20px;
            z-index: 998;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: left 0.3s ease;
        }

        .search-filter form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-filter input[type="text"] {
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .search-filter button,
        .search-filter a {
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-search {
            background-color: #4CAF50;
            color: white;
        }

        #resetBtn {
            background-color: #f44336;
            color: white;
        }

        th {
            background-color: #600000;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            background-color: #fff;
            border-bottom: 1px solid #ccc;
        }

        select {
            padding: 5px;
            font-size: 14px;
            border-radius: 6px;
        }

        .pagination-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding-left: 0;
            margin: 0;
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
                width: 100%;
            }

            .header {
                position: fixed;
                top: 60px;
                left: 0;
            }

            .search-filter {
                position: fixed;
                top: 120px; 
                left: 0;
                right: 0;
                background-color: #f2f2f2; 
                padding: 15px 20px;
                z-index: 997; 
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: left 0.3s ease;
                margin-bottom: 15px;
            }
            
            .table-container {
                margin: 15px;
                margin-top: 195px; 
                border-radius: 0;
                padding: 15px;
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
                <li><a href="{{ route('dashboard.superadmin') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.pengajuan') }}"><i class="fas fa-file-alt"></i> Pengajuan</a></li>
                <li><a href="{{ route('superadmin.monitoring') }}"><i class="fas fa-chart-line"></i> Monitoring</a></li>
                <li><a href="{{ route('superadmin.user.management') }}"><i class="fas fa-users-cog"></i> User Management</a></li>
            </ul>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <div class="main-content">
            <div class="header">
                <a href="{{ route('dashboard.superadmin') }}" style="margin-right: 10px; color: #600000; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Perizinan
                </a>
            </div>

            <div class="search-filter">
                <form method="GET" action="{{ route('superadmin.pengajuan') }}" id="searchForm">
                    <input 
                        type="text" 
                        name="keyword" 
                        id="searchInput"
                        value="{{ request('keyword') }}" 
                        placeholder="Cari berdasarkan nama, divisi, atau tanggal..."
                    >
                    <button type="button" id="resetBtn" style="display:none;">
                        Reset
                    </button>
                </form>
            </div>

            <div class="table-container">
                <div class="table-responsive-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="text-align: center;">Nama Lengkap</th>
                                <th style="text-align: center;">Jenis Perizinan</th>
                                <th style="text-align: center;">Tanggal</th>
                                <th style="text-align: center;">Keterangan Tambahan</th>
                                <th style="text-align: center;">Bukti</th>
                                <th style="text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans as $item)
                            <tr>
                                <td>{{ $item->user->nama ?? 'Tidak Diketahui' }}</td>
                                <td style="text-align: center;">{{ $item->keterangan }}</td>
                                <td style="text-align: center;">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} 
                                    -
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                                </td>
                                <td>{{ $item->keterangan_tambahan ?? '-' }}</td>
                                <td style="text-align: center;">
                                    @if ($item->bukti)
                                    <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank">Lihat</a>
                                    @else
                                    Tidak ada
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <select onchange="handleStatusChange(this, {{ $item->id_pengajuan }})">
                                        <option value="Menunggu" {{ $item->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Disetujui" {{ $item->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                                        <option value="Ditolak" {{ $item->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if ($pengajuans->hasPages())
                        <div class="pagination-wrapper">
                            {{ $pengajuans->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.overlay').classList.toggle('active');
        }

        function handleStatusChange(selectElement, pengajuanId) {
            const newStatus = selectElement.value;

            fetch("{{ route('pengajuan.updateStatus') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    id: pengajuanId,
                    status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Status berhasil diperbarui.");
                } else {
                    alert("Gagal memperbarui status.");
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Terjadi kesalahan.");
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("searchInput");
            const searchForm = document.getElementById("searchForm");
            const resetBtn = document.getElementById("resetBtn");

            let typingTimer;
            const delay = 400;

            if (searchInput.value.trim() !== "") {
                resetBtn.style.display = "inline-block";
            }

            searchInput.addEventListener("input", function() {
                clearTimeout(typingTimer);
                resetBtn.style.display = searchInput.value.trim() ? "inline-block" : "none";

                typingTimer = setTimeout(() => {
                    searchForm.submit();
                }, delay);
            });

            resetBtn.addEventListener("click", function() {
                searchInput.value = "";
                resetBtn.style.display = "none";
                searchForm.submit();
            });
        });
        </script>

</body>
</html>
