@extends('layouts.app')

@section('title', 'Laporan Izin')
@section('page-title', 'Laporan Rekapitulasi Izin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Laporan Rekapitulasi Pengajuan Izin</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Daftar permohonan izin & sakit murid/guru</p>
        </div>
        <a href="{{ route('laporan.izin.cetak', ['kategori' => $kategori, 'status' => $status]) }}"
           target="_blank" class="btn btn-sm"
           style="background:#276749;color:white;border-radius:8px;padding:8px 18px;font-weight:500;">
            <i class="bi bi-printer me-1"></i> Cetak Laporan Izin (PDF)
        </a>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('laporan.izin') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Kategori Izin</label>
                    <select name="kategori" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="murid" {{ $kategori == 'murid' ? 'selected' : '' }}>Izin Murid / Siswa</option>
                        <option value="guru" {{ $kategori == 'guru' ? 'selected' : '' }}>Izin Guru / Pengajar</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Status Persetujuan</label>
                    <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>-- Semua Status --</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending / Menunggu</option>
                        <option value="disetujui" {{ $status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-4 align-self-end">
                    <button type="submit" class="btn btn-sm w-100" style="background:#2c3e6b;color:white;border-radius:6px;">
                        <i class="bi bi-filter me-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Pengajuan Izin ({{ ucfirst($kategori) }})</span>
            <span class="badge bg-light text-dark border">Total: {{ $dataIzin->total() }} Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">NAMA ({{ strtoupper($kategori) }})</th>
                            <th style="padding:12px 16px;color:#4a5568;">TANGGAL & JENIS</th>
                            <th style="padding:12px 16px;color:#4a5568;">ALASAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataIzin as $row)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:600;color:#1a2340;">
                                    {{ $kategori == 'murid' ? ($row->murid->nama ?? '-') : ($row->guru->nama ?? '-') }}
                                </div>
                                <div style="font-size:0.75rem;color:#8a92a6;">
                                    {{ $kategori == 'murid' ? ('Kelas: ' . ($row->murid->kelas->nama_kelas ?? '-')) : ('NIP: ' . ($row->guru->nip ?? '-')) }}
                                </div>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:500;">
                                    @if($kategori == 'guru')
                                        {{ \Carbon\Carbon::parse($row->tanggal_mulai)->isoFormat('D MMM Y') }} s/d {{ \Carbon\Carbon::parse($row->tanggal_selesai)->isoFormat('D MMM Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($row->tanggal)->isoFormat('D MMMM Y') }}
                                    @endif
                                </div>
                                <span class="badge bg-secondary" style="font-size:0.7rem;">
                                    {{ strtoupper(str_replace('_', ' ', $row->jenis)) }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $row->keterangan }}</td>
                            <td style="padding:12px 16px;">
                                @if($row->status === 'disetujui')
                                    <span style="background:#f0faf4;color:#276749;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Disetujui</span>
                                @elseif($row->status === 'ditolak')
                                    <span style="background:#fff5f5;color:#c53030;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Ditolak</span>
                                @else
                                    <span style="background:#fffbeb;color:#b7791f;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center" style="padding:40px;color:#8a92a6;">
                                Belum ada data pengajuan izin.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($dataIzin->hasPages())
                <div class="p-3 border-top">
                    {{ $dataIzin->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection