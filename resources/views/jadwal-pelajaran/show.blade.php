@extends('layouts.app')

@section('title', 'Detail Jadwal Pelajaran')
@section('page-title', 'Detail Jadwal')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('jadwal-pelajaran.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Detail Jadwal Pelajaran</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">
                {{ $jadwalPelajaran->kelas ? $jadwalPelajaran->kelas->nama_kelas : '-' }} — {{ $jadwalPelajaran->hari }}
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Informasi Jadwal</div>
                <div class="card-body">
                    <div style="font-size:0.85rem;">
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:160px;color:#8a92a6;">Hari</div>
                            <div style="color:#1a2340;font-weight:600;">{{ $jadwalPelajaran->hari }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:160px;color:#8a92a6;">Waktu</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ substr($jadwalPelajaran->jam_mulai,0,5) }} - {{ substr($jadwalPelajaran->jam_selesai,0,5) }} WIB
                            </div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:160px;color:#8a92a6;">Kelas</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ $jadwalPelajaran->kelas ? $jadwalPelajaran->kelas->nama_kelas : '-' }}
                            </div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:160px;color:#8a92a6;">Mata Pelajaran</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ $jadwalPelajaran->mataPelajaran ? $jadwalPelajaran->mataPelajaran->nama_mapel : '-' }}
                            </div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:160px;color:#8a92a6;">Guru Pengajar</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ $jadwalPelajaran->guru ? $jadwalPelajaran->guru->nama : '-' }}
                            </div>
                        </div>
                        <div class="d-flex py-2">
                            <div style="width:160px;color:#8a92a6;">Ruangan</div>
                            <div style="color:#1a2340;font-weight:500;">
                                {{ $jadwalPelajaran->ruangan ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('jadwal-pelajaran.edit', $jadwalPelajaran) }}" class="btn btn-sm"
                           style="background:#eef2ff;color:#3d5a99;border-radius:8px;font-size:0.82rem;padding:6px 16px;">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form action="{{ route('jadwal-pelajaran.destroy', $jadwalPelajaran) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus jadwal ini?')">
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
    </div>
@endsection