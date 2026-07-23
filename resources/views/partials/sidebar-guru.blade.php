<div class="sidebar-brand">
    <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
    <div class="brand-name">Administrasi Sekolah</div>
    <div class="brand-sub">Portal Guru</div>
</div>

@php
    $guruObj = auth()->user()->guru;
    $pendingIzinCount = 0;
    if ($guruObj) {
        $kelasWaliIds = $guruObj->kelas->pluck('id')->toArray();

        $queryCount = \App\Models\IzinMurid::where('status', 'pending')
            ->where(function($q) {
                $q->whereNull('jadwal_id')
                  ->orWhereHas('jadwal.mataPelajaran', function($qMapel) {
                      $qMapel->where('status', 'aktif');
                  });
            });

        $queryCount->where(function($q) use ($guruObj, $kelasWaliIds) {
            $q->whereHas('jadwal', function($qJadwal) use ($guruObj) {
                $qJadwal->where('guru_id', $guruObj->id);
            });

            if (!empty($kelasWaliIds)) {
                $q->orWhereHas('murid', function($qMurid) use ($kelasWaliIds) {
                    $qMurid->whereIn('kelas_id', $kelasWaliIds);
                });
            }
        });

        $pendingIzinCount = $queryCount->count();
    }
@endphp

<div class="sidebar-menu-scroll">
    <div class="sidebar-section-label">Menu Utama</div>
    <a href="{{ route('dashboard.guru') }}"
       class="nav-link-item {{ request()->routeIs('dashboard.guru') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Jadwal & Absensi</div>
    <a href="{{ route('jadwal.saya') }}" 
       class="nav-link-item {{ request()->routeIs('jadwal.saya') ? 'active' : '' }}">
        <i class="bi bi-calendar3"></i> Jadwal Mengajar Saya
    </a>
    <a href="{{ route('absensi-murid.hari-ini') }}" 
       class="nav-link-item {{ request()->routeIs('absensi-murid.hari-ini') || request()->routeIs('absensi-murid.input-jadwal') ? 'active' : '' }}">
        <i class="bi bi-check2-square"></i> Absensi Hari Ini
    </a>
    <a href="{{ route('absensi-murid.index') }}" 
       class="nav-link-item {{ request()->routeIs('absensi-murid.index') ? 'active' : '' }}">
        <i class="bi bi-clipboard-check"></i> Rekap Absensi Murid
    </a>

    <div class="sidebar-section-label">Izin</div>
    <a href="{{ route('izin-murid.kelola') }}" 
       class="nav-link-item d-flex justify-content-between align-items-center {{ request()->routeIs('izin-murid.kelola') ? 'active' : '' }}">
        <div>
            <i class="bi bi-envelope-open"></i> Persetujuan Izin Murid
        </div>
        @if($pendingIzinCount > 0)
            <span class="badge bg-warning text-dark rounded-pill" style="font-size:0.7rem;">{{ $pendingIzinCount }}</span>
        @endif
    </a>
    <a href="{{ route('izin-guru.create') }}" 
       class="nav-link-item {{ request()->routeIs('izin-guru.create') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-plus"></i> Ajukan Izin Cuti
    </a>
    <a href="{{ route('izin-guru.history') }}" 
       class="nav-link-item {{ request()->routeIs('izin-guru.history') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat Izin Saya
    </a>

    <div class="sidebar-section-label">Laporan</div>
    <a href="{{ route('laporan.absensi-murid') }}"
       class="nav-link-item {{ request()->routeIs('laporan.absensi-murid') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Rekap Kelas
    </a>
</div>

<div class="sidebar-footer">
    <div style="font-size:0.72rem;color:rgba(255,255,255,0.45);">Masuk sebagai</div>
    <div style="font-size:0.8rem;font-weight:500;color:rgba(255,255,255,0.9);margin-top:2px;">
        {{ auth()->user()->name }} (Guru)
    </div>
</div>
