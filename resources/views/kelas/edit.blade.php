@extends('layouts.app')

@section('title', 'Edit Kelas')
@section('page-title', 'Edit Kelas')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('kelas.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Edit Kelas</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">{{ $kelas->nama_kelas }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Form Edit Kelas</div>
                <div class="card-body">
                    <form action="{{ route('kelas.update', $kelas) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kelas"
                                       class="form-control @error('nama_kelas') is-invalid @enderror"
                                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}">
                                @error('nama_kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select name="tingkat" class="form-control @error('tingkat') is-invalid @enderror">
                                    @foreach([10, 11, 12] as $t)
                                        <option value="{{ $t }}" {{ old('tingkat', $kelas->tingkat) == $t ? 'selected' : '' }}>
                                            Tingkat {{ $t }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                                <input type="text" name="tahun_ajaran"
                                       class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                       value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}">
                                @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Wali Kelas</label>
                                <select name="wali_kelas_id" class="form-control @error('wali_kelas_id') is-invalid @enderror">
                                    <option value="">-- Pilih Wali Kelas (Opsional) --</option>
                                    @foreach($gurus as $guru)
                                        @php
                                            $kelasWali = $guru->kelas->where('id', '!=', $kelas->id)->first();
                                        @endphp
                                        <option value="{{ $guru->id }}" 
                                                {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $guru->id ? 'selected' : '' }}
                                                {{ $kelasWali ? 'disabled' : '' }}>
                                            {{ $guru->nama }} (NIP: {{ $guru->nip ?? '-' }}) {{ $kelasWali ? '— [Sudah Wali Kelas ' . $kelasWali->nama_kelas . ']' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('wali_kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-sm"
                                            style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 20px;font-size:0.83rem;font-weight:500;">
                                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('kelas.index') }}" class="btn btn-sm"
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