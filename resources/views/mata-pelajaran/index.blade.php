@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Daftar Mata Pelajaran</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Kelola kurikulum dan mata pelajaran</p>
        </div>
        <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-sm"
           style="background:#2c3e6b;color:white;border-radius:8px;font-size:0.83rem;padding:8px 16px;font-weight:500;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">#</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">KODE MAPEL</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">NAMA MATA PELAJARAN</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">STATUS</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapels as $mapel)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">
                                {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $loop->iteration }}
                            </td>
                            <td style="padding:12px 16px;">
                                <span style="background:#eef2ff;color:#3d5a99;padding:3px 10px;border-radius:6px;font-size:0.78rem;font-weight:600;font-family:monospace;">
                                    {{ $mapel->kode_mapel }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;font-weight:600;color:#1a2340;">
                                {{ $mapel->nama_mapel }}
                            </td>
                            <td style="padding:12px 16px;">
                                @if($mapel->status === 'aktif')
                                    <span style="background:#f0faf4;color:#276749;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Aktif</span>
                                @else
                                    <span style="background:#fff5f5;color:#c53030;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('mata-pelajaran.show', $mapel) }}"
                                       class="btn btn-sm"
                                       style="background:#f0f2f7;color:#4a5568;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('mata-pelajaran.edit', $mapel) }}"
                                       class="btn btn-sm"
                                       style="background:#eef2ff;color:#3d5a99;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('mata-pelajaran.destroy', $mapel) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
                            <td colspan="5" class="text-center" style="padding:40px;color:#8a92a6;font-size:0.85rem;">
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($mapels->hasPages())
            <div style="padding:12px 16px;border-top:1px solid #f0f2f7;">
                {{ $mapels->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection