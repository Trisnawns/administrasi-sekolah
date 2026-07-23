<div class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
    <div class="brand-name">Administrasi Sekolah</div>
    <div class="brand-sub">Portal Murid</div>
</div>

<div class="sidebar-menu-scroll">
    <div class="sidebar-section-label">Menu Utama</div>
    <a href="{{ route('dashboard.murid') }}"
       class="nav-link-item {{ request()->routeIs('dashboard.murid') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Jadwal</div>
    <a href="{{ route('jadwal.saya') }}"
       class="nav-link-item {{ request()->routeIs('jadwal.saya') ? 'active' : '' }}">
        <i class="bi bi-calendar3"></i> Jadwal Pelajaran Saya
    </a>

    <div class="sidebar-section-label">Izin</div>
    <a href="{{ route('izin-murid.create') }}"
       class="nav-link-item {{ request()->routeIs('izin-murid.create') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-plus"></i> Ajukan Izin
    </a>
    <a href="{{ route('izin-murid.history') }}"
       class="nav-link-item {{ request()->routeIs('izin-murid.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat Izin Saya
    </a>
</div>

<div class="sidebar-footer">
    <div style="font-size:0.72rem;color:rgba(255,255,255,0.45);">Masuk sebagai</div>
    <div style="font-size:0.8rem;font-weight:500;color:rgba(255,255,255,0.9);margin-top:2px;">
        {{ auth()->user()->name }} (Murid)
    </div>
</div>
