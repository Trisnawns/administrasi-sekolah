@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Pengaturan Profil')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Pengaturan Profil & Keamanan</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Kelola informasi akun, foto profil, dan kata sandi kamu</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Kartu Foto & Peran -->
        <div class="col-md-4">
            <div class="card text-center mb-3">
                <div class="card-body py-4">
                    @php
                        $user = auth()->user();
                        $foto = null;
                        if ($user->guru) { $foto = $user->guru->foto; }
                        elseif ($user->murid) { $foto = $user->murid->foto; }
                    @endphp

                    <div style="width:90px;height:90px;border-radius:50%;background:#eef2ff;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;overflow:hidden;border:3px solid #fff;box-shadow:0 2px 10px rgba(0,0,0,0.08);">
                        @if($foto)
                            <img src="{{ asset('storage/' . $foto) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:2rem;font-weight:700;color:#3d5a99;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div style="font-size:1rem;font-weight:700;color:#1a2340;">{{ $user->name }}</div>
                    <div style="font-size:0.8rem;color:#8a92a6;margin-top:2px;">{{ $user->email }}</div>

                    <div class="mt-3">
                        <span class="badge bg-light text-primary border" style="font-size:0.78rem;">
                            Role: {{ strtoupper(auth()->user()->getRoleNames()->first() ?? 'User') }}
                        </span>
                    </div>

                    <!-- Form Ganti Foto Profil (SVG Dilarang) -->
                    <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="mt-4 pt-3 border-top text-start">
                        @csrf
                        <label class="form-label small fw-bold">Ganti Foto Profil</label>
                        <div class="input-group input-group-sm mb-2">
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/webp" required>
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                            @error('foto')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <p style="font-size:0.73rem;color:#8a92a6;margin:0;">
                            <i class="bi bi-info-circle me-1"></i> Format: JPG, JPEG, PNG, WEBP (SVG dilarang, Maks 2MB).
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Form Edit Data Diri & Ganti Password -->
        <div class="col-md-8">
            <!-- Edit Data Diri -->
            <div class="card mb-4">
                <div class="card-header">Informasi Data Diri</div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-sm" style="background:#2c3e6b;color:white;">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan Data Diri
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ganti Kata Sandi -->
            <div class="card">
                <div class="card-header">Ganti Kata Sandi (Password)</div>
                <div class="card-body">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control form-control-sm @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kata Sandi Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-sm" style="background:#2c3e6b;color:white;">
                                <i class="bi bi-key me-1"></i> Update Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
