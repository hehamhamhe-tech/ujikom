<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kasir Pro Dark</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            /* Palet Warna Dark Modern */
            --bg-body: #0f172a;       /* Hitam Kebiruan (Background Utama) */
            --bg-panel: #1e293b;      /* Abu Gelap (Card/Sidebar) */
            --bg-hover: #334155;      /* Warna saat Mouse Hover (Lebih terang) */
            --bg-input: #0f172a;      /* Warna Input Form */
            
            --text-main: #f8fafc;     /* Teks Putih Terang */
            --text-secondary: #cbd5e1;/* Teks Abu Terang (Pengganti Muted) */
            
            --accent: #3b82f6;        /* Biru Utama */
            --accent-hover: #2563eb;
            --border: #475569;        /* Garis Batas Gelap */
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* --- OVERRIDE BOOTSTRAP (FIX WARNA GELAP) --- */
        
        /* 1. Paksa Teks jadi Terang */
        .text-dark { color: var(--text-main) !important; }
        .text-muted { color: var(--text-secondary) !important; } /* Solusi tulisan 'Total Harga' */
        
        /* 2. Label Form */
        label, .form-label {
            color: var(--text-secondary) !important;
            font-weight: 500;
        }

        /* 3. Heading */
        h1, h2, h3, h4, h5, h6 { color: var(--text-main) !important; }

        /* 4. Background Light jadi Panel Gelap */
        .bg-light { background-color: var(--bg-panel) !important; }

        /* --- PERBAIKAN TABEL (SOLUSI TOTAL STOK HILANG) --- */
        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            border-color: var(--border);
            color: var(--text-main) !important;
        }
        
        /* Header Tabel */
        .table thead th {
            color: #fff !important;
            background-color: rgba(255,255,255,0.05) !important;
            border-bottom: 2px solid var(--border);
        }

        /* Footer Tabel (Total Stok) - INI SOLUSINYA */
        .table tfoot th, .table tfoot td {
            color: #fff !important; /* Paksa Putih */
            background-color: rgba(255,255,255,0.05) !important;
            font-weight: bold;
            border-top: 2px solid var(--border);
        }

        /* Efek Hover (Solusi Warna Gelap saat Mouse Lewat) */
        .table-hover tbody tr:hover {
            color: #fff !important;
            background-color: var(--bg-hover) !important; /* Jadi Abu Terang */
        }
        
        /* Pastikan isi cell tabel juga terang */
        .table td, .table th {
            color: var(--text-main);
        }

        /* --- PERBAIKAN INPUT FORM --- */
        .form-control, .form-select, .input-group-text {
            background-color: var(--bg-input) !important; 
            border: 1px solid var(--border);
            color: #fff !important;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-input) !important;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            color: #fff !important;
        }
        
        ::placeholder { color: #64748b !important; opacity: 1; }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            background-color: var(--bg-panel);
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
            padding-top: 20px;
            border-right: 1px solid var(--border);
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
            overflow-y: auto;
        }

        .nav-link {
            color: var(--text-secondary);
            padding: 12px 25px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .nav-link i { width: 25px; text-align: center; margin-right: 10px; }

        .nav-link:hover, .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(59,130,246,0.15), transparent);
            border-left-color: var(--accent);
        }

        /* --- CONTENT WRAPPER (SOLUSI NUBRUK) --- */
        .content-wrapper {
            margin-left: 16.66667%; /* Sesuai lebar col-lg-2 */
            padding: 30px;
            width: 83.33333%;
            min-height: 100vh;
        }

        @media (max-width: 991.98px) {
            .sidebar { position: static; height: auto; width: 100%; margin-bottom: 20px; }
            .content-wrapper { margin-left: 0; width: 100%; padding: 15px; }
        }

        /* --- CARD & NAVBAR --- */
        .card {
            background-color: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .card-header {
            background-color: rgba(255,255,255,0.03) !important;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            font-weight: 600;
        }
        .top-navbar {
            background-color: var(--bg-panel);
            border-bottom: 1px solid var(--border);
            padding: 15px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <nav id="sidebar" class="col-lg-2 d-md-block sidebar collapse">
                <div class="text-center mb-4 mt-3">
                    <i class="fas fa-cash-register fa-2x text-primary mb-2"></i>
                    <h5 class="fw-bold text-white tracking-wide">KASIR PRO</h5>
                </div>
                
                <hr style="border-color: var(--border);">

                <div class="nav flex-column">
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link @if(Route::currentRouteName() === 'admin.dashboard') active @endif">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.produk.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.produk')) active @endif">
                            <i class="fas fa-box"></i> Data Produk
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="nav-link @if(str_starts_with(Route::currentRouteName(), 'admin.users')) active @endif">
                            <i class="fas fa-users"></i> Kelola User
                        </a>
                        <a href="{{ route('admin.laporan-stok') }}" class="nav-link @if(Route::currentRouteName() === 'admin.laporan-stok') active @endif">
                            <i class="fas fa-clipboard-list"></i> Laporan Stok
                        </a>
                        <a href="{{ route('petugas.laporan-transaksi') }}" class="nav-link @if(Route::currentRouteName() === 'petugas.laporan-transaksi') active @endif">
                            <i class="fas fa-chart-line"></i> Keuangan
                        </a>
                    
                    @else
                        <a href="{{ route('petugas.dashboard') }}" class="nav-link @if(Route::currentRouteName() === 'petugas.dashboard') active @endif">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="{{ route('petugas.transaksi.create') }}" class="nav-link @if(Route::currentRouteName() === 'petugas.transaksi.create') active @endif">
                            <i class="fas fa-calculator"></i> Transaksi Baru
                        </a>
                        <a href="{{ route('petugas.pelanggan.create') }}" class="nav-link @if(str_starts_with(Route::currentRouteName(), 'petugas.pelanggan')) active @endif">
                            <i class="fas fa-id-card"></i> Data Member
                        </a>
                        <a href="{{ route('petugas.transaksi.history') }}" class="nav-link @if(Route::currentRouteName() === 'petugas.transaksi.history') active @endif">
                            <i class="fas fa-history"></i> Riwayat
                        </a>
                        <a href="{{ route('petugas.laporan-transaksi') }}" class="nav-link @if(Route::currentRouteName() === 'petugas.laporan-transaksi') active @endif">
                            <i class="fas fa-file-invoice"></i> Laporan
                        </a>
                    @endif
                </div>

                <div class="mt-auto p-3 w-100 position-absolute bottom-0 start-0">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 shadow-sm">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>

            <main class="col-lg-10 content-wrapper">
                
                <nav class="navbar navbar-expand-lg top-navbar">
                    <button class="navbar-toggler d-lg-none bg-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar">
                        <i class="fas fa-bars text-white"></i>
                    </button>
                    
                    <h4 class="m-0 fw-bold text-white">@yield('title')</h4>

                    <div class="ms-auto d-flex align-items-center">
                        <div class="text-end me-3 d-none d-sm-block">
                            <small class="text-muted d-block" style="font-size: 11px;">Login Sebagai:</small>
                            <span class="fw-bold text-white">{{ auth()->user()->nama_user }}</span>
                        </div>
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold shadow" style="width: 35px; height: 35px;">
                            {{ substr(auth()->user()->nama_user, 0, 1) }}
                        </div>
                    </div>
                </nav>

                @if($message = Session::get('success'))
                    <div class="alert alert-success border-0 text-white shadow-sm d-flex align-items-center" style="background: #10b981;">
                        <i class="fas fa-check-circle me-2"></i> {{ $message }}
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($message = Session::get('error'))
                    <div class="alert alert-danger border-0 text-white shadow-sm d-flex align-items-center" style="background: #ef4444;">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ $message }}
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

                <footer class="mt-5 text-center text-muted" style="font-size: 12px;">
                    <p>&copy; 2025 Aplikasi Kasir Modern. Portfolio Project.</p>
                </footer>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                var bsAlert = new bootstrap.Alert(el);
                bsAlert.close();
            });
        }, 4000);
    </script>
</body>
</html>