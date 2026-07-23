@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Jadwal Pelajaran Harian</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Sistem jadwal terstruktur per hari (06:45 - 15:15 WIB)</p>
        </div>
        <a href="{{ route('jadwal-pelajaran.create') }}" class="btn btn-sm"
           style="background:#2c3e6b;color:white;border-radius:8px;font-size:0.83rem;padding:8px 16px;font-weight:500;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal Baru
        </a>
    </div>

    <!-- Filter Kelas & Info Jam -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-md-6">
                    <form action="{{ route('jadwal-pelajaran.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="hari" value="{{ $activeHari }}">
                        <span style="font-size:0.85rem;font-weight:500;color:#4a5568;white-space:nowrap;">Filter Kelas:</span>
                        <select name="kelas_id" class="form-control form-control-sm" onchange="this.form.submit()" style="max-width:220px;">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($kelases as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @if(request('kelas_id'))
                            <a href="{{ route('jadwal-pelajaran.index', ['hari' => $activeHari]) }}" class="btn btn-sm text-secondary" style="font-size:0.8rem;">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
                <div class="col-md-6 text-md-end">
                    <div style="font-size:0.75rem;color:#8a92a6;">
                        <span class="badge bg-light text-dark border me-1">Istirahat I: 09.45 - 10.15</span>
                        <span class="badge bg-light text-dark border">Istirahat II: 11.45 - 12.15</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Hari Navigation -->
    <ul class="nav nav-tabs mb-3 border-bottom-0" style="gap:6px;">
        @foreach($hariList as $h)
            @php
                $countHari = isset($jadwalsGrouped[$h]) ? $jadwalsGrouped[$h]->count() : 0;
            @endphp
            <li class="nav-item">
                <a class="nav-link px-3 py-2 text-decoration-none fw-semibold {{ $activeHari == $h ? 'active-day-tab' : 'inactive-day-tab' }}"
                   href="{{ route('jadwal-pelajaran.index', ['hari' => $h, 'kelas_id' => request('kelas_id')]) }}"
                   style="border-radius:8px;font-size:0.85rem;transition:all 0.15s ease;">
                    {{ $h }}
                    @if($countHari > 0)
                        <span class="badge rounded-pill ms-1 {{ $activeHari == $h ? 'bg-white text-primary' : 'bg-secondary text-white' }}" style="font-size:0.68rem;">
                            {{ $countHari }}
                        </span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    @push('styles')
    <style>
        .active-day-tab {
            background: #2c3e6b !important;
            color: #ffffff !important;
            border: 1px solid #2c3e6b !important;
        }
        .inactive-day-tab {
            background: #ffffff !important;
            color: #4a5568 !important;
            border: 1px solid #e8eaf0 !important;
        }
        .inactive-day-tab:hover {
            background: #f8fafc !important;
            color: #1a2340 !important;
        }
    </style>
    @endpush

    <!-- Tabel Jadwal Hari Aktif -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Jadwal Pelajaran Hari {{ $activeHari }}</span>
            <span class="text-muted small fw-normal">Jam Operasional: 06:45 - 15:15 WIB</span>
        </div>
        <div class="card-body p-0">
            @php
                $jadwalsHari = isset($jadwalsGrouped[$activeHari]) ? $jadwalsGrouped[$activeHari] : collect();
            @endphp

            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:60px;">#</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:150px;">JAM PELAJARAN</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">KELAS</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">MATA PELAJARAN</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">GURU PENGAJAR</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">RUANGAN</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:100px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $counter = 1; @endphp
                        @forelse($jadwalsHari as $j)
                            @php
                                $isNonaktif = $j->mataPelajaran && $j->mataPelajaran->status === 'nonaktif';
                            @endphp

                            <!-- Baris Istirahat I jika jam melewati 09:45 -->
                            @if($loop->first && substr($j->jam_mulai,0,5) >= '10:15')
                                <tr style="background:#fffbeb;border-bottom:1px solid #fef3c7;">
                                    <td colspan="2" style="padding:8px 16px;font-weight:600;color:#b7791f;font-size:0.78rem;">
                                        <i class="bi bi-cup-hot me-1"></i> ISTIRAHAT I
                                    </td>
                                    <td colspan="5" style="padding:8px 16px;color:#b7791f;font-size:0.78rem;font-weight:500;">
                                        09:45 - 10:15 WIB (30 Menit)
                                    </td>
                                </tr>
                            @endif

                            <tr style="border-bottom:1px solid #f0f2f7; {{ $isNonaktif ? 'background:#fff5f5;' : '' }}">
                                <td style="padding:12px 16px;color:#8a92a6;">{{ $counter++ }}</td>
                                <td style="padding:12px 16px;">
                                    <span class="badge bg-light text-dark border" style="font-size:0.78rem;font-weight:600;">
                                        {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;">
                                    <span style="background:#eef2ff;color:#3d5a99;padding:4px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;">
                                        {{ $j->kelas ? $j->kelas->nama_kelas : '-' }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;font-weight:600;color:#1a2340;">
                                    {{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '-' }}
                                    @if($isNonaktif)
                                        <span class="badge bg-danger ms-1" style="font-size:0.68rem;">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="padding:12px 16px;color:#4a5568;">
                                    {{ $j->guru ? $j->guru->nama : '-' }}
                                </td>
                                <td style="padding:12px 16px;color:#8a92a6;">
                                    <span class="badge bg-outline-secondary border text-secondary" style="font-size:0.75rem;">
                                        {{ $j->ruangan ?? 'R. Kelas' }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;">
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('jadwal-pelajaran.edit', $j) }}"
                                           class="btn btn-sm"
                                           style="background:#eef2ff;color:#3d5a99;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('jadwal-pelajaran.destroy', $j) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm"
                                                    style="background:#fff5f5;color:#c53030;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted" style="font-size:0.85rem;">
                                    Belum ada jadwal pelajaran untuk hari <strong>{{ $activeHari }}</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection