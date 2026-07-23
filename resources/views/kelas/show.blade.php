@extends('layouts.app')

@section('title', 'Detail Kelas')
@section('page-title', 'Detail Kelas')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('kelas.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Detail Kelas {{ $kelas->nama_kelas }}</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Tahun Ajaran {{ $kelas->tahun_ajaran }}</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Kolom Kiri: Info Kelas & Assign Mapel -->
        <div class="col-md-4">
            <!-- Info Kelas -->
            <div class="card mb-3">
                <div class="card-header">Informasi Kelas</div>
                <div class="card-body">
                    <div style="font-size:0.85rem;">
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:120px;color:#8a92a6;">Nama Kelas</div>
                            <div style="color:#1a2340;font-weight:600;">{{ $kelas->nama_kelas }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:120px;color:#8a92a6;">Tingkat</div>
                            <div style="color:#1a2340;font-weight:500;">Tingkat {{ $kelas->tingkat }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:120px;color:#8a92a6;">Tahun Ajaran</div>
                            <div style="color:#1a2340;font-weight:500;">{{ $kelas->tahun_ajaran }}</div>
                        </div>
                        <div class="d-flex py-2">
                            <div style="width:120px;color:#8a92a6;">Wali Kelas</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ $kelas->waliKelas ? $kelas->waliKelas->nama : 'Belum ditentukan' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Mata Pelajaran Kelas -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mata Pelajaran Kelas</span>
                    <button class="btn btn-sm" style="background:#2c3e6b;color:white;font-size:0.75rem;border-radius:6px;" data-bs-toggle="modal" data-bs-target="#modalAssignMapelKelas">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:0.83rem;">
                            <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                                <tr>
                                    <th style="padding:10px 14px;color:#4a5568;">#</th>
                                    <th style="padding:10px 14px;color:#4a5568;">MAPEL</th>
                                    <th style="padding:10px 14px;color:#4a5568;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignedMapels as $m)
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:10px 14px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                    <td style="padding:10px 14px;font-weight:500;color:#1a2340;">
                                        [{{ $m->kode_mapel }}] {{ $m->nama_mapel }}
                                    </td>
                                    <td style="padding:10px 14px;">
                                        <form action="{{ route('kelas.remove-mapel', [$kelas->id, $m->id]) }}" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini dari seluruh murid kelas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#fff5f5;color:#c53030;border-radius:6px;padding:2px 8px;font-size:0.75rem;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center" style="padding:24px;color:#8a92a6;font-size:0.8rem;">
                                        Belum ada mapel di-assign ke kelas ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Murid -->
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Daftar Murid</span>
                    <span style="font-size:0.78rem;color:#8a92a6;font-weight:normal;">Total: {{ $kelas->murids ? $kelas->murids->count() : 0 }} Murid</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:0.85rem;">
                            <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                                <tr>
                                    <th style="padding:10px 16px;font-size:0.75rem;color:#4a5568;">#</th>
                                    <th style="padding:10px 16px;font-size:0.75rem;color:#4a5568;">NIS</th>
                                    <th style="padding:10px 16px;font-size:0.75rem;color:#4a5568;">NAMA MURID</th>
                                    <th style="padding:10px 16px;font-size:0.75rem;color:#4a5568;">JK</th>
                                    <th style="padding:10px 16px;font-size:0.75rem;color:#4a5568;">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelas->murids as $murid)
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:10px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                    <td style="padding:10px 16px;">{{ $murid->nis ?? '-' }}</td>
                                    <td style="padding:10px 16px;font-weight:500;color:#1a2340;">{{ $murid->nama }}</td>
                                    <td style="padding:10px 16px;">{{ $murid->jenis_kelamin }}</td>
                                    <td style="padding:10px 16px;">
                                        @if($murid->status === 'aktif')
                                            <span style="background:#f0faf4;color:#276749;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Aktif</span>
                                        @else
                                            <span style="background:#fff5f5;color:#c53030;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center" style="padding:30px;color:#8a92a6;font-size:0.83rem;">
                                        Belum ada murid terdaftar di kelas ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Assign Mapel ke Kelas -->
    <div class="modal fade" id="modalAssignMapelKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Pilih Mata Pelajaran untuk Kelas Ini</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('kelas.assign-mapel', $kelas) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p style="font-size:0.8rem;color:#8a92a6;margin-bottom:12px;">
                            Centang mata pelajaran yang diikuti seluruh murid di kelas <strong>{{ $kelas->nama_kelas }}</strong>:
                        </p>
                        @php
                            $assignedIds = $assignedMapels->pluck('id')->toArray();
                        @endphp
                        <div style="max-height:240px;overflow-y:auto;">
                            @foreach($mapels as $m)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="mata_pelajaran_ids[]" value="{{ $m->id }}" id="mapel_{{ $m->id }}" {{ in_array($m->id, $assignedIds) ? 'checked' : '' }}>
                                <label class="form-check-label" for="mapel_{{ $m->id }}" style="font-size:0.85rem;color:#1a2340;">
                                    [{{ $m->kode_mapel }}] {{ $m->nama_mapel }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm" style="background:#2c3e6b;color:white;">Simpan Mapel Kelas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection