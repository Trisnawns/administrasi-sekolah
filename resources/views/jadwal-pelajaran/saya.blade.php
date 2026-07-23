@extends('layouts.app')

@section('title', 'Jadwal Saya')
@section('page-title', 'Jadwal Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Jadwal Saya</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">
                @if(auth()->user()->hasRole('guru'))
                    Daftar jadwal mengajar kamu minggu ini (Senin - Jumat)
                @elseif(auth()->user()->hasRole('murid'))
                    Daftar jadwal pelajaran kelas kamu minggu ini (Senin - Jumat)
                @else
                    Jadwal Pelajaran
                @endif
            </p>
        </div>
    </div>

    <!-- Filter Hari -->
    <div class="card mb-4">
        <div class="card-body py-3">
            <form action="{{ route('jadwal.saya') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-auto" style="font-size:0.85rem;font-weight:500;color:#4a5568;">
                    Filter Hari:
                </div>
                <div class="col-md-3">
                    <select name="hari" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="semua" {{ request('hari') == 'semua' ? 'selected' : '' }}>-- Semua Hari --</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h)
                            <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Tampilan Grid Per Hari (Senin - Jumat) -->
    @php
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        if (request('hari') && request('hari') !== 'semua') {
            $days = [request('hari')];
        }
    @endphp

    <div class="row g-3">
        @foreach($days as $day)
            @php
                $items = $jadwalsGrouped->get($day, collect());
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background:#f8f9fc;">
                        <span class="fw-bold" style="color:#2c3e6b;">
                            <i class="bi bi-calendar-event me-1"></i> {{ $day }}
                        </span>
                        <span class="badge bg-light text-dark border" style="font-size:0.75rem;">
                            {{ $items->count() }} Pelajaran
                        </span>
                    </div>
                    <div class="card-body p-0">
                        @forelse($items as $item)
                        <div class="p-3" style="border-bottom:1px solid #f0f2f7;">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div style="font-size:0.85rem;font-weight:600;color:#1a2340;">
                                    {{ $item->mataPelajaran ? $item->mataPelajaran->nama_mapel : '-' }}
                                </div>
                                <span style="background:#eef2ff;color:#3d5a99;padding:2px 8px;border-radius:6px;font-size:0.75rem;font-weight:600;">
                                    {{ substr($item->jam_mulai,0,5) }} - {{ substr($item->jam_selesai,0,5) }}
                                </span>
                            </div>
                            <div style="font-size:0.78rem;color:#4a5568;" class="mt-1">
                                @if(auth()->user()->hasRole('guru'))
                                    <i class="bi bi-building me-1" style="color:#8a92a6;"></i> Kelas: {{ $item->kelas ? $item->kelas->nama_kelas : '-' }}
                                @else
                                    <i class="bi bi-person-badge me-1" style="color:#8a92a6;"></i> Pengajar: {{ $item->guru ? $item->guru->nama : '-' }}
                                @endif
                                @if($item->ruangan)
                                    <span class="ms-2"><i class="bi bi-geo-alt me-1" style="color:#8a92a6;"></i> {{ $item->ruangan }}</span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="p-4 text-center" style="color:#8a92a6;font-size:0.82rem;">
                            Tidak ada jadwal untuk hari {{ $day }}.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
