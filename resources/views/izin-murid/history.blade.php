@extends('layouts.app')

@section('title', 'Riwayat Izin')
@section('page-title', 'Riwayat Izin Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Riwayat Pengajuan Izin Per Mata Pelajaran</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Status persetujuan permohonan izin dari setiap Guru Mata Pelajaran</p>
        </div>
        <a href="{{ route('izin-murid.create') }}" class="btn btn-sm"
           style="background:#2c3e6b;color:white;border-radius:8px;font-size:0.83rem;padding:8px 16px;font-weight:500;">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Izin Baru
        </a>
    </div>

    <!-- Indicator Progress Hari Ini -->
    <div class="card mb-4">
        <div class="card-body py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;background:#eef2ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#3d5a99;">
                    <i class="bi bi-pie-chart fs-5"></i>
                </div>
                <div>
                    <div style="font-size:0.85rem;font-weight:600;color:#1a2340;">Progress Izin Hari Ini</div>
                    <div style="font-size:0.78rem;color:#8a92a6;">
                        Status per Mapel: <strong>{{ $disetujuiCount }}/{{ $totalMapelHariIni > 0 ? $totalMapelHariIni : 1 }} Mapel Disetujui</strong>
                    </div>
                </div>
            </div>
            <span class="badge {{ $disetujuiCount > 0 ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:0.78rem;">
                {{ $disetujuiCount }}/{{ $totalMapelHariIni > 0 ? $totalMapelHariIni : 1 }} Disetujui
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">TANGGAL & MATA PELAJARAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">JENIS</th>
                            <th style="padding:12px 16px;color:#4a5568;">ALASAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS GURU MAPEL</th>
                            <th style="padding:12px 16px;color:#4a5568;">CATATAN GURU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($izins as $izin)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:600;color:#1a2340;">
                                    {{ \Carbon\Carbon::parse($izin->tanggal)->isoFormat('D MMMM Y') }}
                                </div>
                                <div style="font-size:0.78rem;color:#3d5a99;margin-top:2px;">
                                    <i class="bi bi-book me-1"></i>
                                    {{ $izin->jadwal && $izin->jadwal->mataPelajaran ? $izin->jadwal->mataPelajaran->nama_mapel : 'Izin Harian' }}
                                    @if($izin->jadwal)
                                        <span class="text-muted">({{ substr($izin->jadwal->jam_mulai,0,5) }} - {{ substr($izin->jadwal->jam_selesai,0,5) }})</span>
                                    @endif
                                </div>
                                @if($izin->jadwal && $izin->jadwal->guru)
                                    <div style="font-size:0.75rem;color:#8a92a6;">Pengajar: {{ $izin->jadwal->guru->nama }}</div>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <span class="badge {{ $izin->jenis === 'sakit' ? 'bg-warning text-dark' : 'bg-info text-dark' }}">
                                    {{ strtoupper($izin->jenis) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $izin->keterangan }}</td>
                            <td style="padding:12px 16px;">
                                @if($izin->status === 'disetujui')
                                    <span style="background:#f0faf4;color:#276749;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Disetujui</span>
                                @elseif($izin->status === 'ditolak')
                                    <span style="background:#fff5f5;color:#c53030;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Ditolak</span>
                                @else
                                    <span style="background:#fffbeb;color:#b7791f;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Menunggu Diproses</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                @if($izin->catatan_guru)
                                    <span class="text-danger" style="font-size:0.8rem;font-style:italic;">
                                        <i class="bi bi-chat-left-dots me-1"></i> {{ $izin->catatan_guru }}
                                    </span>
                                @else
                                    <span class="text-muted" style="font-size:0.78rem;">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding:40px;color:#8a92a6;">
                                Belum ada riwayat pengajuan izin.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($izins->hasPages())
                <div class="p-3 border-top">
                    {{ $izins->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection