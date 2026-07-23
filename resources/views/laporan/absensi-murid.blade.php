@extends('layouts.app')

@section('title', 'Laporan Absensi Murid')
@section('page-title', 'Laporan Rekap Absensi Murid')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Laporan Rekapitulasi Absensi Murid</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Pilih kelas, bulan, dan tahun untuk melihat rekap kehadiran</p>
        </div>
        @if($kelasId && $rekapData->count() > 0)
            <a href="{{ route('laporan.absensi-murid.cetak', ['kelas_id' => $kelasId, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
               target="_blank" class="btn btn-sm"
               style="background:#276749;color:white;border-radius:8px;padding:8px 18px;font-weight:500;">
                <i class="bi bi-printer me-1"></i> Cetak Laporan (PDF)
            </a>
        @endif
    </div>

    <!-- Form Filter -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('laporan.absensi-murid') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Pilih Kelas <span class="text-danger">*</span></label>
                    <select name="kelas_id" class="form-control form-control-sm" required onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelases as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Tahun</label>
                    <select name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-sm w-100" style="background:#2c3e6b;color:white;border-radius:6px;">
                        <i class="bi bi-filter me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(!$kelasId)
        <div class="card">
            <div class="card-body text-center py-5" style="color:#8a92a6;font-size:0.88rem;">
                <i class="bi bi-file-earmark-bar-graph fs-1 d-block mb-2" style="color:#b0b8c9;"></i>
                Silakan pilih <strong>Kelas</strong> terlebih dahulu untuk menampilkan rekapitulasi laporan.
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Rekapitulasi Kelas: <strong>{{ $kelasSelected ? $kelasSelected->nama_kelas : '-' }}</strong></span>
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
                                <th style="padding:12px 16px;color:#4a5568;">NIS</th>
                                <th style="padding:12px 16px;color:#4a5568;">NAMA MURID</th>
                                <th style="padding:12px 16px;color:#276749;text-align:center;">HADIR</th>
                                <th style="padding:12px 16px;color:#3d5a99;text-align:center;">TERLAMBAT</th>
                                <th style="padding:12px 16px;color:#3d5a99;text-align:center;">IZIN</th>
                                <th style="padding:12px 16px;color:#b7791f;text-align:center;">SAKIT</th>
                                <th style="padding:12px 16px;color:#c53030;text-align:center;">ALPHA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekapData as $row)
                            <tr style="border-bottom:1px solid #f0f2f7;">
                                <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                <td style="padding:12px 16px;color:#4a5568;">{{ $row['murid']->nis ?? '-' }}</td>
                                <td style="padding:12px 16px;font-weight:600;color:#1a2340;">{{ $row['murid']->nama }}</td>
                                <td style="padding:12px 16px;text-align:center;font-weight:600;color:#276749;">{{ $row['hadir'] }}</td>
                                <td style="padding:12px 16px;text-align:center;font-weight:600;color:#3d5a99;">{{ $row['terlambat'] }}</td>
                                <td style="padding:12px 16px;text-align:center;font-weight:600;color:#3d5a99;">{{ $row['izin'] }}</td>
                                <td style="padding:12px 16px;text-align:center;font-weight:600;color:#b7791f;">{{ $row['sakit'] }}</td>
                                <td style="padding:12px 16px;text-align:center;font-weight:600;color:#c53030;">{{ $row['alpa'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center" style="padding:40px;color:#8a92a6;">
                                    Belum ada murid di kelas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection