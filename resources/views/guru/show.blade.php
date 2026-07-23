@extends('layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('guru.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Detail Guru</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">{{ $guru->nama }}</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Kartu Profil -->
        <div class="col-md-4">
            <div class="card text-center mb-3">
                <div class="card-body" style="padding:28px 20px;">
                    <div style="width:80px;height:80px;border-radius:50%;background:#eef2ff;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        @if($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:1.8rem;font-weight:700;color:#3d5a99;">
                                {{ strtoupper(substr($guru->nama, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                    <div style="font-size:0.95rem;font-weight:600;color:#1a2340;">{{ $guru->nama }}</div>
                    <div style="font-size:0.78rem;color:#8a92a6;margin-top:4px;">{{ $guru->user->email }}</div>
                    <div class="mt-3">
                        @if($guru->is_admin)
                            <span style="background:#eef2ff;color:#3d5a99;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Admin</span>
                        @else
                            <span style="background:#f0f2f7;color:#4a5568;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Guru</span>
                        @endif
                        @if($guru->status === 'aktif')
                            <span style="background:#f0faf4;color:#276749;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Aktif</span>
                        @else
                            <span style="background:#fff5f5;color:#c53030;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Nonaktif</span>
                        @endif
                    </div>
                    <div class="mt-4 d-flex gap-2 justify-content-center">
                        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-sm"
                           style="background:#eef2ff;color:#3d5a99;border-radius:8px;font-size:0.82rem;padding:6px 16px;">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form action="{{ route('guru.destroy', $guru) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus data guru ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm"
                                    style="background:#fff5f5;color:#c53030;border-radius:8px;font-size:0.82rem;padding:6px 16px;">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Info & Assign Mapel -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Informasi Lengkap</div>
                <div class="card-body">
                    @php
                        $details = [
                            'NIP'           => $guru->nip ?? '-',
                            'Jenis Kelamin' => $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                            'Tanggal Lahir' => $guru->tanggal_lahir
                                               ? \Carbon\Carbon::parse($guru->tanggal_lahir)->isoFormat('D MMMM Y')
                                               : '-',
                            'No. Telepon'   => $guru->no_telp ?? '-',
                            'Email'         => $guru->user->email,
                            'Status'        => ucfirst($guru->status),
                        ];
                    @endphp
                    @foreach($details as $label => $value)
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;font-size:0.85rem;">
                            <div style="width:140px;color:#8a92a6;flex-shrink:0;">{{ $label }}</div>
                            <div style="color:#1a2340;font-weight:500;">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Card Assign Mata Pelajaran & Kelas -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Mata Pelajaran & Kelas yang Diajar</span>
                    <button class="btn btn-sm" style="background:#2c3e6b;color:white;font-size:0.78rem;border-radius:6px;" data-bs-toggle="modal" data-bs-target="#modalAssignMapel">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Penugasan Mengajar
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:0.85rem;">
                            <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                                <tr>
                                    <th style="padding:10px 16px;color:#4a5568;">#</th>
                                    <th style="padding:10px 16px;color:#4a5568;">MATA PELAJARAN</th>
                                    <th style="padding:10px 16px;color:#4a5568;">KELAS</th>
                                    <th style="padding:10px 16px;color:#4a5568;">TAHUN AJARAN</th>
                                    <th style="padding:10px 16px;color:#4a5568;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($guru->mataPelajarans as $mapel)
                                @php
                                    $kelasItem = \App\Models\Kelas::find($mapel->pivot->kelas_id);
                                @endphp
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:10px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                    <td style="padding:10px 16px;font-weight:600;color:#1a2340;">
                                        [{{ $mapel->kode_mapel }}] {{ $mapel->nama_mapel }}
                                    </td>
                                    <td style="padding:10px 16px;">
                                        <span style="background:#eef2ff;color:#3d5a99;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">
                                            {{ $kelasItem ? $kelasItem->nama_kelas : '-' }}
                                        </span>
                                    </td>
                                    <td style="padding:10px 16px;color:#4a5568;">{{ $mapel->pivot->tahun_ajaran }}</td>
                                    <td style="padding:10px 16px;">
                                        <form action="{{ route('guru.remove-mapel', [$guru->id, $mapel->id, $mapel->pivot->kelas_id]) }}" method="POST" onsubmit="return confirm('Hapus penugasan mengajar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background:#fff5f5;color:#c53030;border-radius:6px;padding:3px 8px;font-size:0.75rem;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center" style="padding:30px;color:#8a92a6;">
                                        Belum ada mata pelajaran & kelas yang ditugaskan.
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

    <!-- Modal Assign Mapel -->
    <div class="modal fade" id="modalAssignMapel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius:12px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Penugasan Mengajar</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('guru.assign-mapel', $guru) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mata_pelajaran_id" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($mapels as $m)
                                    <option value="{{ $m->id }}">[{{ $m->kode_mapel }}] {{ $m->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelases as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" value="{{ date('Y').'/'.(date('Y')+1) }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm" style="background:#2c3e6b;color:white;">Simpan Penugasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection