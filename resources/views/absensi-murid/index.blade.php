@extends('layouts.app')

@section('title', 'Absensi Murid')
@section('page-title', 'Absensi Murid')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Absensi Murid</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Pilih kelas & tanggal untuk mencatat kehadiran siswa</p>
        </div>
    </div>

    <!-- Filter Kelas & Tanggal -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('absensi-murid.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Pilih Kelas</label>
                    <select name="kelas_id" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelases as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:0.8rem;font-weight:500;">Pilih Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm"
                           value="{{ $tanggal }}" onchange="this.form.submit()">
                </div>

                @if($kelasId)
                <div class="col-md-4 align-self-end">
                    <span class="badge bg-light text-dark border p-2 w-100 text-center" style="font-size:0.8rem;">
                        Tanggal: {{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}
                    </span>
                </div>
                @endif
            </form>
        </div>
    </div>

    @if(!$kelasId)
        <div class="card">
            <div class="card-body text-center py-5" style="color:#8a92a6;font-size:0.88rem;">
                <i class="bi bi-building fs-1 d-block mb-2" style="color:#b0b8c9;"></i>
                Silakan pilih <strong>Kelas</strong> terlebih dahulu untuk menampilkan daftar siswa.
            </div>
        </div>
    @else
        <form action="{{ route('absensi-murid.store') }}" method="POST">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:0.85rem;">
                            <thead style="background:#f8f9fc;border-bottom:1px solid #e8eaf0;">
                                <tr>
                                    <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">#</th>
                                    <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">NIS</th>
                                    <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">NAMA MURID</th>
                                    <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">STATUS KEHADIRAN</th>
                                    <th style="padding:12px 16px;font-weight:600;color:#4a5568;font-size:0.78rem;">KETERANGAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($murids as $murid)
                                @php
                                    $dataAbsen = $absensi->get($murid->id);
                                    $status = $dataAbsen ? $dataAbsen->status : 'hadir';
                                    $keterangan = $dataAbsen ? $dataAbsen->keterangan : '';
                                @endphp
                                <tr style="border-bottom:1px solid #f0f2f7;">
                                    <td style="padding:12px 16px;color:#8a92a6;">{{ $loop->iteration }}</td>
                                    <td style="padding:12px 16px;color:#4a5568;">{{ $murid->nis ?? '-' }}</td>
                                    <td style="padding:12px 16px;font-weight:600;color:#1a2340;">{{ $murid->nama }}</td>
                                    <td style="padding:12px 16px;">
                                        <div class="d-flex align-items-center gap-3 text-nowrap">
                                            <label class="form-check-label text-success me-1" style="font-size:0.83rem;cursor:pointer;">
                                                <input type="radio" name="absensi[{{ $murid->id }}][status]" value="hadir"
                                                       class="form-check-input" {{ $status == 'hadir' ? 'checked' : '' }}> Hadir
                                            </label>
                                            <label class="form-check-label text-primary me-1" style="font-size:0.83rem;cursor:pointer;">
                                                <input type="radio" name="absensi[{{ $murid->id }}][status]" value="izin"
                                                       class="form-check-input" {{ $status == 'izin' ? 'checked' : '' }}> Izin
                                            </label>
                                            <label class="form-check-label text-warning me-1" style="font-size:0.83rem;cursor:pointer;">
                                                <input type="radio" name="absensi[{{ $murid->id }}][status]" value="sakit"
                                                       class="form-check-input" {{ $status == 'sakit' ? 'checked' : '' }}> Sakit
                                            </label>
                                            <label class="form-check-label text-danger" style="font-size:0.83rem;cursor:pointer;">
                                                <input type="radio" name="absensi[{{ $murid->id }}][status]" value="alpa"
                                                       class="form-check-input" {{ in_array($status, ['alpa', 'alpha']) ? 'checked' : '' }}> Alpa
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
                                        Belum ada data murid terdaftar di kelas ini.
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
                            <i class="bi bi-save me-1"></i> Simpan Absensi Murid
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </form>
    @endif
@endsection