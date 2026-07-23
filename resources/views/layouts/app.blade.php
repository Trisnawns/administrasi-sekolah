<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administrasi Sekolah')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box !important;
        }

        body {
            background: #f0f2f7;
            margin: 0;
            overflow-x: hidden;
        }

        /* Custom Scrollbar Global */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f1f3f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ===== SIDEBAR DENGAN LEBAR & WARNA UNIFORM 100% ===== */
        #sidebar {
            width: 240px !important;
            min-width: 240px !important;
            max-width: 240px !important;
            height: 100vh !important;
            max-height: 100vh !important;
            background: #2c3e6b !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            z-index: 1050 !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Header Sidebar */
        .sidebar-brand {
            width: 100% !important;
            padding: 16px 18px 14px !important;
            border-bottom: 1px solid rgba(255,255,255,0.07) !important;
            background: #2c3e6b !important;
            flex-shrink: 0 !important;
            box-sizing: border-box !important;
        }
        .sidebar-brand .brand-icon {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
        }
        .sidebar-brand .brand-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            margin-top: 4px;
            line-height: 1.2;
        }
        .sidebar-brand .brand-sub {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.45);
            margin-top: 2px;
        }

        /* Container Menu (Scroll tanpa gutter scrollbar agar tidak ciut) */
        .sidebar-menu-scroll {
            width: 100% !important;
            flex: 1 1 auto !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-bottom: 10px !important;
            background: #2c3e6b !important;
            box-sizing: border-box !important;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none;  /* IE and Edge */
        }
        .sidebar-menu-scroll::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera (Sembunyikan scrollbar agar lebar presisi) */
        }

        .sidebar-section-label {
            width: 100% !important;
            font-size: 0.65rem;
            font-weight: 600;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 12px 18px 4px !important;
            box-sizing: border-box !important;
        }

        .nav-link-item {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 7px 18px !important;
            color: rgba(255,255,255,0.65) !important;
            font-size: 0.81rem !important;
            font-weight: 400 !important;
            text-decoration: none !important;
            border-radius: 0 !important;
            transition: all 0.15s ease !important;
            border-left: 3px solid transparent !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .nav-link-item i {
            font-size: 0.9rem;
            width: 18px;
            text-align: center;
        }
        .nav-link-item:hover {
            color: rgba(255,255,255,0.95) !important;
            background: rgba(255,255,255,0.08) !important;
            padding-left: 21px !important;
        }
        .nav-link-item.active {
            color: #fff !important;
            background: rgba(255,255,255,0.12) !important;
            border-left: 3px solid #7da3d9 !important;
            font-weight: 500 !important;
        }

        /* Footer Sidebar (Warna Menyatu Seragam 100%) */
        .sidebar-footer {
            width: 100% !important;
            flex-shrink: 0 !important;
            padding: 12px 18px !important;
            border-top: 1px solid rgba(255,255,255,0.07) !important;
            background: #2c3e6b !important; /* Warna seragam dengan sidebar */
            box-sizing: border-box !important;
        }

        /* Backdrop overlay mobile */
        #sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1040;
        }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: 240px !important;
            min-height: 100vh;
            transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Navbar */
        #top-navbar {
            background: #fff;
            border-bottom: 1px solid #e8eaf0;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .page-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1a2340;
            margin: 0;
        }

        .user-dropdown .btn {
            background: #f4f6fb;
            border: 1px solid #e2e6f0;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.82rem;
            font-weight: 500;
            color: #3a4460;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .user-dropdown .btn:hover {
            background: #eaecf5;
            border-color: #cbd5e1;
        }
        .user-avatar {
            width: 28px; height: 28px;
            background: #2c3e6b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .dropdown-menu {
            border: 1px solid #e8eaf0;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            padding: 6px;
            min-width: 180px;
        }
        .dropdown-item {
            border-radius: 6px;
            font-size: 0.83rem;
            padding: 8px 12px;
            color: #3a4460;
            transition: all 0.15s ease;
        }
        .dropdown-item:hover { background: #f4f6fb; }
        .dropdown-item.text-danger:hover { background: #fff5f5; }

        /* Konten */
        .content-area {
            padding: 20px;
        }

        /* Interaktivitas Card & Table */
        .card {
            border: 1px solid #e8eaf0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: all 0.2s ease;
        }
        .card-interactive:hover {
            box-shadow: 0 6px 20px rgba(44, 62, 107, 0.08);
            transform: translateY(-2px);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #edf0f5;
            padding: 14px 18px;
            border-radius: 12px 12px 0 0 !important;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1a2340;
        }
        .card-body { padding: 18px; }

        /* Stat Card Interactive */
        .stat-card {
            background: white;
            border: 1px solid #e8eaf0;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(44, 62, 107, 0.08);
            border-color: #cbd5e1;
        }
        .stat-card .stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: transform 0.2s ease;
        }
        .stat-card:hover .stat-icon {
            transform: scale(1.08);
        }
        .stat-card .stat-label {
            font-size: 0.75rem;
            color: #8a92a6;
            font-weight: 500;
            margin-bottom: 2px;
        }
        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a2340;
            line-height: 1;
        }

        /* Table Row Hover Interaktivitas */
        .table tbody tr {
            transition: background-color 0.15s ease;
        }
        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Tombol Interaktif */
        .btn {
            transition: all 0.15s ease;
        }
        .btn:active {
            transform: scale(0.97);
        }
        .btn-navy {
            background: #2c3e6b;
            color: white;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-navy:hover {
            background: #223257;
            color: white;
            box-shadow: 0 4px 12px rgba(44, 62, 107, 0.2);
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
        }
        .alert-success { background: #f0faf4; color: #276749; }
        .alert-danger  { background: #fff5f5; color: #c53030; }

        /* ===== RESPONSIVE RULES ===== */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #main-content {
                margin-left: 0 !important;
            }
            .content-area {
                padding: 14px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Backdrop Overlay Mobile -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- ===== SIDEBAR DYNAMIC ACCORDING TO ROLE ===== -->
    <div id="sidebar">
        @if(auth()->user()->hasRole('super_admin'))
            @include('partials.sidebar-admin')
        @elseif(auth()->user()->hasRole('guru'))
            @include('partials.sidebar-guru')
        @elseif(auth()->user()->hasRole('murid'))
            @include('partials.sidebar-murid')
        @endif
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div id="main-content">

        <!-- Navbar Atas -->
        <div id="top-navbar">
            <div class="d-flex align-items-center">
                <!-- Hamburger Button Mobile -->
                <button class="btn btn-sm btn-light border-0 me-2 d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5" style="color:#2c3e6b;"></i>
                </button>
                <h6 class="page-title text-truncate" style="max-width:200px;">@yield('page-title', 'Dashboard')</h6>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                @php
                    $unreadNotifCount = \App\Models\Notifikasi::where('user_id', auth()->id())->where('is_read', false)->count();
                @endphp
                <!-- Bell Notifikasi Interaktif -->
                <a href="{{ route('notifikasi.index') }}" class="position-relative text-decoration-none text-secondary" style="font-size:1.15rem;padding:4px 8px;transition:transform 0.15s ease;" title="Lihat Notifikasi" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="bi bi-bell"></i>
                    @if($unreadNotifCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">
                            {{ $unreadNotifCount }}
                        </span>
                    @endif
                </a>

                <div class="user-dropdown dropdown">
                    <button class="btn dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Area Konten -->
        <div class="content-area">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 shadow-sm">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('show');
            if (sidebar.classList.contains('show')) {
                overlay.style.display = 'block';
            } else {
                overlay.style.display = 'none';
            }
        }
    </script>
    @stack('scripts')
</body>
</html>