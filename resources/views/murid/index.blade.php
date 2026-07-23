@extends('layouts.app')

@section('title', 'Data Murid')
@section('page-title', 'Data Murid')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Daftar Murid</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Kelola data seluruh siswa & siswi</p>
        </div>
        <a href="{{ route('murid.create') }}" class="btn btn-sm"
           style="background:#2c3e6b;color:white;border-radius:8px;font-size:0.83rem;padding:8px 16px;font-weight:500;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Murid
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">#</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">NAMA</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">NIS</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">KELAS</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">EMAIL</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">STATUS</th>
                            <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($murids as $murid)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">
                                {{ ($murids->currentPage() - 1) * $murids->perPage() + $loop->iteration }}
                            </td>
                            <td style="padding:12px 16px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;background:#f0faf4;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:600;color:#276749;flex-shrink:0;">
                                        {{ strtoupper(substr($murid->nama, 0, 1)) }}
                                    </div>
                                    <span style="font-weight:500;color:#1a2340;">{{ $murid->nama }}</span>
                                </div>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $murid->nis ?? '-' }}</td>
                            <td style="padding:12px 16px;color:#4a5568;">
                                <span style="background:#eef2ff;color:#3d5a99;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">
                                    {{ $murid->kelas ? $murid->kelas->nama_kelas : '-' }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $murid->user->email }}</td>
                            <td style="padding:12px 16px;">
                                @if($murid->status === 'aktif')
                                    <span style="background:#f0faf4;color:#276749;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Aktif</span>
                                @else
                                    <span style="background:#fff5f5;color:#c53030;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:500;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('murid.show', $murid) }}"
                                       class="btn btn-sm"
                                       style="background:#f0f2f7;color:#4a5568;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('murid.edit', $murid) }}"
                                       class="btn btn-sm"
                                       style="background:#eef2ff;color:#3d5a99;border-radius:6px;padding:4px 10px;font-size:0.78rem;"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('murid.destroy', $murid) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data murid ini?')">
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
                            <td colspan="7" class="text-center" style="padding:40px;color:#8a92a6;font-size:0.85rem;">
                                Belum ada data murid.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($murids->hasPages())
            <div style="padding:12px 16px;border-top:1px solid #f0f2f7;">
                {{ $murids->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection