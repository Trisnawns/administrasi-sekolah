@extends('layouts.app')

@section('title', 'Tambah Murid')
@section('page-title', 'Tambah Murid')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('murid.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Tambah Murid Baru</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Isi data murid secara lengkap</p>
        </div>
    </div>

    <form action="{{ route('murid.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <!-- Informasi Siswa -->
                <div class="card">
                    <div class="card-header">Informasi Siswa</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama') }}" placeholder="Nama siswa">
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis"
                                       class="form-control @error('nis') is-invalid @enderror"
                                       value="{{ old('nis') }}" placeholder="Nomor Induk Siswa">
                                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select name="kelas_id" class="form-control @error('kelas_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelases as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir"
                                       class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                       value="{{ old('tanggal_lahir') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tahun Masuk</label>
                                <input type="text" name="tahun_masuk"
                                       class="form-control"
                                       value="{{ old('tahun_masuk', date('Y')) }}" placeholder="Contoh: 2023">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon Siswa</label>
                                <input type="text" name="no_telp"
                                       class="form-control"
                                       value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Orang Tua / Wali -->
                <div class="card mt-3">
                    <div class="card-header">Data Orang Tua / Wali</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" name="nama_wali"
                                       class="form-control"
                                       value="{{ old('nama_wali') }}" placeholder="Nama ayah/ibu/wali">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">No. Telepon Wali</label>
                                <input type="text" name="no_telp_wali"
                                       class="form-control"
                                       value="{{ old('no_telp_wali') }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Akun Login -->
                <div class="card mt-3">
                    <div class="card-header">Akun Login Siswa</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="murid@sekolah.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimal 6 karakter">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Foto -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Foto Profil</div>
                    <div class="card-body text-center">
                        <div id="foto-preview"
                             style="width:100px;height:100px;background:#f0f2f7;border-radius:50%;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            <i class="bi bi-person" style="font-size:2rem;color:#b0b8c9;"></i>
                        </div>
                        <label class="btn btn-sm w-100"
                               style="background:#f0f2f7;color:#4a5568;border-radius:8px;font-size:0.82rem;cursor:pointer;">
                            <i class="bi bi-upload me-1"></i> Pilih Foto
                            <input type="file" name="foto" accept="image/*" class="d-none" onchange="previewFoto(this)">
                        </label>
                        <p style="font-size:0.75rem;color:#b0b8c9;margin-top:8px;">Format: JPG, PNG. Maks 2MB</p>
                        @error('foto')<div class="text-danger" style="font-size:0.78rem;">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="col-12 mt-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sm"
                            style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 20px;font-size:0.83rem;font-weight:500;">
                        <i class="bi bi-check-lg me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('murid.index') }}" class="btn btn-sm"
                       style="background:#f0f2f7;color:#4a5568;border-radius:8px;padding:8px 20px;font-size:0.83rem;">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('foto-preview').innerHTML =
                `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush