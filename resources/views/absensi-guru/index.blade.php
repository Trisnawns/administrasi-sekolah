@extends('layouts.app')

@section('title', 'Rekap Absensi Guru')
@section('page-title', 'Rekap Absensi Guru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Rekap & Input Absensi Guru Per Mata Pelajaran</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Kelola dan tinjau presensi selfie guru per jadwal pelajaran</p>
        </div>
    </div>

    <!-- Form Filter Tanggal -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('absensi-guru.admin') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-auto" style="font-size:0.85rem;font-weight:500;color:#4a5568;">
                    <i class="bi bi-calendar3 me-1"></i> Pilih Tanggal:
                </div>
                <div class="col-md-3">
                    <input type="date" name="tanggal" class="form-control form-control-sm"
                           value="{{ $tanggal }}" onchange="this.form.submit()">
                </div>
                <div class="col-auto ms-auto">
                    <span class="badge bg-light text-dark border px-3 py-2" style="font-size:0.8rem;">
                        Hari {{ $namaHari ?? 'Senin' }} — {{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}
                    </span>
                </div>
            </form>
        </div>
    </div>

    <form action="{{ route('absensi-guru.store-admin') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="card shadow-sm" style="border-radius:10px;overflow:hidden;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark">Daftar Presensi Guru Per Mata Pelajaran</span>
                <span class="badge bg-navy px-3 py-2" style="font-size:0.75rem;border-radius:6px;">
                    {{ $jadwals ? $jadwals->count() : 0 }} Sesi Mengajar
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="font-size:0.85rem;">
                        <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                            <tr>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:40px;">#</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:120px;">JAM</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:200px;">GURU PENGAJAR</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:200px;">MAPEL & KELAS</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:90px;text-align:center;">FOTO SELFIE</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:170px;">STATUS PRESENSI</th>
                                <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;width:120px;">CHECK-IN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $j)
                            @php
                                $dataAbsen = isset($absensi) ? $absensi->get($j->id) : null;
                                $status = $dataAbsen ? $dataAbsen->status : '';
                                $jamCheckin = $dataAbsen ? $dataAbsen->jam_checkin : '';

                                $selectClass = 'border-secondary text-secondary';
                                if ($status == 'hadir') $selectClass = 'border-success text-success fw-bold bg-success-subtle';
                                elseif ($status == 'izin') $selectClass = 'border-primary text-primary fw-bold bg-primary-subtle';
                                elseif ($status == 'sakit') $selectClass = 'border-warning text-warning-emphasis fw-bold bg-warning-subtle';
                                elseif ($status == 'cuti') $selectClass = 'border-info text-info-emphasis fw-bold bg-info-subtle';
                                elseif ($status == 'tugas_luar') $selectClass = 'border-secondary text-secondary-emphasis fw-bold bg-secondary-subtle';
                                elseif ($status == 'alpa') $selectClass = 'border-danger text-danger fw-bold bg-danger-subtle';
                            @endphp
                            <tr style="border-bottom:1px solid #f0f2f7;">
                                <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                <td style="padding:12px 16px;">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size:0.78rem;font-weight:600;">
                                        {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;font-weight:600;color:#1a2340;">
                                    {{ $j->guru ? $j->guru->nama : '-' }}
                                </td>
                                <td style="padding:12px 16px;">
                                    <div style="font-weight:600;color:#1a2340;">
                                        {{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '-' }}
                                    </div>
                                    <span style="background:#eef2ff;color:#3d5a99;padding:2px 8px;border-radius:12px;font-size:0.72rem;font-weight:600;">
                                        {{ $j->kelas ? $j->kelas->nama_kelas : '-' }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;text-align:center;">
                                    @if($dataAbsen && $dataAbsen->foto_selfie)
                                        <a href="{{ asset('storage/' . $dataAbsen->foto_selfie) }}" target="_blank" class="d-inline-block">
                                            <img src="{{ asset('storage/' . $dataAbsen->foto_selfie) }}" style="width:34px;height:34px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;" title="Klik foto selfie">
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="padding:12px 16px;">
                                    <select name="absensi[{{ $j->id }}][status]" 
                                            class="form-select form-select-sm status-select {{ $selectClass }}"
                                            style="font-size:0.82rem;border-radius:6px;cursor:pointer;"
                                            onchange="updateSelectColor(this)">
                                        <option value="" {{ $status == '' ? 'selected' : '' }}>-- Pilih Status --</option>
                                        <option value="hadir" {{ $status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" {{ $status == 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="sakit" {{ $status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="cuti" {{ $status == 'cuti' ? 'selected' : '' }}>Cuti</option>
                                        <option value="tugas_luar" {{ $status == 'tugas_luar' ? 'selected' : '' }}>Tugas Luar</option>
                                        <option value="alpa" {{ $status == 'alpa' ? 'selected' : '' }}>Alpa</option>
                                    </select>
                                </td>
                                <td style="padding:12px 16px;">
                                    <input type="time" name="absensi[{{ $j->id }}][jam_checkin]"
                                           class="form-control form-control-sm" style="width:110px;font-size:0.8rem;border-radius:6px;"
                                           value="{{ $jamCheckin ? substr($jamCheckin,0,5) : '' }}">
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted" style="font-size:0.85rem;">
                                    Tidak ada jadwal mengajar guru untuk tanggal ini ({{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}).
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(isset($jadwals) && $jadwals->count() > 0)
                <div class="p-3 border-top d-flex justify-content-end bg-light">
                    <button type="submit" class="btn btn-sm btn-navy" style="padding:8px 24px;font-weight:500;">
                        <i class="bi bi-save me-1"></i> Simpan Rekap Absensi Guru
                    </button>
                </div>
                @endif
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
function updateSelectColor(select) {
    select.className = 'form-select form-select-sm status-select fw-bold';
    let val = select.value;
    if (val === 'hadir') select.classList.add('border-success', 'text-success', 'bg-success-subtle');
    else if (val === 'izin') select.classList.add('border-primary', 'text-primary', 'bg-primary-subtle');
    else if (val === 'sakit') select.classList.add('border-warning', 'text-warning-emphasis', 'bg-warning-subtle');
    else if (val === 'cuti') select.classList.add('border-info', 'text-info-emphasis', 'bg-info-subtle');
    else if (val === 'tugas_luar') select.classList.add('border-secondary', 'text-secondary-emphasis', 'bg-secondary-subtle');
    else if (val === 'alpa') select.classList.add('border-danger', 'text-danger', 'bg-danger-subtle');
}
</script>
@endpush