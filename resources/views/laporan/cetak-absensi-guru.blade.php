<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran Guru - {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->isoFormat('MMMM Y') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1a2340; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2c3e6b; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; color: #2c3e6b; text-transform: uppercase; }
        .header p { margin: 3px 0; font-size: 11px; color: #555; }
        .title { text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; color: #1e293b; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .ttd-box { margin-top: 40px; width: 100%; display: flex; justify-content: flex-end; }
        .ttd { width: 220px; text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.print()" style="background:#2c3e6b;color:white;border:none;padding:8px 16px;border-radius:4px;cursor:pointer;">
            Cetak Laporan / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h2>{{ $pengaturan->nama_sekolah ?? 'SMA ADMINISTRASI SEKOLAH' }}</h2>
        <p>{{ $pengaturan->alamat_sekolah ?? 'Jl. Pendidikan No. 123' }} | Telp: {{ $pengaturan->no_telp_sekolah ?? '-' }}</p>
        <p>Email: {{ $pengaturan->email_sekolah ?? '-' }}</p>
    </div>

    <div class="title">
        LAPORAN REKAPITULASI KEHADIRAN GURU<br>
        <span style="font-size: 12px; font-weight: normal;">
            PERIODE: {{ strtoupper(\Carbon\Carbon::createFromDate($tahun, $bulan, 1)->isoFormat('MMMM Y')) }}
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">NO</th>
                <th>NIP</th>
                <th>NAMA GURU</th>
                <th style="width: 70px;">HADIR</th>
                <th style="width: 50px;">IZIN</th>
                <th style="width: 50px;">SAKIT</th>
                <th style="width: 50px;">CUTI</th>
                <th style="width: 75px;">TUGAS LUAR</th>
                <th style="width: 50px;">ALPA</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapData as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $row['guru']->nip ?? '-' }}</td>
                <td><strong>{{ $row['guru']->nama }}</strong></td>
                <td class="text-center">{{ $row['hadir'] }}</td>
                <td class="text-center">{{ $row['izin'] }}</td>
                <td class="text-center">{{ $row['sakit'] }}</td>
                <td class="text-center">{{ $row['cuti'] }}</td>
                <td class="text-center">{{ $row['tugas_luar'] }}</td>
                <td class="text-center">{{ $row['alpa'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data guru.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table style="border: none; margin-top: 40px;">
        <tr style="border: none;">
            <td style="border: none; width: 60%;"></td>
            <td style="border: none; text-align: center;">
                Kota Administrasi, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                Kepala Sekolah,<br><br><br><br><br>
                <strong><u>{{ $pengaturan->nama_kepala_sekolah ?? 'Dr. H. Ahmad Dahlan, M.Pd' }}</u></strong><br>
                NIP. {{ $pengaturan->nip_kepala_sekolah ?? '19750812 200003 1 001' }}
            </td>
        </tr>
    </table>

</body>
</html>
