@extends('layouts.app')

@section('title', 'Laporan Kehadiran Guru')
@section('page-title', 'Laporan Rekapitulasi Kehadiran Guru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Laporan Rekapitulasi Kehadiran Guru</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Rekapitulasi total sesi presensi guru per bulan</p>
        </div>
        @if(isset($rekapData) && $rekapData->count() > 0)
            <a href="{{ route('laporan.absensi-guru.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               target="_blank" class="btn btn-sm btn-navy"
               style="padding:8px 18px;font-weight:500;">
                <i class="bi bi-printer me-1"></i> Cetak Laporan (PDF / Print)
            </a>
        @endif
    </div>

    <!-- Form Filter Bulan & Tahun -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('laporan.absensi-guru') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Bulan</label>
                    <select name="bulan" class="form-control form-control-sm" onchange="this.form.submit()">
                        @foreach([
                            '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                            '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                            '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                        ] as $num => $name)
                            <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Tahun</label>
                    <select name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-4 align-self-end">
                    <button type="submit" class="btn btn-sm btn-navy w-100">
                        <i class="bi bi-filter me-1"></i> Tampilkan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Rekapitulasi Kehadiran Seluruh Guru</span>
            <span class="badge bg-light text-dark border">
                Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->isoFormat('MMMM Y') }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.85rem;">
                    <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                        <tr>
                            <th style="padding:12px 16px;color:#4a5568;">#</th>
                            <th style="padding:12px 16px;color:#4a5568;">NIP</th>
                            <th style="padding:12px 16px;color:#4a5568;">NAMA GURU</th>
                            <th style="padding:12px 16px;color:#276749;text-align:center;">HADIR (SESI)</th>
                            <th style="padding:12px 16px;color:#3d5a99;text-align:center;">IZIN</th>
                            <th style="padding:12px 16px;color:#b7791f;text-align:center;">SAKIT</th>
                            <th style="padding:12px 16px;color:#00838f;text-align:center;">CUTI</th>
                            <th style="padding:12px 16px;color:#455a64;text-align:center;">TUGAS LUAR</th>
                            <th style="padding:12px 16px;color:#c53030;text-align:center;">ALPA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapData as $row)
                        <tr style="border-bottom:1px solid #f0f2f7;">
                            <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                            <td style="padding:12px 16px;color:#4a5568;">{{ $row['guru']->nip ?? '-' }}</td>
                            <td style="padding:12px 16px;font-weight:600;color:#1a2340;">{{ $row['guru']->nama }}</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#276749;">{{ $row['hadir'] }} Sesi</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#3d5a99;">{{ $row['izin'] }}</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#b7791f;">{{ $row['sakit'] }}</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#00838f;">{{ $row['cuti'] }}</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#455a64;">{{ $row['tugas_luar'] }}</td>
                            <td style="padding:12px 16px;text-align:center;font-weight:600;color:#c53030;">{{ $row['alpa'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted" style="font-size:0.83rem;">
                                Belum ada data guru aktif.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
