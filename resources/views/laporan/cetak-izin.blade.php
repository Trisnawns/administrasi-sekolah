<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Izin {{ ucfirst($kategori) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background: white; color: black; padding: 20px; }
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .kop-surat h4 { margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 0.9rem; }
        table { font-size: 0.9rem; }
        th { text-align: center; vertical-align: middle; background-color: #f2f2f2 !important; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-end">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer"></i> Cetak / Save PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
    </div>

    <!-- Kop Surat Dinamis -->
    <div class="kop-surat">
        <h4>{{ $pengaturan->nama_sekolah ?? 'SEKOLAH MENENGAH ATAS ADMINISTRASI SEKOLAH' }}</h4>
        <p>{{ $pengaturan->alamat_sekolah ?? 'Jl. Pendidikan No. 123, Kota Administrasi' }} @if(!empty($pengaturan->no_telp_sekolah)) | Telp: {{ $pengaturan->no_telp_sekolah }} @endif</p>
        <p>Email: {{ $pengaturan->email_sekolah ?? 'info@sekolah.sch.id' }}</p>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-decoration-underline" style="margin-bottom:4px;">LAPORAN REKAPITULASI PENGAJUAN IZIN ({{ strtoupper($kategori) }})</h5>
        <p class="mb-0" style="font-size:0.95rem;">
            Filter Status: <strong>{{ strtoupper($status) }}</strong> | Tanggal Cetak: <strong>{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</strong>
        </p>
    </div>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Nama {{ ucfirst($kategori) }}</th>
                <th style="width:180px;">Tanggal & Jenis</th>
                <th>Alasan / Keterangan</th>
                <th style="width:110px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataIzin as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    {{ $kategori == 'murid' ? ($row->murid->nama ?? '-') : ($row->guru->nama ?? '-') }}
                </td>
                <td class="text-center">
                    @if($kategori == 'guru')
                        {{ \Carbon\Carbon::parse($row->tanggal_mulai)->isoFormat('D MMM Y') }} s/d {{ \Carbon\Carbon::parse($row->tanggal_selesai)->isoFormat('D MMM Y') }}
                    @else
                        {{ \Carbon\Carbon::parse($row->tanggal)->isoFormat('D MMM Y') }}
                    @endif
                    <br><small class="text-muted">({{ strtoupper(str_replace('_', ' ', $row->jenis)) }})</small>
                </td>
                <td>{{ $row->keterangan }}</td>
                <td class="text-center fw-bold">
                    {{ ucfirst($row->status) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data izin.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Dinamis -->
    <div class="row mt-5 pt-3">
        <div class="col-6"></div>
        <div class="col-6 text-center">
            <p class="mb-5">Kota Administrasi, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>Kepala Sekolah</p>
            <br>
            <p class="fw-bold text-decoration-underline mb-0">{{ $pengaturan->nama_kepala_sekolah ?? 'Dr. H. Ahmad Dahlan, M.Pd' }}</p>
            <p style="font-size:0.85rem;">NIP. {{ $pengaturan->nip_kepala_sekolah ?? '19750812 200003 1 001' }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>