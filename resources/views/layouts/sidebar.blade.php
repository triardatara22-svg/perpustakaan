<div class="sidebar">
    <div class="sidebar-header">
        <div class="logo-box">🏠</div>
        <h4>Kos Cilado</h4>
        @php 
            $userRole = Auth::check() ? trim(strtolower(Auth::user()->role)) : 'guest'; 
        @endphp
        <small class="badge bg-light text-dark opacity-75">
            {{ $userRole === 'admin' ? 'Administrator' : 'Penghuni Kos' }}
        </small>
    </div>

    <nav class="sidebar-nav">
        <ul class="sidebar-menu">
            
            {{-- 1. DASHBOARD UTAMA --}}
            <li>
                {{-- Admin ke dashboard bersih, Penghuni dipaksa bawa parameter display --}}
                <a href="{{ $userRole === 'admin' ? route('buku.index') : route('buku.index', ['display' => 'penghuni']) }}"
                   class="menu-link {{ (request()->routeIs('buku.index') && !request()->has('display')) ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>
            </li>

            {{-- 2. PESAN KOS --}}
            <li>
                {{-- Route ini sekarang bisa dibuka siapa saja (termasuk Admin) --}}
                <a href="{{ route('buku.index', ['display' => 'penghuni']) }}"
                   class="menu-link {{ request()->query('display') === 'penghuni' ? 'active' : '' }}">
                    <span class="icon">✍️</span> Pesan Kos
                </a>
            </li>

            <li class="menu-divider" style="margin: 20px 0 10px; padding-left: 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.5);">
                Menu Administrasi
            </li>

            {{-- MENU KHUSUS ADMIN --}}
            @if($userRole === 'admin')
                <li>
                    <a href="{{ route('buku.laporan') }}"
                       class="menu-link {{ request()->routeIs('buku.laporan') ? 'active' : '' }}">
                        <span class="icon">📄</span> Laporan
                    </a>
                </li>

                <li>
                    <a href="{{ route('buku.setting') }}"
                       class="menu-link {{ request()->routeIs('buku.setting') ? 'active' : '' }}">
                        <span class="icon">⚙️</span> Setting
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('buku.profile') }}"
                       class="menu-link {{ request()->routeIs('buku.profile') ? 'active' : '' }}">
                        <span class="icon">👤</span> Profile Admin
                    </a>
                </li>
            @else
                {{-- TAMPILAN TERKUNCI UNTUK PENGHUNI --}}
                <li>
                    <div class="menu-link locked" title="Akses Terbatas">
                        <span class="icon">🔒</span> Laporan
                    </div>
                </li>
                <li>
                    <div class="menu-link locked" title="Akses Terbatas">
                        <span class="icon">🔒</span> Setting
                    </div>
                </li>
                <li>
                    <div class="menu-link locked" title="Akses Terbatas">
                        <span class="icon">🔒</span> Profile Admin
                    </div>
                </li>
            @endif

            <li class="logout-section" style="margin-top: 30px; padding: 0 15px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout-custom">
                        <span class="icon">🚪</span> Keluar Sistem
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</div>

<style>
    /* CSS Sidebar Tetap Konsisten */
    .menu-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        transition: 0.3s;
    }
    .menu-link.locked {
        cursor: not-allowed;
        opacity: 0.4;
    }
    .btn-logout-custom {
        width: 100%;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        color: white;
        padding: 12px;
        border-radius: 12px;
        text-align: left;
        transition: 0.3s;
        cursor: pointer;
    }
    .btn-logout-custom:hover {
        background: rgba(231, 76, 60, 0.2);
    }
    .active {
        background: rgba(255,255,255,0.2) !important;
        border-radius: 12px;
        font-weight: bold;
    }
    .sidebar-menu li {
        list-style: none;
    }
    .sidebar-menu {
        padding-left: 0;
    }
</style>