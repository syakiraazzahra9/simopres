<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Poin Prestasi - {{ $user->name }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; margin: 20px 30px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h3 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .kop-surat h2 { margin: 2px 0; font-size: 16pt; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 10pt; font-style: italic; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 13pt; margin-bottom: 20px; }
        .biodata { width: 100%; margin-bottom: 18px; }
        .biodata td { padding: 3px 0; }
        table.tabel-poin { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.tabel-poin th, table.tabel-poin td { border: 1px solid #000; padding: 6px 8px; font-size: 11pt; }
        table.tabel-poin th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .ttd { width: 100%; margin-top: 35px; }
        .ttd td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h3>Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h3>
        <h2>Universitas Pendidikan Indonesia</h2>
        <p>Sistem Informasi Monitoring Prestasi & Poin Kemahasiswaan (SIMOPRES)</p>
    </div>

    <div class="judul">TRANSKRIP REKAPITULASI POIN PRESTASI MAHASISWA</div>

    <table class="biodata">
        <tr>
            <td width="160">Nama Mahasiswa</td>
            <td width="15">:</td>
            <td><strong>{{ $user->name }}</strong></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td>{{ $user->nim_nip }}</td>
        </tr>
        <tr>
            <td>Angkatan</td>
            <td>:</td>
            <td>{{ $user->angkatan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Status Kelulusan Poin</td>
            <td>:</td>
            <td><strong>{{ $totalPoin >= 100 ? 'MEMENUHI SYARAT (LULUS)' : 'BELUM MEMENUHI SYARAT (MIN. 100 POIN)' }}</strong></td>
        </tr>
    </table>

    <table class="tabel-poin">
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama Kegiatan / Prestasi</th>
                <th>Kategori & Tingkat</th>
                <th width="90">Peran</th>
                <th width="85">Tanggal</th>
                <th width="50">Poin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengajuans as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td>{{ $item->kategori->nama_kategori }} ({{ $item->kategori->tingkat }})</td>
                <td class="text-center">{{ $item->peran }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $item->kategori->bobot_poin }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada kegiatan prestasi yang disetujui.</td>
            </tr>
            @endforelse
            <tr>
                <td colspan="5" class="text-right"><strong>TOTAL AKUMULASI POIN DISETUJUI</strong></td>
                <td class="text-center"><strong>{{ $totalPoin }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Dosen Pembimbing Akademik (Wali)<br><br><br><br>
                <strong><u>{{ $user->dosenWali->name ?? '........................................' }}</u></strong><br>
                NIP. {{ $user->dosenWali->nim_nip ?? '........................' }}
            </td>
            <td style="padding-left: 60px;">
                Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Bagian Kemahasiswaan / Admin SIMOPRES<br><br><br><br>
                <strong><u>Administrator Sistem</u></strong><br>
                SIMOPRES UPI
            </td>
        </tr>
    </table>
</body>
</html>