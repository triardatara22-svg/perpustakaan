<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Cilado App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            background: #fff5f8;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR FIXED */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #ec4899, #f472b6, #f9a8d4);
            color: white;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            border-top-right-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 10px 0 30px rgba(236, 72, 153, 0.2);
        }

        .sidebar-header {
            text-align: center;
            padding: 20px 10px;
            margin-bottom: 25px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(5px);
            border-radius: 25px;
        }

        .logo-box {
            width: 65px;
            height: 65px;
            margin: 0 auto 10px;
            background: white;
            color: #ec4899;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        /* MENU LINK */
        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: white !important;
            text-decoration: none !important;
            border-radius: 18px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
            font-weight: 500;
            border: none;
            width: 100%;
            text-align: left;
        }

        .menu-link:hover:not(.locked) {
            background: rgba(255,255,255,0.25);
            transform: translateX(8px);
        }

        .menu-link.active {
            background: white !important;
            color: #ec4899 !important;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* Style untuk Menu Terkunci */
        .menu-link.locked {
            cursor: not-allowed;
            opacity: 0.6;
            background: rgba(0, 0, 0, 0.05);
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            min-height: 100vh;
        }

        .card-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.05);
            border: 1px solid rgba(251, 207, 232, 0.5);
        }

        .btn-logout {
            background: rgba(220, 38, 38, 0.25) !important;
            margin-top: 30px;
        }

        .menu-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 20px 0 10px 15px;
            opacity: 0.7;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo-box">🏠</div>
            <h4 class="mb-0 fw-bold">Kos Cilado</h4>
            <small class="opacity-75">
                {{ Auth::user()->role == 'admin' ? 'Manajemen Admin' : 'Portal Penghuni' }}
            </small>
        </div>

        <nav>
            {{-- 1. DASHBOARD UTAMA --}}
            @if(request()->get('display') == 'penghuni')
                <div class="menu-link locked">
                    <span>🔒</span> Dashboard
                </div>
            @else
                <a href="{{ route('buku.index') }}" class="menu-link {{ (request()->routeIs('buku.index') && !request()->has('display')) ? 'active' : '' }}">
                    <span>📊</span> Dashboard
                </a>
            @endif

            {{-- 2. PESAN KOS --}}
            <a href="{{ route('buku.index') }}?display=penghuni" class="menu-link {{ request()->get('display') == 'penghuni' ? 'active' : '' }}">
                <span>✍️</span> Pesan Kos
            </a>

            {{-- 3. RIWAYAT PESANAN --}}
            <a href="{{ route('buku.riwayat') }}" class="menu-link {{ request()->routeIs('buku.riwayat') ? 'active' : '' }}">
                <span>🕒</span> Riwayat Pesanan
            </a>

            {{-- MENU KHUSUS ADMIN --}}
            @if(Auth::user()->role == 'admin')
                <div class="menu-label">Admin Menu</div>
                
                @if(request()->get('display') == 'penghuni')
                    <div class="menu-link locked"><span>🔒</span> Laporan</div>
                    <div class="menu-link locked"><span>🔒</span> Setting</div>
                    <div class="menu-link locked"><span>🔒</span> Profile Admin</div>
                @else
                    <a href="{{ route('buku.laporan') }}" class="menu-link {{ request()->routeIs('buku.laporan') ? 'active' : '' }}">
                        <span>📄</span> Laporan
                    </a>
                    <a href="{{ route('buku.setting') }}" class="menu-link {{ request()->routeIs('buku.setting') ? 'active' : '' }}">
                        <span>⚙️</span> Setting
                    </a>
                    <a href="{{ route('buku.profile') }}" class="menu-link {{ request()->routeIs('buku.profile') ? 'active' : '' }}">
                        <span>👤</span> Profile Admin
                    </a>
                @endif
            @endif

            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="menu-link btn-logout">
                    <span>🚪</span> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="card-box">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>