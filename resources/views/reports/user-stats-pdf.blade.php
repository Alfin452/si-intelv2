<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Kinerja Personil Intelijen</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #1a1a1a;
            margin: 15px 25px;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 18px;
            position: relative;
        }

        .logo {
            position: absolute;
            left: 10px;
            top: 0px;
            width: 70px;
        }

        .header h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2;
        }

        .header h2 {
            margin: 0;
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.2;
            letter-spacing: 0.5px;
        }

        .header p {
            margin: 3px 0 0 0;
            font-size: 8.5pt;
            line-height: 1.2;
        }

        .content-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .content-title h4 {
            margin: 0;
            font-size: 12pt;
            text-decoration: underline;
        }

        .content-title p {
            margin: 3px 0 0 0;
            font-size: 9.5pt;
            font-style: italic;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        table, th, td {
            border: 1px solid #333;
        }

        th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: center;
            font-size: 8.5pt;
            padding: 6px 4px;
            text-transform: uppercase;
        }

        td {
            padding: 6px 5px;
            font-size: 8.5pt;
            vertical-align: middle;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        .analysis-box {
            border: 1px solid #94a3b8;
            background-color: #f8fafc;
            padding: 10px 14px;
            margin-top: 12px;
            border-radius: 4px;
            font-size: 9pt;
            line-height: 1.4;
            text-align: justify;
        }

        .signature-section {
            margin-top: 25px;
            width: 100%;
        }

        .signature-box {
            float: right;
            width: 280px;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- KOP SURAT KEJAKSAAN -->
    <div class="header">
        @if(file_exists(public_path('img/logo-kejaksaan.png')))
            <img src="{{ public_path('img/logo-kejaksaan.png') }}" class="logo">
        @endif
        <h3>KEJAKSAAN REPUBLIK INDONESIA</h3>
        <h3>KEJAKSAAN TINGGI KALIMANTAN SELATAN</h3>
        <h2>KEJAKSAAN NEGERI BANJARMASIN</h2>
        <p>Jl. Brigjend H. Hasan Basry No. 3, Pangeran, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70124<br>
           Laman: kejari-banjarmasin.kejaksaan.go.id | Email: intelijen.kejaribjm@kejaksaan.go.id</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="content-title">
        <h4>REKAPITULASI LAPORAN KINERJA DAN EVALUASI PRODUKTIVITAS PERSONIL</h4>
        <p>SEKSI INTELIJEN - KEJAKSAAN NEGERI BANJARMASIN (PERIODE: {{ strtoupper($periode) }})</p>
    </div>

    <!-- TABEL REKAP KINERJA -->
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 25px;">No</th>
                <th rowspan="2" style="width: 160px;">Nama Personil & NIP</th>
                <th rowspan="2" style="width: 110px;">Jabatan</th>
                <th colspan="8">Kontribusi Berkas per Modul Operasional</th>
                <th rowspan="2" style="width: 50px;">Total Berkas</th>
                <th rowspan="2" style="width: 60px;">Approval Rate</th>
            </tr>
            <tr>
                <th style="width: 32px;">LPH</th>
                <th style="width: 32px;">DPO</th>
                <th style="width: 32px;">WNA</th>
                <th style="width: 32px;">ORM</th>
                <th style="width: 32px;">PAM</th>
                <th style="width: 32px;">JMS</th>
                <th style="width: 32px;">KRW</th>
                <th style="width: 32px;">JDW</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $u)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <span class="font-bold">{{ $u->name }}</span><br>
                        <span style="font-size: 7.5pt; color: #475569;">NIP. {{ $u->nip }}</span>
                    </td>
                    <td>{{ $u->jabatan }}</td>
                    <td class="text-center">{{ $u->breakdown['lapinhar'] }}</td>
                    <td class="text-center">{{ $u->breakdown['dpo'] }}</td>
                    <td class="text-center">{{ $u->breakdown['wna'] }}</td>
                    <td class="text-center">{{ $u->breakdown['ormas'] }}</td>
                    <td class="text-center">{{ $u->breakdown['pam'] }}</td>
                    <td class="text-center">{{ $u->breakdown['jms'] }}</td>
                    <td class="text-center">{{ $u->breakdown['kerawanan'] }}</td>
                    <td class="text-center">{{ $u->breakdown['jadwal'] }}</td>
                    <td class="text-center font-bold" style="background-color: #f8fafc;">{{ $u->total_input }}</td>
                    <td class="text-center font-bold" style="color: #047857;">{{ $u->approval_rate }}%</td>
                </tr>
            @endforeach
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="3" class="text-center uppercase">TOTAL AKUMULASI SISTEM</td>
                <td class="text-center">{{ $users->sum('breakdown.lapinhar') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.dpo') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.wna') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.ormas') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.pam') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.jms') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.kerawanan') }}</td>
                <td class="text-center">{{ $users->sum('breakdown.jadwal') }}</td>
                <td class="text-center">{{ $totalBerkasSemua }}</td>
                <td class="text-center">{{ $totalBerkasSemua > 0 ? round(($totalApprovedSemua / $totalBerkasSemua) * 100, 1) : 0 }}%</td>
            </tr>
        </tbody>
    </table>

    <!-- ANALISIS KINERJA INTELIJEN -->
    <div class="analysis-box">
        <b>CATATAN EVALUASI & ANALISIS KINERJA INTELIJEN:</b><br>
        Berdasarkan hasil monitoring sistem operasi intelijen SI-INTEL V2 per {{ $periode }}, seluruh aparatur intelijen telah melaksanakan input dokumen dan monitoring lapangan dengan akumulasi total sebanyak <b>{{ $totalBerkasSemua }} berkas operasional</b>. Tingkat validitas dan akurasi pelaporan yang memenuhi standar disposisi persetujuan pimpinan mencapai rata-rata <b>{{ $totalBerkasSemua > 0 ? round(($totalApprovedSemua / $totalBerkasSemua) * 100, 1) : 0 }}%</b>. Disarankan kepada seluruh personil staf lapangan untuk terus meningkatkan intensitas deteksi dini pada klaster Laporan Informasi Harian (LAPINHAR) serta pemantauan titik-titik kerawanan wilayah guna menjaga stabilitas ketertiban hukum di wilayah hukum Kejaksaan Negeri Banjarmasin.
    </div>

    <!-- TANDA TANGAN PEJABAT -->
    <div class="signature-section">
        <div class="signature-box">
            <p style="margin: 0;">Banjarmasin, {{ $periode }}</p>
            <p style="margin: 3px 0 0 0; font-weight: bold;">KEPALA SEKSI INTELIJEN</p>
            <br><br><br><br>
            <p style="margin: 0; font-weight: bold; text-decoration: underline;">DIMAS PURNAMA PUTRA, S.H., M.H.</p>
            <p style="margin: 2px 0 0 0; font-size: 8.5pt;">Jaksa Pratama / NIP. 19900101 201501 1 001</p>
        </div>
    </div>
</body>

</html>
