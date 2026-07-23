@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')

@section('content')
    <!-- Banner Sambutan Guru -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <h6 class="fw-bold text-dark mb-1" style="font-size:1.05rem;">
                        Selamat datang, {{ auth()->user()->name }}
                    </h6>
                    <p class="text-muted small mb-0">
                        Presensi Guru Per Mata Pelajaran — {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }} (Hari {{ $namaHari ?? 'Ini' }})
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-light text-dark border px-3 py-2" style="font-size:0.8rem;">
                        <i class="bi bi-clock me-1"></i> WIB (Asia/Jakarta)
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Presensi Selfie Per Mapel Hari Ini -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Presensi Selfie Guru Per Mata Pelajaran (Hari Ini)</span>
            <span class="badge bg-primary" style="font-size:0.75rem;">
                {{ $jadwalsHariIni ? $jadwalsHariIni->count() : 0 }} Jadwal Hari Ini
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">JAM</th>
                            <th style="padding:12px 16px;color:#4a5568;">MATA PELAJARAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">KELAS</th>
                            <th style="padding:12px 16px;color:#4a5568;">RUANGAN</th>
                            <th style="padding:12px 16px;color:#4a5568;">STATUS PRESENSI GURU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalsHariIni as $j)
                            @php
                                $absen = isset($absenGuruPerJadwal) ? $absenGuruPerJadwal->get($j->id) : null;
                            @endphp
                            <tr style="border-bottom:1px solid #f0f2f7;">
                                <td style="padding:14px 16px;">
                                    <span class="badge bg-light text-dark border" style="font-size:0.78rem;">
                                        {{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}
                                    </span>
                                </td>
                                <td style="padding:14px 16px;font-weight:600;color:#1a2340;">
                                    {{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '-' }}
                                </td>
                                <td style="padding:14px 16px;">
                                    <span style="background:#eef2ff;color:#3d5a99;padding:4px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;">
                                        {{ $j->kelas ? $j->kelas->nama_kelas : '-' }}
                                    </span>
                                </td>
                                <td style="padding:14px 16px;color:#8a92a6;">
                                    {{ $j->ruangan ?? 'R. Kelas' }}
                                </td>
                                <td style="padding:14px 16px;">
                                    @if($absen && $absen->status === 'hadir')
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success" style="padding:6px 12px;font-size:0.78rem;">
                                                <i class="bi bi-check-circle me-1"></i> Hadir (Jam {{ substr($absen->jam_checkin,0,5) }})
                                            </span>
                                            @if($absen->foto_selfie)
                                                <a href="{{ asset('storage/' . $absen->foto_selfie) }}" target="_blank" class="btn btn-sm btn-outline-secondary p-1" title="Lihat Foto Selfie">
                                                    <img src="{{ asset('storage/' . $absen->foto_selfie) }}" style="width:28px;height:28px;object-fit:cover;border-radius:4px;">
                                                </a>
                                            @endif
                                        </div>
                                    @elseif($absen && in_array($absen->status, ['sakit', 'izin', 'cuti', 'tugas_luar']))
                                        <span class="badge bg-warning text-dark" style="padding:6px 12px;font-size:0.78rem;">
                                            <i class="bi bi-file-earmark-check me-1"></i> Izin Disetujui ({{ ucfirst($absen->status) }})
                                        </span>
                                    @else
                                        <button type="button" class="btn btn-sm btn-navy"
                                                onclick="openSelfieModal({{ $j->id }}, '{{ $j->mataPelajaran ? $j->mataPelajaran->nama_mapel : '' }}', '{{ $j->kelas ? $j->kelas->nama_kelas : '' }}')">
                                            <i class="bi bi-camera me-1"></i> Presensi Selfie Mapel Ini
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted" style="font-size:0.83rem;">
                                    Tidak ada jadwal mengajar untuk hari {{ $namaHari ?? 'Ini' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-md-4">
            <a href="{{ route('jadwal.saya') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#eef2ff;">
                            <i class="bi bi-calendar3" style="color:#3d5a99;"></i>
                        </div>
                        <div class="stat-label">Total Jadwal Mengajar (Aktif)</div>
                    </div>
                    <div class="stat-value">
                        {{ $guru ? \App\Models\JadwalPelajaran::where('guru_id', $guru->id)->whereHas('mataPelajaran', function($q){ $q->where('status', 'aktif'); })->count() : 0 }}
                    </div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">Klik untuk lihat jadwal lengkap</div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="stat-icon" style="background:#f0faf4;">
                        <i class="bi bi-check-circle" style="color:#276749;"></i>
                    </div>
                    <div class="stat-label">Total Presensi Sesi Bulan Ini</div>
                </div>
                <div class="stat-value">
                    {{ $guru ? \App\Models\AbsensiGuru::where('guru_id', $guru->id)->whereMonth('tanggal', date('m'))->where('status','hadir')->count() : 0 }} Sesi
                </div>
                <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">Rekap presensi mengajar bulan ini</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <a href="{{ route('izin-murid.kelola') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="stat-icon" style="background:#fffbeb;">
                            <i class="bi bi-envelope-open" style="color:#b7791f;"></i>
                        </div>
                        <div class="stat-label">Wali Kelas & Izin Murid</div>
                    </div>
                    <div class="stat-value" style="font-size:1.1rem;font-weight:600;color:#3d5a99;">
                        {{ $guru && $guru->kelas->first() ? $guru->kelas->first()->nama_kelas : 'Bukan Wali' }}
                    </div>
                    <div style="font-size:0.75rem;color:#8a92a6;margin-top:4px;">Kelola persetujuan izin murid</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Pintas Cepat Guru -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Pintas Cepat Guru</span>
            <span class="text-muted small fw-normal">Aksi cepat navigasi guru</span>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <a href="{{ route('absensi-murid.hari-ini') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#eef2ff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#3d5a99;flex-shrink:0;">
                            <i class="bi bi-check2-square fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Absensi Murid</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Input absensi murid</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('izin-murid.kelola') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#fffbeb;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#b7791f;flex-shrink:0;">
                            <i class="bi bi-envelope-open fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Persetujuan Izin</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Review izin murid</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('izin-guru.create') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#f0faf4;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#276749;flex-shrink:0;">
                            <i class="bi bi-file-earmark-plus fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Ajukan Cuti</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Pengajuan izin guru</div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('laporan.absensi-murid') }}" class="btn btn-light border w-100 text-start p-3 card-interactive d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:#fff5f5;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#c53030;flex-shrink:0;">
                            <i class="bi bi-file-earmark-bar-graph fs-5"></i>
                        </div>
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;color:#1a2340;">Rekap Kelas</div>
                            <div style="font-size:0.72rem;color:#8a92a6;">Laporan rekapitulasi</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kamera Presensi Selfie Per Mapel -->
    <div class="modal fade" id="modalPresensiSelfie" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px;">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="modalTitlePresensi">
                        <i class="bi bi-camera me-2"></i>Presensi Selfie Guru
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="stopCamera()"></button>
                </div>
                <form action="{{ route('absensi-guru.checkin') }}" method="POST" onsubmit="return validateSelfieForm()">
                    @csrf
                    <input type="hidden" name="jadwal_id" id="modal_jadwal_id">
                    <input type="hidden" name="foto_webcam" id="foto_webcam_input">
                    <div class="modal-body text-center">
                        <div class="alert alert-info py-2 mb-3" style="font-size:0.8rem;" id="modalMapelInfo">
                            Presensi selfie untuk mata pelajaran
                        </div>

                        <div id="webcam-container" style="width:100%;height:260px;background:#1a2340;border-radius:10px;overflow:hidden;position:relative;" class="d-flex align-items-center justify-content-center">
                            <video id="webcam" autoplay playsinline style="width:100%;height:100%;object-fit:cover;"></video>
                            <canvas id="canvas" class="d-none"></canvas>
                            <img id="photo-preview" class="d-none" style="width:100%;height:100%;object-fit:cover;">
                        </div>

                        <div class="mt-3 d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="startCamera()">
                                <i class="bi bi-webcam me-1"></i> Buka Kamera
                            </button>
                            <button type="button" class="btn btn-sm btn-warning text-dark" onclick="takeSnapshot()">
                                <i class="bi bi-camera-fill me-1"></i> Ambil Foto Selfie
                            </button>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal" onclick="stopCamera()">Batal</button>
                        <button type="submit" class="btn btn-sm btn-navy" id="btnSubmitPresensi">
                            <i class="bi bi-check-circle me-1"></i> Kirim Presensi Selfie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let video = document.getElementById('webcam');
let canvas = document.getElementById('canvas');
let photoPreview = document.getElementById('photo-preview');
let fotoInput = document.getElementById('foto_webcam_input');
let stream = null;

function openSelfieModal(jadwalId, namaMapel, namaKelas) {
    document.getElementById('modal_jadwal_id').value = jadwalId;
    document.getElementById('foto_webcam_input').value = '';
    document.getElementById('modalMapelInfo').innerText = 'Presensi selfie untuk ' + namaMapel + ' (' + namaKelas + ')';
    
    let modal = new bootstrap.Modal(document.getElementById('modalPresensiSelfie'));
    modal.show();
    startCamera();
}

async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        video.srcObject = stream;
        video.classList.remove('d-none');
        photoPreview.classList.add('d-none');
    } catch (err) {
        alert('Gagal mengakses kamera: ' + err.message);
    }
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
}

function takeSnapshot() {
    if (!video.srcObject) {
        alert('Kamera belum aktif. Klik "Buka Kamera" terlebih dahulu.');
        return;
    }

    let maxWidth = 480;
    let w = video.videoWidth || 640;
    let h = video.videoHeight || 480;
    
    if (w > maxWidth) {
        h = Math.round((h * maxWidth) / w);
        w = maxWidth;
    }
    
    canvas.width = w;
    canvas.height = h;
    let context = canvas.getContext('2d');
    context.drawImage(video, 0, 0, w, h);

    let dataUrl = canvas.toDataURL('image/jpeg', 0.6);
    fotoInput.value = dataUrl;
    photoPreview.src = dataUrl;
    photoPreview.classList.remove('d-none');
    video.classList.add('d-none');
    stopCamera();
}

function validateSelfieForm() {
    let foto = document.getElementById('foto_webcam_input').value;
    if (!foto) {
        alert('Silakan klik tombol "Buka Kamera" dan "Ambil Foto Selfie" terlebih dahulu sebelum mengirim presensi!');
        return false;
    }
    return true;
}
</script>
@endpush