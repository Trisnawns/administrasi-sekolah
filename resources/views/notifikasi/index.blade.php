@extends('layouts.app')

@section('title', 'Notifikasi Saya')
@section('page-title', 'Daftar Notifikasi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h6 style="font-size:1rem;font-weight:600;color:#1a2340;margin:0;">Notifikasi Saya</h6>
            <p style="font-size:0.8rem;color:#8a92a6;margin:0;">Pemberitahuan aktivitas izin, presensi, dan jadwal</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse($notifikasis as $n)
                    <a href="{{ route('notifikasi.read', $n->id) }}"
                       class="list-group-item list-group-item-action p-3 d-flex align-items-start gap-3"
                       style="{{ !$n->is_read ? 'background:#f4f7ff;' : '' }}">
                        <div style="width:38px;height:38px;border-radius:10px;background:{{ !$n->is_read ? '#eef2ff' : '#f0f2f7' }};display:flex;align-items:center;justify-content:center;color:{{ !$n->is_read ? '#3d5a99' : '#8a92a6' }};flex-shrink:0;">
                            <i class="bi bi-bell-fill fs-6"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span style="font-size:0.88rem;font-weight:600;color:#1a2340;">{{ $n->judul }}</span>
                                <span style="font-size:0.75rem;color:#8a92a6;">{{ $n->created_at->diffForHumans() }}</span>
                            </div>
                            <p style="font-size:0.82rem;color:#4a5568;margin:0;">{{ $n->pesan }}</p>
                        </div>
                    </a>
                @empty
                    <div class="p-5 text-center" style="color:#8a92a6;font-size:0.88rem;">
                        <i class="bi bi-bell-slash fs-1 d-block mb-2" style="color:#b0b8c9;"></i>
                        Belum ada notifikasi.
                    </div>
                @endforelse
            </div>
            @if($notifikasis->hasPages())
                <div class="p-3 border-top">
                    {{ $notifikasis->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
