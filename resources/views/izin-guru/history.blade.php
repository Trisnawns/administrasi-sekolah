@extends('layouts.app')

@section('title', 'Riwayat Izin Guru')
@section('page-title', 'Riwayat Izin Mengajar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Riwayat Pengajuan Izin Saya</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Daftar status pengajuan izin / cuti mengajar</p>
        </div>
        <a href="{{ route('izin-guru.create') }}" class="btn btn-sm"
           style="background:#2c3e6b;color:white;border-radius:8px;font-size:0.83rem;padding:8px 16px;font-weight:500;">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Izin Baru
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">TANGGAL</th>
                            <th style="padding:12px 16px;color:#4a5568;">JENIS</th>
                            <th style="padding:12px 16px;color:#4a5568;">KETERANGAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS</th>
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
                            <td style="padding:12px 16px;font-weight:600;color:#1a2340;">
                                {{ \Carbon\Carbon::parse($izin->tanggal_mulai)->isoFormat('D MMM Y') }}
                                s/d
                                {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->isoFormat('D MMM Y') }}
                            </td>
                            <td style="padding:12px 16px;">
                                <span class="badge bg-secondary" style="font-size:0.7rem;">
                                    {{ strtoupper($labelJenis[$izin->jenis] ?? $izin->jenis) }}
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
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="padding:40px;color:#8a92a6;">
                                Belum ada riwayat pengajuan izin mengajar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
