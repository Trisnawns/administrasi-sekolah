@extends('layouts.app')

@section('title', 'Persetujuan Izin Murid')
@section('page-title', 'Persetujuan Izin Murid')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Kotak Masuk Izin Murid Sesuai Mapel Mengajar</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Setujui permohonan izin murid khusus untuk jam & mata pelajaran yang Anda ajar</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">MURID / KELAS</th>
                            <th style="padding:12px 16px;color:#4a5568;">MATA PELAJARAN & JAM</th>
                            <th style="padding:12px 16px;color:#4a5568;">ALASAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">BUKTI</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS & AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($izins as $izin)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:600;color:#1a2340;">{{ $izin->murid ? $izin->murid->nama : '-' }}</div>
                                <div style="font-size:0.75rem;color:#8a92a6;">
                                    Kelas: {{ $izin->murid && $izin->murid->kelas ? $izin->murid->kelas->nama_kelas : '-' }}
                                </div>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:600;color:#3d5a99;">
                                    {{ $izin->jadwal && $izin->jadwal->mataPelajaran ? $izin->jadwal->mataPelajaran->nama_mapel : 'Izin Harian' }}
                                </div>
                                <div style="font-size:0.75rem;color:#4a5568;">
                                    Tgl: {{ \Carbon\Carbon::parse($izin->tanggal)->isoFormat('D MMM Y') }}
                                    @if($izin->jadwal)
                                        ({{ substr($izin->jadwal->jam_mulai,0,5) }} - {{ substr($izin->jadwal->jam_selesai,0,5) }})
                                    @endif
                                </div>
                                <span class="badge {{ $izin->jenis === 'sakit' ? 'bg-warning text-dark' : 'bg-info text-dark' }}" style="font-size:0.68rem;margin-top:2px;">
                                    {{ strtoupper($izin->jenis) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $izin->keterangan }}</td>
                            <td style="padding:12px 16px;">
                                @if($izin->foto_bukti)
                                    <a href="{{ asset('storage/' . $izin->foto_bukti) }}" target="_blank" class="btn btn-sm btn-light border" style="font-size:0.75rem;">
                                        <i class="bi bi-file-image me-1"></i> Foto
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:0.78rem;">-</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                @if($izin->status === 'pending')
                                    <a href="{{ route('izin-murid.review', $izin->id) }}" class="btn btn-sm" style="background:#2c3e6b;color:white;font-size:0.75rem;border-radius:6px;padding:5px 14px;">
                                        <i class="bi bi-clipboard-check me-1"></i> Review Izin
                                    </a>
                                @elseif($izin->status === 'disetujui')
                                    <span style="background:#f0faf4;color:#276749;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Disetujui</span>
                                @else
                                    <span style="background:#fff5f5;color:#c53030;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding:40px;color:#8a92a6;">
                                Belum ada permohonan izin murid untuk jadwal pelajaran Anda.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection