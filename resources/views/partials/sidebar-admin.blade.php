<div class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
    <div class="brand-name">Administrasi Sekolah</div>
    <div class="brand-sub">Sistem Manajemen Sekolah</div>
</div>

<div class="sidebar-menu-scroll">
    <div class="sidebar-section-label">Menu Utama</div>
    <a href="{{ route('dashboard.admin') }}"
       class="nav-link-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Data Master</div>
    <a href="{{ route('guru.index') }}"
       class="nav-link-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Guru
    </a>
    <a href="{{ route('murid.index') }}"
       class="nav-link-item {{ request()->routeIs('murid.*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard"></i> Murid
    </a>
    <a href="{{ route('kelas.index') }}"
       class="nav-link-item {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Kelas
    </a>
    <a href="{{ route('mata-pelajaran.index') }}"
       class="nav-link-item {{ request()->routeIs('mata-pelajaran.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Mata Pelajaran
    </a>

    <div class="sidebar-section-label">Akademik</div>
    <a href="{{ route('jadwal-pelajaran.index') }}"
       class="nav-link-item {{ request()->routeIs('jadwal-pelajaran.*') ? 'active' : '' }}">
        <i class="bi bi-calendar3"></i> Jadwal Pelajaran
    </a>
    <a href="{{ route('absensi-guru.admin') }}"
       class="nav-link-item {{ request()->routeIs('absensi-guru.*') ? 'active' : '' }}">
        <i class="bi bi-check2-square"></i> Rekap Absensi Guru
    </a>
    <a href="{{ route('absensi-murid.index') }}"
       class="nav-link-item {{ request()->routeIs('absensi-murid.*') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i> Rekap Absensi Murid
    </a>
    <a href="{{ route('izin-guru.kelola') }}"
       class="nav-link-item {{ request()->routeIs('izin-guru.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i> Izin Guru
    </a>

    <div class="sidebar-section-label">Laporan</div>
    <a href="{{ route('laporan.absensi-murid') }}"
       class="nav-link-item {{ request()->routeIs('laporan.absensi-murid') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Rekap Kelas (Murid)
    </a>
    <a href="{{ route('laporan.absensi-guru') }}"
       class="nav-link-item {{ request()->routeIs('laporan.absensi-guru') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-person"></i> Laporan Kehadiran Guru
    </a>
    <a href="{{ route('laporan.izin') }}"
       class="nav-link-item {{ request()->routeIs('laporan.izin') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i> Laporan Pengajuan Izin
    </a>

    <div class="sidebar-section-label">Sistem</div>
    <a href="{{ route('pengaturan.index') }}"
       class="nav-link-item {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengaturan Sistem
    </a>
</div>

<div class="sidebar-footer">
    <div style="font-size:0.72rem;color:rgba(255,255,255,0.45);">Masuk sebagai</div>
    <div style="font-size:0.8rem;font-weight:500;color:rgba(255,255,255,0.9);margin-top:2px;">
        {{ auth()->user()->name }} (Admin)
    </div>
</div>