<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Giat PAM - {{ $item->nama_kegiatan }}</title>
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

        /* Teks Alamat di Kop Surat */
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

        /* Tabel Data PAM SDO */
        table {
            border: none;
            width: 100%;
            margin-bottom: 15px;
        }

        td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 25%;
        }

        .colon {
            width: 2%;
        }

        /* Foto Dokumentasi */
        .photo-box {
            margin-top: 30px;
            text-align: center;
        }

        .photo-box img {
            max-width: 400px;
            border: 1px solid #000;
            margin-top: 10px;
        }

        /* Bagian Tanda Tangan */
        .ttd-wrapper {
            margin-top: 40px;
            width: 100%;
            clear: both;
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

    <div class="title-doc">LAPORAN HASIL PENGAMANAN (PAM SDO)</div>

    <table>
        <tr>
            <td class="label">Nama Kegiatan</td>
            <td class="colon">:</td>
            <td>{{ $item->nama_kegiatan }}</td>
        </tr>
        <tr>
            <td class="label">Kategori PAM</td>
            <td class="colon">:</td>
            <td>{{ $item->kategori_pam }}</td>
        </tr>
        <tr>
            <td class="label">Waktu Pelaksanaan</td>
            <td class="colon">:</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Lokasi</td>
            <td class="colon">:</td>
            <td>{{ $item->lokasi }}</td>
        </tr>
        <tr>
            <td class="label">Petugas Pelaksana</td>
            <td class="colon">:</td>
            <td>{{ $item->pelaksana }}</td>
        </tr>
        <tr>
            <td class="label">Kondisi / Status</td>
            <td class="colon">:</td>
            <td><strong>{{ strtoupper($item->status) }}</strong></td>
        </tr>
    </table>

    <div style="margin-top: 20px; font-weight: bold; margin-bottom: 5px;">URAIAN KEGIATAN / HASIL :</div>
    <div style="text-align: justify;">
        {{ $item->keterangan ?? 'Kegiatan pengamanan berjalan lancar tanpa kendala berarti.' }}
    </div>

    @if($item->foto_dokumentasi && file_exists(storage_path('app/public/' . $item->foto_dokumentasi)))
        <div class="photo-box">
            <div class="section-title">DOKUMENTASI PENGAMANAN</div>
            <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $item->foto_dokumentasi))) }}">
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