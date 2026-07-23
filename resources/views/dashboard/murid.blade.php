@extends('layouts.app')

@section('title', 'Dashboard Murid')
@section('page-title', 'Dashboard Murid')

@section('content')
    @php
        $murid = auth()->user()->murid;
        $totalHadir = $murid ? \App\Models\AbsensiMurid::where('murid_id', $murid->id)->where('status', 'hadir')->count() : 0;
        $totalIzin  = $murid ? \App\Models\AbsensiMurid::where('murid_id', $murid->id)->where('status', 'izin')->count() : 0;
        $totalSakit = $murid ? \App\Models\AbsensiMurid::where('murid_id', $murid->id)->where('status', 'sakit')->count() : 0;
        $totalAlpa  = $murid ? \App\Models\AbsensiMurid::where('murid_id', $murid->id)->where('status', 'alpa')->count() : 0;

        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $namaHari = $hariMap[date('l')];

        $jadwalHariIni = $murid && $murid->kelas_id
            ? \App\Models\JadwalPelajaran::with(['mataPelajaran', 'guru'])
                ->where('kelas_id', $murid->kelas_id)
                ->where('hari', $namaHari)
                ->orderBy('jam_mulai')
                ->get()
            : collect();
    @endphp

    <!-- Greeting Banner Murid -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size:1.05rem;">
                        Selamat datang, {{ auth()->user()->name }}
                    </h6>
                    <p class="text-muted small mb-0">
                        Kelas: <span class="fw-semibold text-primary">{{ $murid && $murid->kelas ? $murid->kelas->nama_kelas : 'Belum ada kelas' }}</span>
                        | NIS: <span class="fw-semibold">{{ $murid->nis ?? '-' }}</span>
                    </p>
                </div>
                <a href="{{ route('izin-murid.create') }}" class="btn btn-sm btn-navy">
                    <i class="bi bi-file-earmark-plus me-1"></i> Ajukan Izin Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Ringkasan Absensi -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#f0faf4;">
                        <i class="bi bi-check-circle" style="color:#276749;"></i>
                    </div>
                    <div class="stat-label">Hadir</div>
                </div>
                <div class="stat-value text-success">{{ $totalHadir }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#eef2ff;">
                        <i class="bi bi-info-circle" style="color:#3d5a99;"></i>
                    </div>
                    <div class="stat-label">Izin</div>
                </div>
                <div class="stat-value text-primary">{{ $totalIzin }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#fffbeb;">
                        <i class="bi bi-exclamation-triangle" style="color:#b7791f;"></i>
                    </div>
                    <div class="stat-label">Sakit</div>
                </div>
                <div class="stat-value text-warning">{{ $totalSakit }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#fff5f5;">
                        <i class="bi bi-x-circle" style="color:#c53030;"></i>
                    </div>
                    <div class="stat-label">Alpa</div>
                </div>
                <div class="stat-value text-danger">{{ $totalAlpa }}</div>
            </div>
        </div>
    </div>

    <!-- Pintas Cepat Murid -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="{{ route('izin-murid.create') }}" class="text-decoration-none">
                <div class="card card-interactive p-3 d-flex flex-row align-items-center gap-3">
                    <div style="width:44px;height:44px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#3d5a99;flex-shrink:0;">
                        <i class="bi bi-file-earmark-plus fs-4"></i>
                    </div>
                    <div>
                        <div style="font-size:0.9rem;font-weight:600;color:#1a2340;">Form Ajukan Izin</div>
                        <div style="font-size:0.78rem;color:#8a92a6;">Buat permohonan izin/sakit baru dengan foto bukti</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('izin-murid.history') }}" class="text-decoration-none">
                <div class="card card-interactive p-3 d-flex flex-row align-items-center gap-3">
                    <div style="width:44px;height:44px;background:#f0faf4;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#276749;flex-shrink:0;">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <div style="font-size:0.9rem;font-weight:600;color:#1a2340;">Riwayat Izin Saya</div>
                        <div style="font-size:0.78rem;color:#8a92a6;">Cek progress persetujuan izin per mata pelajaran</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Widget Jadwal Pelajaran Hari Ini -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Jadwal Pelajaran Hari Ini ({{ $namaHari }})</span>
            <a href="{{ route('jadwal.saya') }}" class="btn btn-sm btn-light border" style="font-size:0.75rem;">Lihat Semua Jadwal</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">JAM</th>
                            <th style="padding:12px 16px;color:#4a5568;">MATA PELAJARAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">GURU PENGAJAR</th>
                            <th style="padding:12px 16px;color:#4a5568;">RUANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalHariIni as $j)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;">
                                <span class="badge bg-light text-dark border">
                                    {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;font-weight:600;color:#1a2340;">
                                {{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">
                                {{ $j->guru ? $j->guru->nama : '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#8a92a6;">
                                {{ $j->ruangan ?? 'R. Kelas' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted" style="font-size:0.83rem;">
                                Tidak ada jadwal pelajaran untuk hari {{ $namaHari }} ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection