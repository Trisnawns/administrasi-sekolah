@extends('layouts.app')

@section('title', 'Absensi Hari Ini')
@section('page-title', 'Absensi Hari Ini')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Jadwal Mengajar Hari Ini ({{ $namaHari }})</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Pilih jadwal pelajaran untuk melakukan input absensi siswa</p>
        </div>
        <span class="badge bg-light text-dark border p-2" style="font-size:0.82rem;">
            <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::parse($tanggalHariIni)->isoFormat('D MMMM Y') }}
        </span>
    </div>

    <div class="row g-3">
        @forelse($jadwals as $j)
            @php
                $isSudahAbsenMurid = in_array($j->id, $sudahAbsenJadwalIds);
                $absenGuru = isset($absenGuruPerJadwal) ? $absenGuruPerJadwal->get($j->id) : null;
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100" style="{{ $isSudahAbsenMurid ? 'border-color:#c6f6d5;background:#f0faf4;' : '' }}">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span style="font-weight:600;color:#3d5a99;font-size:0.85rem;">
                            {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB
                        </span>
                        @if($isSudahAbsenMurid)
                            <span class="badge bg-success" style="font-size:0.72rem;">Absen Murid Done</span>
                        @else
                            <span class="badge bg-warning text-dark" style="font-size:0.72rem;">Absen Murid Belum</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 style="font-size:0.95rem;font-weight:700;color:#1a2340;margin-bottom:6px;">
                            {{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '-' }}
                        </h6>
                        <div style="font-size:0.82rem;color:#4a5568;margin-bottom:4px;">
                            <i class="bi bi-building me-1" style="color:#8a92a6;"></i> Kelas:
                            <strong>{{ $j->kelas ? $j->kelas->nama_kelas : '-' }}</strong>
                        </div>
                        <div style="font-size:0.82rem;color:#4a5568;margin-bottom:8px;">
                            <i class="bi bi-geo-alt me-1" style="color:#8a92a6;"></i> Ruangan: {{ $j->ruangan ?? 'R. Kelas' }}
                        </div>

                        <!-- Status Presensi Selfie Guru -->
                        <div class="mb-3 p-2 rounded" style="background:#ffffff;border:1px solid #e2e8f0;font-size:0.78rem;">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted"><i class="bi bi-camera me-1"></i> Self-Presensi Guru:</span>
                                @if($absenGuru && $absenGuru->status === 'hadir')
                                    <span class="badge bg-success" style="font-size:0.7rem;">
                                        <i class="bi bi-check-circle me-1"></i> Hadir ({{ substr($absenGuru->jam_checkin,0,5) }})
                                    </span>
                                @else
                                    <span class="badge bg-secondary" style="font-size:0.7rem;">
                                        Belum Selfie
                                    </span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('absensi-murid.input-jadwal', $j->id) }}" class="btn btn-sm w-100"
                           style="background:{{ $isSudahAbsenMurid ? '#276749' : '#2c3e6b' }};color:white;border-radius:8px;font-size:0.82rem;font-weight:500;">
                            <i class="bi bi-check2-square me-1"></i>
                            {{ $isSudahAbsenMurid ? 'Edit Absensi Murid' : 'Input Absensi Murid' }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5" style="color:#8a92a6;font-size:0.88rem;">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2" style="color:#b0b8c9;"></i>
                        Tidak ada jadwal mengajar untuk kamu hari <strong>{{ $namaHari }}</strong> ini.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection