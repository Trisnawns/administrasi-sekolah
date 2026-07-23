@extends('layouts.app')

@section('title', 'Detail Murid')
@section('page-title', 'Detail Murid')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('murid.index') }}"
           style="width:34px;height:34px;background:white;border:1px solid #e8eaf0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#4a5568;text-decoration:none;">
            <i class="bi bi-arrow-left" style="font-size:0.85rem;"></i>
        </a>
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Detail Murid</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">{{ $murid->nama }}</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Kartu Profil -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body" style="padding:28px 20px;">
                    <div style="width:80px;height:80px;border-radius:50%;background:#f0faf4;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        @if($murid->foto)
                            <img src="{{ asset('storage/' . $murid->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:1.8rem;font-weight:700;color:#276749;">
                                {{ strtoupper(substr($murid->nama, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                    <div style="font-size:0.95rem;font-weight:600;color:#1a2340;">{{ $murid->nama }}</div>
                    <div style="font-size:0.78rem;color:#8a92a6;margin-top:4px;">{{ $murid->user->email }}</div>
                    <div class="mt-3">
                        <span style="background:#eef2ff;color:#3d5a99;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">
                            {{ $murid->kelas ? $murid->kelas->nama_kelas : 'Tanpa Kelas' }}
                        </span>
                        @if($murid->status === 'aktif')
                            <span style="background:#f0faf4;color:#276749;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Aktif</span>
                        @else
                            <span style="background:#fff5f5;color:#c53030;padding:4px 14px;border-radius:20px;font-size:0.75rem;font-weight:500;">Nonaktif</span>
                        @endif
                    </div>
                    <div class="mt-4 d-flex gap-2 justify-content-center">
                        <a href="{{ route('murid.edit', $murid) }}" class="btn btn-sm"
                           style="background:#eef2ff;color:#3d5a99;border-radius:8px;font-size:0.82rem;padding:6px 16px;">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form action="{{ route('murid.destroy', $murid) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus data murid ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm"
                                    style="background:#fff5f5;color:#c53030;border-radius:8px;font-size:0.82rem;padding:6px 16px;">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Informasi -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Informasi Lengkap</div>
                <div class="card-body">
                    @php
                        $details = [
                            'NIS'           => $murid->nis ?? '-',
                            'Kelas'         => $murid->kelas ? $murid->kelas->nama_kelas . ' (Tingkat ' . $murid->kelas->tingkat . ')' : '-',
                            'Jenis Kelamin' => $murid->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                            'Tanggal Lahir' => $murid->tanggal_lahir
                                               ? \Carbon\Carbon::parse($murid->tanggal_lahir)->isoFormat('D MMMM Y')
                                               : '-',
                            'Tahun Masuk'   => $murid->tahun_masuk ?? '-',
                            'No. Telp Siswa'=> $murid->no_telp ?? '-',
                            'Nama Wali'     => $murid->nama_wali ?? '-',
                            'No. Telp Wali' => $murid->no_telp_wali ?? '-',
                            'Email Akun'    => $murid->user->email,
                            'Status'        => ucfirst($murid->status),
                        ];
                    @endphp
                    @foreach($details as $label => $value)
                        <div class="d-flex py-2" style="border-bottom:1px solid #f0f2f7;font-size:0.85rem;">
                            <div style="width:160px;color:#8a92a6;flex-shrink:0;">{{ $label }}</div>
                            <div style="color:#1a2340;font-weight:500;">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection