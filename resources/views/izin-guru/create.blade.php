@extends('layouts.app')

@section('title', 'Ajukan Izin Guru')
@section('page-title', 'Ajukan Izin / Cuti Mengajar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Form Pengajuan Izin / Cuti</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Permohonan izin mengajar ke Admin Sekolah</p>
        </div>
        <a href="{{ route('izin-guru.history') }}" class="btn btn-sm"
           style="background:#f0f2f7;color:#4a5568;border-radius:8px;font-size:0.83rem;padding:8px 16px;">
            <i class="bi bi-clock-history me-1"></i> Riwayat Izin Saya
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Permohonan Izin Guru</div>
                <div class="card-body">
                    <form action="{{ route('izin-guru.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_mulai"
                                       class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                       value="{{ old('tanggal_mulai', date('Y-m-d')) }}">
                                @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_selesai"
                                       class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                       value="{{ old('tanggal_selesai', date('Y-m-d')) }}">
                                @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Permohonan <span class="text-danger">*</span></label>
                                <select name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                    <option value="izin" {{ old('jenis') == 'izin' ? 'selected' : '' }}>Izin Kepentingan</option>
                                    <option value="sakit" {{ old('jenis') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                    <option value="cuti" {{ old('jenis') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option value="tugas_luar" {{ old('jenis') == 'tugas_luar' ? 'selected' : '' }}>Tugas Luar / Dinas</option>
                                </select>
                                @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alasan / Keterangan <span class="text-danger">*</span></label>
                                <textarea name="keterangan" rows="3"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Tuliskan keterangan izin secara rinci">{{ old('keterangan') }}</textarea>
                                @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Lampiran Surat / Bukti (Opsional)</label>
                                <input type="file" name="foto_bukti" class="form-control @error('foto_bukti') is-invalid @enderror" accept="image/*">
                                @error('foto_bukti')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <p style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">Surat Tugas / Surat Dokter (JPG, PNG, WEBP. SVG dilarang. Max 10MB)</p>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-sm"
                                        style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 24px;font-weight:500;">
                                    <i class="bi bi-send me-1"></i> Kirim Pengajuan Cuti / Izin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
