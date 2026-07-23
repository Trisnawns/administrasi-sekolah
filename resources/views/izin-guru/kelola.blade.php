@extends('layouts.app')

@section('title', 'Persetujuan Izin Guru')
@section('page-title', 'Persetujuan Izin Guru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Kotak Masuk Permohonan Izin Guru</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Setujui atau tolak permohonan izin/cuti mengajar guru</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">GURU</th>
                            <th style="padding:12px 16px;color:#4a5568;">TANGGAL & JENIS</th>
                            <th style="padding:12px 16px;color:#4a5568;">KETERANGAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">BUKTI</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS & AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($izins as $izin)
                        @php
                            $labelJenis = [
                                'izin'       => 'Izin Kepentingan',
                                'sakit'      => 'Sakit',
                                'cuti'       => 'Cuti',
                                'tugas_luar' => 'Tugas Luar / Dinas',
                            ];
                        @endphp
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:600;color:#1a2340;">{{ $izin->guru ? $izin->guru->nama : '-' }}</div>
                                <div style="font-size:0.75rem;color:#8a92a6;">NIP: {{ $izin->guru ? $izin->guru->nip ?? '-' : '-' }}</div>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:500;">
                                    {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->isoFormat('D MMM Y') }} -
                                    {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->isoFormat('D MMM Y') }}
                                </div>
                                <span class="badge bg-secondary" style="font-size:0.7rem;">
                                    {{ strtoupper($labelJenis[$izin->jenis] ?? $izin->jenis) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $izin->keterangan }}</td>
                            <td style="padding:12px 16px;">
                                @if($izin->foto_bukti)
                                    <a href="{{ asset('storage/' . $izin->foto_bukti) }}" target="_blank" class="btn btn-sm btn-light border" style="font-size:0.75rem;">
                                        <i class="bi bi-file-image me-1"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted" style="font-size:0.78rem;">-</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                @if($izin->status === 'pending')
                                    <div class="d-flex gap-1">
                                        <form action="{{ route('izin-guru.proses', $izin->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="btn btn-sm btn-success" style="font-size:0.75rem;padding:4px 10px;">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('izin-guru.proses', $izin->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="btn btn-sm btn-danger" style="font-size:0.75rem;padding:4px 10px;">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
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
                                Belum ada pengajuan izin guru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
