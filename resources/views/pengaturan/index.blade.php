@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem (Super Admin)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Pengaturan Sistem & Informasi Sekolah</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Kelola profil sekolah, nama kepala sekolah, serta tahun ajaran & semester aktif</p>
        </div>
    </div>

    <form action="{{ route('pengaturan.update') }}" method="POST">
        @csrf
        <div class="row g-3">
            <!-- Informasi Sekolah -->
            <div class="col-md-7">
                <div class="card mb-4">
                    <div class="card-header">Profil & Identitas Sekolah</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Sekolah <span class="text-danger">*</span></label>
                            <input type="text" name="nama_sekolah" class="form-control form-control-sm"
                                   value="{{ old('nama_sekolah', $pengaturan->nama_sekolah) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Sekolah</label>
                            <textarea name="alamat_sekolah" class="form-control form-control-sm" rows="3">{{ old('alamat_sekolah', $pengaturan->alamat_sekolah) }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">No. Telepon Sekolah</label>
                                <input type="text" name="no_telp_sekolah" class="form-control form-control-sm"
                                       value="{{ old('no_telp_sekolah', $pengaturan->no_telp_sekolah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Resmi Sekolah</label>
                                <input type="email" name="email_sekolah" class="form-control form-control-sm"
                                       value="{{ old('email_sekolah', $pengaturan->email_sekolah) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Penandatangan Surat / Laporan -->
                <div class="card">
                    <div class="card-header">Kepala Sekolah (Penandatangan Laporan & Surat)</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Kepala Sekolah</label>
                            <input type="text" name="nama_kepala_sekolah" class="form-control form-control-sm"
                                   value="{{ old('nama_kepala_sekolah', $pengaturan->nama_kepala_sekolah) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">NIP Kepala Sekolah</label>
                            <input type="text" name="nip_kepala_sekolah" class="form-control form-control-sm"
                                   value="{{ old('nip_kepala_sekolah', $pengaturan->nip_kepala_sekolah) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tahun Ajaran & Semester Aktif -->
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header">Tahun Ajaran & Semester Aktif</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tahun Ajaran Aktif <span class="text-danger">*</span></label>
                            <input type="text" name="tahun_ajaran_aktif" class="form-control form-control-sm"
                                   placeholder="Contoh: 2026/2027"
                                   value="{{ old('tahun_ajaran_aktif', $pengaturan->tahun_ajaran_aktif) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Semester Aktif <span class="text-danger">*</span></label>
                            <select name="semester_aktif" class="form-select form-select-sm" required>
                                <option value="Ganjil" {{ $pengaturan->semester_aktif === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ $pengaturan->semester_aktif === 'Genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-sm" style="background:#2c3e6b;color:white;padding:10px;font-weight:600;border-radius:8px;">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan Sistem
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
