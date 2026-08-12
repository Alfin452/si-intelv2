<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan JMS - {{ $item->nama_sekolah }}</title>
    <style>
        /* Pengaturan Dasar Dokumen */
        @page {
            margin: 1.5cm;
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* Header / Kop Surat (Disesuaikan dengan Lapinhar) */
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
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        /* Isi Laporan - Tabel Informasi */
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border: none;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 25%;
        }

        .colon {
            width: 3%;
        }

        /* Uraian / Ringkasan Kegiatan */
        .content-section {
            text-align: justify;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Dokumentasi */
        .photo-box {
            text-align: center;
            margin-bottom: 20px;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .photo-box img {
            max-width: 400px;
            max-height: 280px;
            border: 1px solid #000;
            margin-top: 10px;
        }

        /* Bagian Tanda Tangan (Sesuai Lapinhar) */
        .ttd-wrapper {
            margin-top: 40px;
            width: 100%;
            clear: both;
            page-break-inside: avoid;
        }

        .ttd-box {
            float: right;
            width: 50%;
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

    <div class="title-doc">LAPORAN KEGIATAN JAKSA MASUK SEKOLAH (JMS)</div>

    <table class="info-table">
        <tr>
            <td class="label">Hari / Tanggal</td>
            <td class="colon">:</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Sekolah</td>
            <td class="colon">:</td>
            <td>{{ $item->nama_sekolah }}</td>
        </tr>
        <tr>
            <td class="label">Materi</td>
            <td class="colon">:</td>
            <td>{{ $item->materi }}</td>
        </tr>
        <tr>
            <td class="label">Peserta</td>
            <td class="colon">:</td>
            <td>{{ $item->jumlah_peserta }} Siswa/i</td>
        </tr>
        <tr>
            <td class="label">Narasumber</td>
            <td class="colon">:</td>
            <td>{{ $item->narasumber }}</td>
        </tr>
    </table>

    <div class="content-section">
        <div class="section-title">RINGKASAN KEGIATAN :</div>
        <div style="text-align: justify;">
            {{ $item->keterangan ?? 'Telah dilaksanakan kegiatan penyuluhan hukum Jaksa Masuk Sekolah (JMS) di '.$item->nama_sekolah.' dengan tertib dan lancar.' }}
        </div>
    </div>

    @if($item->foto_kegiatan && file_exists(storage_path('app/public/' . $item->foto_kegiatan)))
        <div class="photo-box">
            <div class="section-title">DOKUMENTASI KEGIATAN</div>
            <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $item->foto_kegiatan))) }}">
        </div>
    @endif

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