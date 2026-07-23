@extends('layouts.app')

@section('title', 'Dashboard - Super Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('guru.index') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#eef2ff;">
                            <i class="bi bi-person-badge" style="color:#3d5a99;"></i>
                        </div>
                        <div class="stat-label">Total Guru</div>
                    </div>
                    <div class="stat-value">{{ $totalGuru }}</div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">{{ $guruAktif }} guru aktif</div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('murid.index') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#f0faf4;">
                            <i class="bi bi-mortarboard" style="color:#276749;"></i>
                        </div>
                        <div class="stat-label">Total Murid</div>
                    </div>
                    <div class="stat-value">{{ $totalMurid }}</div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">{{ $muridAktif }} murid aktif</div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('kelas.index') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#fffbeb;">
                            <i class="bi bi-building" style="color:#b7791f;"></i>
                        </div>
                        <div class="stat-label">Total Kelas</div>
                    </div>
                    <div class="stat-value">{{ $totalKelas }}</div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">kelas terdaftar</div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('mata-pelajaran.index') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#fff5f5;">
                            <i class="bi bi-book" style="color:#c53030;"></i>
                        </div>
                        <div class="stat-label">Total Mapel</div>
                    </div>
                    <div class="stat-value">{{ $totalMapel }}</div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">mata pelajaran aktif</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Pintas Cepat (Quick Actions) -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Akses Pintas Cepat</span>
            <span class="text-muted small fw-normal">Pilih menu untuk pengelolaan cepat</span>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <a href="{{ route('guru.create') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#eef2ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#3d5a99;flex-shrink:0;">
                            <i class="bi bi-person-plus fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Tambah Guru</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Input data guru baru</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('murid.create') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#f0faf4;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#276749;flex-shrink:0;">
                            <i class="bi bi-person-lines-fill fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Tambah Murid</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Input data murid baru</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('jadwal-pelajaran.index') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#fffbeb;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#b7791f;flex-shrink:0;">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Jadwal Pelajaran</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Kelola jadwal kelas</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('laporan.absensi-murid') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#fff5f5;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#c53030;flex-shrink:0;">
                            <i class="bi bi-printer fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Cetak Laporan</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Rekapitulasi kehadiran</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan + Info Akun -->
    <div class="row g-3">
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header">Ringkasan Presensi & Izin Hari Ini</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:0.85rem;">
                            <tbody>
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:14px 18px;color:#8a92a6;width:220px;">Presensi Guru Hari Ini</td>
                                    <td style="padding:14px 18px;font-weight:600;color:#276749;">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-check fs-5"></i>
                                            <span>{{ $presensiGuruHariIni }} dari {{ $guruAktif }} Guru Hadir</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:14px 18px;color:#8a92a6;">Pengajuan Izin Guru Pending</td>
                                    <td style="padding:14px 18px;font-weight:600;color:#3d5a99;">
                                        <a href="{{ route('izin-guru.kelola') }}" class="text-decoration-none d-flex align-items-center gap-2">
                                            <i class="bi bi-clock-history fs-5"></i>
                                            <span>{{ $izinGuruPending }} permohonan butuh persetujuan</span>
                                        </a>
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:14px 18px;color:#8a92a6;">Pengajuan Izin Murid Pending</td>
                                    <td style="padding:14px 18px;font-weight:600;color:#b7791f;">
                                        <a href="{{ route('izin-murid.kelola') }}" class="text-decoration-none d-flex align-items-center gap-2">
                                            <i class="bi bi-envelope-open fs-5"></i>
                                            <span>{{ $izinMuridPending }} permohonan pending</span>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 18px;color:#8a92a6;">Status Sistem</td>
                                    <td style="padding:14px 18px;font-weight:600;color:#276749;">
                                        <span class="badge bg-success" style="padding:6px 12px;font-size:0.75rem;">
                                            <i class="bi bi-shield-check me-1"></i> Berjalan Normal (Asia/Jakarta WIB)
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header">Info Administrator</div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:46px;height:46px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:#3d5a99;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-size:0.88rem;font-weight:600;color:#1a2340;">
                                {{ auth()->user()->name }}
                            </div>
                            <div style="font-size:0.78rem;color:#8a92a6;">
                                {{ auth()->user()->email }}
                            </div>
                        </div>
                    </div>
                    <div style="background:#f8f9fc;border-radius:8px;padding:12px 14px;border:1px solid #e8eaf0;">
                        <div style="font-size:0.75rem;color:#8a92a6;">Role Pengguna</div>
                        <div style="font-size:0.85rem;font-weight:600;color:#3d5a99;margin-top:2px;">
                            <i class="bi bi-shield-lock me-1"></i> Super Admin
                        </div>
                    </div>
                    <div style="margin-top:10px;background:#f8f9fc;border-radius:8px;padding:12px 14px;border:1px solid #e8eaf0;">
                        <div style="font-size:0.75rem;color:#8a92a6;">Waktu Operasional</div>
                        <div style="font-size:0.85rem;font-weight:600;color:#1a2340;margin-top:2px;">
                            <i class="bi bi-clock me-1"></i> {{ now()->isoFormat('D MMMM Y (HH:mm)') }} WIB
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection