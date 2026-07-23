<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Absensi Murid - Kelas {{ $kelas->nama_kelas }}</title>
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

    <!-- Kop Surat -->
    <div class="kop-surat">
        <h4>{{ $pengaturan->nama_sekolah ?? 'SEKOLAH MENENGAH ATAS ADMINISTRASI SEKOLAH' }}</h4>
        <p>{{ $pengaturan->alamat_sekolah ?? 'Jl. Pendidikan No. 123, Kota Administrasi' }} @if(!empty($pengaturan->no_telp_sekolah)) | Telp: {{ $pengaturan->no_telp_sekolah }} @endif</p>
        <p>Email: {{ $pengaturan->email_sekolah ?? 'info@sekolah.sch.id' }}</p>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-decoration-underline" style="margin-bottom:4px;">LAPORAN REKAPITULASI KEHADIRAN MURID</h5>
        <p class="mb-0" style="font-size:0.95rem;">
            Kelas: <strong>{{ $kelas->nama_kelas }}</strong> | Periode: <strong>{{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->isoFormat('MMMM Y') }}</strong>
        </p>
    </div>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th style="width:120px;">NIS</th>
                <th>Nama Murid</th>
                <th style="width:70px;">Hadir</th>
                <th style="width:70px;">Terlambat</th>
                <th style="width:70px;">Izin</th>
                <th style="width:70px;">Sakit</th>
                <th style="width:70px;">Alpha</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapData as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $row['murid']->nis ?? '-' }}</td>
                <td>{{ $row['murid']->nama }}</td>
                <td class="text-center fw-bold">{{ $row['hadir'] }}</td>
                <td class="text-center">{{ $row['terlambat'] }}</td>
                <td class="text-center">{{ $row['izin'] }}</td>
                <td class="text-center">{{ $row['sakit'] }}</td>
                <td class="text-center text-danger fw-bold">{{ $row['alpa'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data murid.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="row mt-5 pt-3">
        <div class="col-6 text-center">
            <p class="mb-5">Mengetahui,<br>Wali Kelas</p>
            <br>
            <p class="fw-bold text-decoration-underline mb-0">{{ $kelas->waliKelas ? $kelas->waliKelas->nama : '.......................................' }}</p>
            <p style="font-size:0.85rem;">NIP. {{ $kelas->waliKelas ? ($kelas->waliKelas->nip ?? '-') : '-' }}</p>
        </div>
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