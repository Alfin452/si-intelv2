<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Kegiatan JMS</title>
    <style>
        /* Pengaturan Dasar Dokumen */
        @page {
            margin: 1.5cm;
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt; /* Font sedikit lebih kecil untuk tabel rekap */
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Header / Kop Surat (Format Lapinhar) */
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
            position: relative;
        }

        .logo {
            position: absolute;
            left: 5px;
            top: 5px;
            width: 75px; 
        }

        .header h3 {
            margin: 0;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
        }

        .header h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.3;
            letter-spacing: 1px;
        }

        .header p {
            margin: 4px 0 0 0;
            font-size: 9pt;
            line-height: 1.2;
            text-align: center;
        }

        /* Judul Dokumen */
        .title-doc {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        /* Format Tabel Rekapitulasi */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        /* Bagian Tanda Tangan (Format Lapinhar) */
        .ttd-wrapper {
            margin-top: 40px;
            width: 100%;
            clear: both;
        }

        .ttd-box {
            float: right;
            width: 45%;
            text-align: center;
        }

        .ttd-box p {
            margin: 0;
            line-height: 1.4;
        }

        .space-ttd {
            height: 80px;
        }

        .nip-text {
            margin-top: 2px;
            font-size: 11pt;
        }
    </style>
</head>

<body>
    <!-- Kop Surat (Standard Lapinhar) -->
    <div class="header">
        <img src="{{ public_path('img/logo-kejaksaan.png') }}" class="logo">
        <h3>KEJAKSAAN REPUBLIK INDONESIA</h3>
        <h3>KEJAKSAAN TINGGI KALIMANTAN SELATAN</h3>
        <h2>KEJAKSAAN NEGERI BANJARMASIN</h2>
        <p>
            JALAN BRIG JEND H. HASAN BASRI NO. 3 RW.002 <br>
            KELURAHAN PANGERAN KECAMATAN BANJARMASIN UTARA
        </p>
    </div>

    <!-- Judul Dokumen -->
    <div class="title-doc">REKAPITULASI KEGIATAN JAKSA MASUK SEKOLAH (JMS)</div>

    <!-- Tabel Data JMS -->
    <table>
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="15%">TANGGAL</th>
                <th width="20%">NAMA SEKOLAH</th>
                <th width="25%">MATERI PENYULUHAN</th>
                <th width="10%">PESERTA</th>
                <th width="25%">NARASUMBER</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td align="center">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d-m-Y') }}</td>
                <td><strong>{{ $item->nama_sekolah }}</strong></td>
                <td>{{ $item->materi }}</td>
                <td align="center">{{ $item->jumlah_peserta }} Siswa</td>
                <td>{{ $item->narasumber }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tanda Tangan (Standard Lapinhar) -->
    <div class="ttd-wrapper">
        <div class="ttd-box">
            <p>Banjarmasin, {{ now()->translatedFormat('d F Y') }}</p>
            <p><strong>KEPALA SEKSI INTELIJEN</strong></p>
            <div class="space-ttd"></div>
            <p><u><strong>BUDI SANTOSO, S.H., M.H.</strong></u></p>
            <p class="nip-text">Jaksa Madya NIP. 198501012010121001</p>
        </div>
    </div>
</body>

</html>