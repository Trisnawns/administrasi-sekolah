@extends('layouts.app')

@section('title', 'Tambah Jadwal Pelajaran')
@section('page-title', 'Tambah Jadwal')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('jadwal-pelajaran.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Tambah Jadwal Pelajaran Baru</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Tentukan kelas, mata pelajaran, guru, hari, dan slot jam pelajaran</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">Form Input Jadwal Pelajaran</div>
                <div class="card-body">
                    <form action="{{ route('jadwal-pelajaran.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Hari Pelajaran <span class="text-danger">*</span></label>
                                <select name="hari" class="form-control @error('hari') is-invalid @enderror">
                                    <option value="">-- Pilih Hari (Senin - Jumat) --</option>
                                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                                        <option value="{{ $hari }}" {{ old('hari', request('hari')) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                    @endforeach
                                </select>
                                @error('hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Preset Slot Jam Sekolah <span class="text-primary">*</span></label>
                                <select id="preset_slot" class="form-control" onchange="applyPresetSlot(this.value)">
                                    <option value="">-- Pilih Slot Jam (Otomatis) --</option>
                                    <option value="06:45-08:15">Jam Ke-1 (06:45 - 08:15 WIB)</option>
                                    <option value="08:15-09:45">Jam Ke-2 (08:15 - 09:45 WIB)</option>
                                    <option value="disabled_1" disabled>--- Istirahat I (09:45 - 10:15 WIB) ---</option>
                                    <option value="10:15-11:45">Jam Ke-3 (10:15 - 11:45 WIB)</option>
                                    <option value="disabled_2" disabled>--- Istirahat II (11:45 - 12:15 WIB) ---</option>
                                    <option value="12:15-13:45">Jam Ke-4 (12:15 - 13:45 WIB)</option>
                                    <option value="13:45-15:15">Jam Ke-5 (13:45 - 15:15 WIB)</option>
                                    <option value="custom">Kustom (Isi Jam Manual)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_mulai" id="jam_mulai"
                                       class="form-control @error('jam_mulai') is-invalid @enderror"
                                       value="{{ old('jam_mulai') }}">
                                @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_selesai" id="jam_selesai"
                                       class="form-control @error('jam_selesai') is-invalid @enderror"
                                       value="{{ old('jam_selesai') }}">
                                @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Ruangan Kelas</label>
                                <input type="text" name="ruangan"
                                       class="form-control"
                                       value="{{ old('ruangan') }}" placeholder="Contoh: R.8 / Lab Komputer">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select name="kelas_id" class="form-control @error('kelas_id') is-invalid @enderror">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelases as $k)
                                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select name="mata_pelajaran_id" class="form-control @error('mata_pelajaran_id') is-invalid @enderror">
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($mapels as $m)
                                        <option value="{{ $m->id }}" {{ old('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>
                                            [{{ $m->kode_mapel }}] {{ $m->nama_mapel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mata_pelajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Guru Pengajar <span class="text-danger">*</span></label>
                                <select name="guru_id" class="form-control @error('guru_id') is-invalid @enderror">
                                    <option value="">-- Pilih Guru Pengajar --</option>
                                    @foreach($gurus as $g)
                                        <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                                            {{ $g->nama }} (NIP: {{ $g->nip ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-sm"
                                            style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 20px;font-size:0.83rem;font-weight:500;">
                                        <i class="bi bi-check-lg me-1"></i> Simpan Jadwal
                                    </button>
                                    <a href="{{ route('jadwal-pelajaran.index') }}" class="btn btn-sm"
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

@push('scripts')
<script>
function applyPresetSlot(val) {
    if (!val || val === 'custom') return;
    let parts = val.split('-');
    if (parts.length === 2) {
        document.getElementById('jam_mulai').value = parts[0];
        document.getElementById('jam_selesai').value = parts[1];
    }
}
</script>
@endpush