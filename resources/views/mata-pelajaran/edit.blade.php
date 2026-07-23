@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page-title', 'Edit Mata Pelajaran')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('mata-pelajaran.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Edit Mata Pelajaran</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">{{ $mataPelajaran->nama_mapel }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Form Edit Mata Pelajaran</div>
                <div class="card-body">
                    <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Mapel <span class="text-danger">*</span></label>
                                <input type="text" name="kode_mapel"
                                       class="form-control @error('kode_mapel') is-invalid @enderror"
                                       value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}">
                                @error('kode_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                <input type="text" name="nama_mapel"
                                       class="form-control @error('nama_mapel') is-invalid @enderror"
                                       value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}">
                                @error('nama_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="aktif" {{ old('status', $mataPelajaran->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ old('status', $mataPelajaran->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-sm"
                                            style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 20px;font-size:0.83rem;font-weight:500;">
                                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-sm"
                                       style="background:#f0f2f7;color:#4a5568;border-radius:8px;padding:8px 20px;font-size:0.83rem;">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection