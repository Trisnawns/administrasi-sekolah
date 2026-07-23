@extends('layouts.app')

@section('title', 'Review Izin Murid')
@section('page-title', 'Review Permohonan Izin')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('izin-murid.kelola') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Review Permohonan Izin Murid</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">{{ $izin->murid ? $izin->murid->nama : '-' }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header">Detail Permohonan Izin Sesuai Jam Mengajar</div>
                <div class="card-body">
                    <div style="font-size:0.88rem;">
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Nama Murid</div>
                            <div style="color:#1a2340;font-weight:600;">{{ $izin->murid ? $izin->murid->nama : '-' }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Kelas</div>
                            <div style="color:#1a2340;font-weight:500;">{{ $izin->murid && $izin->murid->kelas ? $izin->murid->kelas->nama_kelas : '-' }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Mata Pelajaran</div>
                            <div style="color:#3d5a99;font-weight:700;">
                                {{ $izin->jadwal && $izin->jadwal->mataPelajaran ? $izin->jadwal->mataPelajaran->nama_mapel : 'Izin Harian' }}
                                @if($izin->jadwal)
                                    <span class="text-dark font-weight-normal">({{ substr($izin->jadwal->jam_mulai,0,5) }} - {{ substr($izin->jadwal->jam_selesai,0,5) }})</span>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Tanggal Izin</div>
                            <div style="color:#1a2340;font-weight:600;">{{ \Carbon\Carbon::parse($izin->tanggal)->isoFormat('D MMMM Y') }}</div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Jenis Permohonan</div>
                            <div>
                                <span class="badge {{ $izin->jenis === 'sakit' ? 'bg-warning text-dark' : 'bg-info text-dark' }}">
                                    {{ strtoupper($izin->jenis) }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;">
                            <div style="width:150px;color:#8a92a6;">Alasan Siswa</div>
                            <div style="color:#4a5568;">{{ $izin->keterangan }}</div>
                        </div>
                        <div class="d-flex py-2">
                            <div style="width:150px;color:#8a92a6;">Status Saat Ini</div>
                            <div>
                                @if($izin->status === 'disetujui')
                                    <span style="background:#f0faf4;color:#276749;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Disetujui</span>
                                @elseif($izin->status === 'ditolak')
                                    <span style="background:#fff5f5;color:#c53030;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Ditolak</span>
                                @else
                                    <span style="background:#fffbeb;color:#b7791f;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Form Keputusan Review -->
                    <form action="{{ route('izin-murid.proses', $izin->id) }}" method="POST" class="mt-4 pt-3 border-top">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label font-weight-bold" style="font-size:0.85rem;">Catatan Guru Mapel (Opsional):</label>
                            <input type="text" name="catatan_guru" class="form-control form-control-sm"
                                   placeholder="Contoh: Disetujui untuk pelajaran ini / Lampiran kurang lengkap"
                                   value="{{ old('catatan_guru', $izin->catatan_guru) }}">
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" name="status" value="ditolak" class="btn btn-sm btn-danger" style="border-radius:8px;padding:8px 20px;">
                                <i class="bi bi-x-circle me-1"></i> Tolak Permohonan Mapel Ini
                            </button>
                            <button type="submit" name="status" value="disetujui" class="btn btn-sm btn-success" style="border-radius:8px;padding:8px 20px;">
                                <i class="bi bi-check-circle me-1"></i> Setujui Permohonan Mapel Ini
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lampiran Foto Bukti -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Lampiran Foto Bukti Siswa</div>
                <div class="card-body text-center">
                    @if($izin->foto_bukti)
                        <img src="{{ asset('storage/' . $izin->foto_bukti) }}" class="img-fluid rounded border mb-2" style="max-height:300px;object-fit:contain;">
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $izin->foto_bukti) }}" target="_blank" class="btn btn-sm btn-light border" style="font-size:0.8rem;">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Gambar Penuh
                            </a>
                        </div>
                    @else
                        <div class="py-5 text-muted" style="font-size:0.85rem;">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-2" style="color:#b0b8c9;"></i>
                            Siswa tidak melampirkan foto bukti.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
