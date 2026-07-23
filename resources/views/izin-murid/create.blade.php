@extends('layouts.app')

@section('title', 'Ajukan Izin')
@section('page-title', 'Ajukan Izin / Sakit Murid')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Form Pengajuan Izin / Sakit</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Isi permohonan ketidakhadiran sekolah</p>
        </div>
        <a href="{{ route('izin-murid.history') }}" class="btn btn-sm"
           style="background:#f0f2f7;color:#4a5568;border-radius:8px;font-size:0.83rem;padding:8px 16px;">
            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Izin
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Permohonan Izin Siswa</div>
                <div class="card-body">
                    <form action="{{ route('izin-murid.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Ketidakhadiran <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal"
                                       class="form-control @error('tanggal') is-invalid @enderror"
                                       value="{{ old('tanggal', date('Y-m-d')) }}">
                                <span class="text-muted" style="font-size:0.75rem;">
                                    *Batas pengajuan: Maksimal H+1 Pukul 20.00 WIB
                                </span>
                                @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Permohonan <span class="text-danger">*</span></label>
                                <select name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                    <option value="izin" {{ old('jenis') == 'izin' ? 'selected' : '' }}>Izin (Kepentingan/Acara)</option>
                                    <option value="sakit" {{ old('jenis') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                </select>
                                @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alasan Singkat / Keterangan <span class="text-danger">*</span></label>
                                <textarea name="keterangan" rows="3"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Tuliskan alasan permohonan izin secara jelas dan singkat">{{ old('keterangan') }}</textarea>
                                @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Foto Bukti (Kamera HP / Upload Surat)</label>
                                <input type="file" name="foto_bukti" class="form-control @error('foto_bukti') is-invalid @enderror" accept="image/*" capture="environment">
                                @error('foto_bukti')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <p style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">
                                    Ambil foto surat dokter/izin langsung dari kamera HP atau galeri (Format: JPG, PNG, WEBP. SVG dilarang. Max 10MB).
                                </p>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-sm"
                                        style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 24px;font-weight:500;">
                                    <i class="bi bi-send me-1"></i> Kirim Pengajuan Izin
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection