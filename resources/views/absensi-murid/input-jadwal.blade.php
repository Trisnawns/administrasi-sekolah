@extends('layouts.app')

@section('title', 'Input Absensi Murid')
@section('page-title', 'Input Absensi Murid')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('absensi-murid.hari-ini') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">
                Absensi: {{ $jadwal->mataPelajaran ? $jadwal->mataPelajaran->nama_mapel : '-' }}
            </h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">
                Kelas: {{ $jadwal->kelas ? $jadwal->kelas->nama_kelas : '-' }} | Jam: {{ substr($jadwal->jam_mulai,0,5) }} - {{ substr($jadwal->jam_selesai,0,5) }} | Tanggal: {{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}
            </p>
        </div>
    </div>

    <form action="{{ route('absensi-murid.store-jadwal', $jadwal->id) }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Presensi Murid</span>
                <span class="text-muted" style="font-size:0.78rem;font-weight:normal;">
                    *Siswa dengan pengajuan izin/sakit yang sudah disetujui otomatis terisi
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" style="font-size:0.85rem;">
                        <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                            <tr>
                                <th style="padding:12px 16px;color:#4a5568;">#</th>
                                <th style="padding:12px 16px;color:#4a5568;">NIS</th>
                                <th style="padding:12px 16px;color:#4a5568;">NAMA MURID</th>
                                <th style="padding:12px 16px;color:#4a5568;">STATUS KEHADIRAN</th>
                                <th style="padding:12px 16px;color:#4a5568;">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($murids as $murid)
                            @php
                                $dataAbsen = $absensi->get($murid->id);
                                $dataIzin  = $izinDisetujui->get($murid->id);

                                $status = null;
                                $keterangan = '';
                                $isAutoIzin = false;

                                // Prioritaskan Data Izin Disetujui terlebih dahulu
                                if ($dataIzin) {
                                    $status = $dataIzin->jenis; // 'izin' atau 'sakit'
                                    $keterangan = 'Otomatis: Disetujui (' . $dataIzin->keterangan . ')';
                                    $isAutoIzin = true;
                                } elseif ($dataAbsen) {
                                    $status = $dataAbsen->status;
                                    $keterangan = $dataAbsen->keterangan;
                                }
                            @endphp
                            <tr style="border-bottom:1px solid #f0f2f7;">
                                <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                <td style="padding:12px 16px;color:#4a5568;">{{ $murid->nis ?? '-' }}</td>
                                <td style="padding:12px 16px;">
                                    <div style="font-weight:600;color:#1a2340;">{{ $murid->nama }}</div>
                                    @if($isAutoIzin)
                                        <span class="badge bg-success" style="font-size:0.7rem;">
                                            <i class="bi bi-check-circle me-1"></i> Izin Disetujui Guru
                                        </span>
                                    @endif
                                </td>
                                <td style="padding:12px 16px;">
                                    <div class="d-flex gap-3">
                                        <label class="form-check-label text-success" style="font-size:0.83rem;">
                                            <input type="radio" name="absensi[{{ $murid->id }}][status]" value="hadir"
                                                   class="form-check-input" {{ $status === 'hadir' ? 'checked' : '' }}> Hadir
                                        </label>
                                        <label class="form-check-label text-primary" style="font-size:0.83rem;">
                                            <input type="radio" name="absensi[{{ $murid->id }}][status]" value="terlambat"
                                                   class="form-check-input" {{ $status === 'terlambat' ? 'checked' : '' }}> Terlambat
                                        </label>
                                        <label class="form-check-label text-info" style="font-size:0.83rem;">
                                            <input type="radio" name="absensi[{{ $murid->id }}][status]" value="izin"
                                                   class="form-check-input" {{ $status === 'izin' ? 'checked' : '' }}> Izin
                                        </label>
                                        <label class="form-check-label text-warning" style="font-size:0.83rem;">
                                            <input type="radio" name="absensi[{{ $murid->id }}][status]" value="sakit"
                                                   class="form-check-input" {{ $status === 'sakit' ? 'checked' : '' }}> Sakit
                                        </label>
                                        <label class="form-check-label text-danger" style="font-size:0.83rem;">
                                            <input type="radio" name="absensi[{{ $murid->id }}][status]" value="alpa"
                                                   class="form-check-input" {{ $status === 'alpa' ? 'checked' : '' }}> Alpha
                                        </label>
                                    </div>
                                </td>
                                <td style="padding:12px 16px;">
                                    <input type="text" name="absensi[{{ $murid->id }}][keterangan]"
                                           class="form-control form-control-sm" placeholder="Catatan (opsional)"
                                           value="{{ $keterangan }}">
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center" style="padding:40px;color:#8a92a6;">
                                    Belum ada murid terdaftar di kelas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($murids->count() > 0)
                <div class="p-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-sm"
                            style="background:#2c3e6b;color:white;border-radius:8px;padding:8px 24px;font-weight:500;">
                        <i class="bi bi-save me-1"></i> Simpan Absensi Mata Pelajaran
                    </button>
                </div>
                @endif
            </div>
        </div>
    </form>
@endsection