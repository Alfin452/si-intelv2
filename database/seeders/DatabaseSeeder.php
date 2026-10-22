<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lapinhar;
use App\Models\Dpo;
use App\Models\Wna;
use App\Models\Ormas;
use App\Models\PamSdo;
use App\Models\JmsActivity;
use App\Models\Kerawanan;
use App\Models\JadwalKegiatan;
use App\Models\PeriodePelaporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT AKUN PENGGUNA (ADMIN & STAFF)
        $admin = User::firstOrCreate(
            ['email' => 'admin@kejaksaan.go.id'],
            [
                'name'     => 'DIMAS PURNAMA PUTRA, S.H., M.H.',
                'nip'      => '199001012015011001',
                'password' => Hash::make('adminintel123'),
                'role'     => 'admin',
                'jabatan'  => 'Kepala Seksi Intelijen',
            ]
        );

        $staff1 = User::firstOrCreate(
            ['email' => 'staff@kejaksaan.go.id'],
            [
                'name'     => 'STAFF INTELIJEN 01',
                'nip'      => '199001012015011002',
                'password' => Hash::make('staffintel123'),
                'role'     => 'staff',
                'jabatan'  => 'Staf Operasional Lapangan',
            ]
        );

        $staff2 = User::firstOrCreate(
            ['email' => 'fauzi@kejaksaan.go.id'],
            [
                'name'     => 'AHMAD FAUZI, S.H.',
                'nip'      => '199203152018021003',
                'password' => Hash::make('staffintel123'),
                'role'     => 'staff',
                'jabatan'  => 'Staf Analis Intelijen',
            ]
        );

        // 2. ATUR PERIODE PELAPORAN GLOBAL (AKTIF)
        if (!PeriodePelaporan::exists()) {
            PeriodePelaporan::create([
                'tanggal_buka'  => Carbon::now()->startOfMonth()->format('Y-m-d'),
                'tanggal_tutup' => Carbon::now()->endOfMonth()->format('Y-m-d'),
            ]);
        }

        // 3. SEEDER LAPINHAR (LAPORAN INFORMASI HARIAN)
        $lapinhars = [
            [
                'user_id' => $staff1->id,
                'nomor_surat' => 'LAP-INTEL/01/VIII/2026',
                'tanggal_surat' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'staf_lapangan' => 'Staff Intel 01, Bripka Edi',
                'sumber_informasi' => 'Informan Terpercaya / Pengamatan Terbuka',
                'bidang' => 'Politik & Hukum',
                'peristiwa' => 'Pemantauan persiapannya aksi unjuk rasa damai terkait isu kenaikan tarif retribusi daerah di depan Gedung DPRD Banjarmasin.',
                'pendapat' => 'Diperkirakan akan diikuti sekitar 150 peserta. Potensi gangguan lalu lintas sedang. Disarankan koordinasi penutupan jalur terbatas.',
                'status' => 'biasa',
                'status_verifikasi' => 'disetujui',
                'tanggal_dibuka' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'tanggal_ditutup' => Carbon::now()->addDays(5)->format('Y-m-d'),
            ],
            [
                'user_id' => $staff2->id,
                'nomor_surat' => 'LAP-INTEL/02/VIII/2026',
                'tanggal_surat' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'staf_lapangan' => 'Ahmad Fauzi, S.H.',
                'sumber_informasi' => 'Laporan Masyarakat & Observasi Lapangan',
                'bidang' => 'Ekonomi & Keuangan',
                'peristiwa' => 'Penyelidikan dugaan kelangkaan minyak goreng bersubsidi di Pasar Kayutangi dan distributor lokal.',
                'pendapat' => 'Ditemukan adanya penimbunan skala kecil oleh oknum pedagang grosir. Direkomendasikan sidak gabungan dengan Satgas Pangan.',
                'status' => 'rahasia',
                'status_verifikasi' => 'pending',
                'tanggal_dibuka' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'tanggal_ditutup' => Carbon::now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'user_id' => $staff1->id,
                'nomor_surat' => 'LAP-INTEL/03/VIII/2026',
                'tanggal_surat' => Carbon::now()->format('Y-m-d'),
                'staf_lapangan' => 'Staff Intel 01',
                'sumber_informasi' => 'Media Sosial & Cyber Intelligence',
                'bidang' => 'Sosial Budaya',
                'peristiwa' => 'Deteksi dini penyebaran konten hoaks terkait isu SARA di grup media sosial lokal yang berpotensi memicu gesekan antar kelompok.',
                'pendapat' => 'Perlu dilakukan imbauan terbuka dan kerjasama dengan Siber Polda untuk take down akun penyebar hoaks.',
                'status' => 'rahasia',
                'status_verifikasi' => 'pending',
                'tanggal_dibuka' => Carbon::now()->format('Y-m-d'),
                'tanggal_ditutup' => Carbon::now()->addDays(1)->format('Y-m-d'),
            ],
            [
                'user_id' => $admin->id,
                'nomor_surat' => 'LAP-INTEL/04/VIII/2026',
                'tanggal_surat' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'staf_lapangan' => 'Tim Operasional Seksi Intelijen',
                'sumber_informasi' => 'Pengawasan Terbuka & Tertutup',
                'bidang' => 'Pertahanan & Keamanan',
                'peristiwa' => 'Monitoring pengamanan alur pelayaran dermaga perikanan laut dan potensi aktivitas penyelundupan BBM di wilayah pesisir.',
                'pendapat' => 'Situasi kondusif, kapal patroli telah disiagakan secara rutin.',
                'status' => 'biasa',
                'status_verifikasi' => 'disetujui',
                'tanggal_dibuka' => Carbon::now()->subDays(6)->format('Y-m-d'),
                'tanggal_ditutup' => Carbon::now()->subDays(1)->format('Y-m-d'),
            ],
        ];

        foreach ($lapinhars as $data) {
            Lapinhar::create($data);
        }

        // 4. SEEDER DPO (DAFTAR PENCARIAN ORANG)
        $dpos = [
            [
                'user_id' => $staff1->id,
                'nama_lengkap' => 'H. HENDRA WAHYUDI',
                'tempat_lahir' => 'Banjarmasin',
                'tanggal_lahir' => '1984-06-12',
                'kasus' => 'Dugaan Tindak Pidana Korupsi Pengadaan Alat Kesehatan RSUD Tahun Anggaran 2024 (Kerugian Negara Rp 1.4 Miliar).',
                'status_hukum' => 'Tersangka Timbul / DPO Terbitan Kejari',
                'ciri_fisik' => 'Tinggi ±170cm, Kulit Sawo Matang, Rambut Lurus Pendek, Tanda Lahir di Pipi Kiri.',
                'foto' => null,
                'status_pencarian' => 'buron',
                'status_verifikasi' => 'disetujui',
                'batas_waktu' => Carbon::now()->addDays(15)->format('Y-m-d'),
            ],
            [
                'user_id' => $staff2->id,
                'nama_lengkap' => 'SYAMSUL BAHRI alias ANANG',
                'tempat_lahir' => 'Martapura',
                'tanggal_lahir' => '1979-11-20',
                'kasus' => 'Kasus Tindak Pidana Penyalahgunaan Wewenang dan Penipuan Sertifikat Tanah Kas Desa.',
                'status_hukum' => 'Terpidana (Inkracht) Terpisah',
                'ciri_fisik' => 'Tinggi ±165cm, Perawakan Gemuk, Terdapat Bekas Luka Garis di Lengan Kanan.',
                'foto' => null,
                'status_pencarian' => 'buron',
                'status_verifikasi' => 'pending',
                'batas_waktu' => Carbon::now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'user_id' => $admin->id,
                'nama_lengkap' => 'RUDI HERMAWAN',
                'tempat_lahir' => 'Barabai',
                'tanggal_lahir' => '1991-03-04',
                'kasus' => 'Tindak Pidana Perpajakan dan Penggelapan Dana Anggaran Desa.',
                'status_hukum' => 'Tersangka DPO',
                'ciri_fisik' => 'Tinggi ±168cm, Kulit Putih, Memakai Kacamata Minus.',
                'foto' => null,
                'status_pencarian' => 'tertangkap',
                'status_verifikasi' => 'disetujui',
                'batas_waktu' => Carbon::now()->subDays(5)->format('Y-m-d'),
            ],
        ];

        foreach ($dpos as $data) {
            Dpo::create($data);
        }

        // 5. SEEDER WNA (PENGAWASAN ORANG ASING)
        $wnas = [
            [
                'user_id' => $staff1->id,
                'nama_lengkap' => 'MICHAEL ARTHUR BROWN',
                'tempat_lahir' => 'California, USA',
                'tanggal_lahir' => '1988-09-14',
                'negara_asal' => 'Amerika Serikat',
                'nomor_paspor' => 'US98471203',
                'tujuan_kunjungan' => 'Tenaga Kerja Asing - Konsultan Pertambangan',
                'sponsor' => 'PT. Kalimantan Mining Tech',
                'tempat_tinggal' => 'Hotel Grand Mercure, Lt. 8 Kamar 802, Banjarmasin',
                'kasus' => 'Overstay izin tinggal selama 5 hari (sedang diproses ke Imigrasi).',
                'masa_berlaku_izin' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'status_verifikasi' => 'pending',
                'foto' => null,
            ],
            [
                'user_id' => $staff2->id,
                'nama_lengkap' => 'ZHANG WEI',
                'tempat_lahir' => 'Guangzhou, China',
                'tanggal_lahir' => '1995-02-28',
                'negara_asal' => 'Tiongkok',
                'nomor_paspor' => 'E78419201',
                'tujuan_kunjungan' => 'Survei Kelayakan Proyek Konstruksi Pelabuhan',
                'sponsor' => 'PT. Sino Indo Harbor',
                'tempat_tinggal' => 'Apartemen Aston, Unit 12A, Banjarmasin Utara',
                'kasus' => null,
                'masa_berlaku_izin' => Carbon::now()->addDays(45)->format('Y-m-d'),
                'status_verifikasi' => 'disetujui',
                'foto' => null,
            ],
            [
                'user_id' => $staff1->id,
                'nama_lengkap' => 'HANS MÜLLER',
                'tempat_lahir' => 'Munich, Germany',
                'tanggal_lahir' => '1982-12-05',
                'negara_asal' => 'Jerman',
                'nomor_paspor' => 'C90184712',
                'tujuan_kunjungan' => 'Peneliti Akademis Kerjasama Universitas',
                'sponsor' => 'Universitas Lambung Mangkurat',
                'tempat_tinggal' => 'Jalan Lambung Mangkurat No. 45, Banjarmasin',
                'kasus' => null,
                'masa_berlaku_izin' => Carbon::now()->addDays(20)->format('Y-m-d'),
                'status_verifikasi' => 'disetujui',
                'foto' => null,
            ],
        ];

        foreach ($wnas as $data) {
            Wna::create($data);
        }

        // 6. SEEDER ORMAS (ORGANISASI KEMASYARAKATAN)
        $ormas = [
            [
                'user_id' => $staff1->id,
                'nama_organisasi' => 'LSM PEMUDA BANUA BERSATU',
                'nama_pimpinan' => 'H. M. FAISAL, S.Sos.',
                'alamat_sekretariat' => 'Jl. Pangeran Hidayatullah No. 12, Banjarmasin Timur',
                'bentuk_organisasi' => 'LSM / Ormas Lokal',
                'status_legalitas' => 'Terdaftar Kesbangpol',
                'nomor_sk' => 'SK-KESBANGPOL/220/2024',
                'kegiatan_utama' => 'Sosial kemasyarakatan, bantuan bencana, dan kontrol sosial pemerintah daerah.',
                'jumlah_anggota' => 250,
                'afiliasi' => 'Independen',
                'status_pengawasan' => 'aktif',
                'status_verifikasi' => 'disetujui',
                'batas_waktu' => Carbon::now()->addDays(60)->format('Y-m-d'),
                'foto_lambang' => null,
            ],
            [
                'user_id' => $staff2->id,
                'nama_organisasi' => 'FORUM KEADILAN RAKYAT MASYARAKAT KALISUM',
                'nama_pimpinan' => 'RUDI ALIANSYAH',
                'alamat_sekretariat' => 'Jl. Veteran No. 88, Banjarmasin Tengah',
                'bentuk_organisasi' => 'Ormas Kepemudaan',
                'status_legalitas' => 'Sedang Perpanjangan SK',
                'nomor_sk' => 'AHU-0012948.AH.01.07.2021',
                'kegiatan_utama' => 'Advokasi hukum swadaya dan gerakan aksi demonstrasi.',
                'jumlah_anggota' => 120,
                'afiliasi' => 'Aliansi LSM Kalimantan',
                'status_pengawasan' => 'waspada',
                'status_verifikasi' => 'pending',
                'batas_waktu' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'foto_lambang' => null,
            ],
        ];

        foreach ($ormas as $data) {
            Ormas::create($data);
        }

        // 7. SEEDER PAM SDO (PENGAMANAN SUMBER DAYA ORGANISASI)
        $pams = [
            [
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Pengamanan Aset Tanah Kantor Kejari dan Mess Pegawai',
                'kategori_pam' => 'Pengamanan Fisik & Aset',
                'tanggal_kegiatan' => Carbon::now()->subDays(4)->format('Y-m-d'),
                'lokasi' => 'Komplek Kejaksaan Negeri Banjarmasin',
                'pelaksana' => 'Tim Pam SDO Seksi Intelijen',
                'keterangan' => 'Pemasangan plang patok batas fisik dan inventarisasi dokumen sertifikat tanah.',
                'status' => 'Aman',
                'status_verifikasi' => 'disetujui',
                'batas_waktu' => Carbon::now()->addDays(14)->format('Y-m-d'),
                'foto_dokumentasi' => null,
            ],
            [
                'user_id' => $staff1->id,
                'nama_kegiatan' => 'Pengamanan Proyek Strategis Daerah pembangunan Jembatan Sungai Martapura',
                'kategori_pam' => 'Pengamanan Proyek Strategis',
                'tanggal_kegiatan' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'lokasi' => 'Area Jembatan Kayutangi 2',
                'pelaksana' => 'Tim PPS Seksi Intelijen',
                'keterangan' => 'Pengawasan aliran material beton dan kelancaran suplai alat berat dari kontraktor.',
                'status' => 'Aman',
                'status_verifikasi' => 'pending',
                'batas_waktu' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'foto_dokumentasi' => null,
            ],
        ];

        foreach ($pams as $data) {
            PamSdo::create($data);
        }

        // 8. SEEDER JMS (JAKSA MASUK SEKOLAH)
        $jmsList = [
            [
                'user_id' => $staff1->id,
                'nama_sekolah' => 'SMKN 1 BANJARMASIN',
                'tanggal_kegiatan' => Carbon::now()->subDays(7)->format('Y-m-d'),
                'materi' => 'Pencegahan Cyberbullying & Kesadaran Hukum Generasi Muda di Era Digital',
                'jumlah_peserta' => 120,
                'narasumber' => 'Dimas Purnama Putra, S.H., M.H. & Tim Intelijen',
                'keterangan' => 'Kegiatan antusias, diisi dengan sesi tanya jawab interaktif dan pembagian souvenir hukum.',
                'status_verifikasi' => 'disetujui',
                'batas_waktu' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'foto_kegiatan' => null,
            ],
            [
                'user_id' => $staff2->id,
                'nama_sekolah' => 'SMAN 2 BANJARMASIN',
                'tanggal_kegiatan' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'materi' => 'Bahaya Penyahgunaan Narkoba & Sanksi Pidana Bagi Remaja',
                'jumlah_peserta' => 150,
                'narasumber' => 'Ahmad Fauzi, S.H.',
                'keterangan' => 'Persiapan aula dan perlengkapan proyektor telah siap 100%.',
                'status_verifikasi' => 'pending',
                'batas_waktu' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'foto_kegiatan' => null,
            ],
        ];

        foreach ($jmsList as $data) {
            JmsActivity::create($data);
        }

        // 9. SEEDER KERAWANAN WILAYAH (PETA INTELIJEN BANJARMASIN)
        $kerawanans = [
            [
                'user_id' => $staff1->id,
                'status_verifikasi' => 'disetujui',
                'kecamatan' => 'Banjarmasin Tengah',
                'latitude' => -3.31940000,
                'longitude' => 114.59080000,
                'alamat_spesifik' => 'Kawasan Pasar Sudimampir & Dermaga Klotok',
                'bidang' => 'Ekonomi & Keuangan',
                'potensi_ancaman' => 'Fluktuasi harga komoditas pokok pangan dan potensi pungutan liar di area bongkar muat logistik pelabuhan rakyat.',
                'sumber_informasi' => 'Asosiasi Pedagang Pasar & Pantauan Lapangan Intelijen',
                'tingkat_rawan' => 'sedang',
                'upaya_pencegahan' => 'Koordinasi bersama Dinas Perdagangan dan Satgas Pangan untuk sidak stabilisasi harga.',
            ],
            [
                'user_id' => $staff2->id,
                'status_verifikasi' => 'disetujui',
                'kecamatan' => 'Banjarmasin Barat',
                'latitude' => -3.31450000,
                'longitude' => 114.56830000,
                'alamat_spesifik' => 'Dermaga Pelabuhan Trisakti & Kawasan Pergudangan',
                'bidang' => 'Pertahanan & Keamanan',
                'potensi_ancaman' => 'Penyelundupan barang ilegal tanpa cukai dan masuknya zat terlarang melalui kontainer antar pulau.',
                'sumber_informasi' => 'Informan Pelabuhan & Intel Kodim/Lanal',
                'tingkat_rawan' => 'tinggi',
                'upaya_pencegahan' => 'Penguatan surveillance terpadu dan operasi intelijen bersama Bea Cukai dan KPPP Trisakti.',
            ],
            [
                'user_id' => $admin->id,
                'status_verifikasi' => 'disetujui',
                'kecamatan' => 'Banjarmasin Selatan',
                'latitude' => -3.34820000,
                'longitude' => 114.59210000,
                'alamat_spesifik' => 'Kawasan Industri Mantuil & Tepian Sungai Martapura',
                'bidang' => 'Sosial Budaya',
                'potensi_ancaman' => 'Sengketa batas kepemilikan lahan pemukiman bantaran sungai dengan pihak pengembang swasta.',
                'sumber_informasi' => 'Laporan Tokoh Masyarakat & Lurah Setempat',
                'tingkat_rawan' => 'sedang',
                'upaya_pencegahan' => 'Pendekatan restorative mediator dan telaah yuridis hak alas tanah oleh Seksi Datun/Intelijen.',
            ],
            [
                'user_id' => $staff1->id,
                'status_verifikasi' => 'pending',
                'kecamatan' => 'Banjarmasin Utara',
                'latitude' => -3.28710000,
                'longitude' => 114.59850000,
                'alamat_spesifik' => 'Kawasan Kampus Kayutangi & Bundaran Hassan Basry',
                'bidang' => 'Politik & Ideologi',
                'potensi_ancaman' => 'Rencana konsolidasi aliansi mahasiswa terkait penyampaian aspirasi kebijakan anggaran daerah di depan DPRD.',
                'sumber_informasi' => 'Cyber Intelligence & Observasi Terbuka Lapangan',
                'tingkat_rawan' => 'rendah',
                'upaya_pencegahan' => 'Monitoring penggalangan massa dan imbauan tertib hukum penyampaian pendapat di muka umum.',
            ],
            [
                'user_id' => $staff2->id,
                'status_verifikasi' => 'disetujui',
                'kecamatan' => 'Banjarmasin Timur',
                'latitude' => -3.32890000,
                'longitude' => 114.61900000,
                'alamat_spesifik' => 'Jl. Veteran & Komplek Pertokoan Kuripan',
                'bidang' => 'Ideologi & Ketertiban',
                'potensi_ancaman' => 'Aktivitas penggalangan dana berkedok yayasan sosial yang belum memiliki izin legalitas ormas dari Bakesbangpol.',
                'sumber_informasi' => 'Aduan Masyarakat Terbuka',
                'tingkat_rawan' => 'sedang',
                'upaya_pencegahan' => 'Klarifikasi administrasi dan pembinaan terhadap pengurus organisasi.',
            ],
        ];

        foreach ($kerawanans as $data) {
            Kerawanan::create($data);
        }

        // 10. SEEDER JADWAL KEGIATAN INTELIJEN
        $jadwals = [
            [
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Rapat Koordinasi Kominda (Komunitas Intelijen Daerah)',
                'kategori' => 'Rapat Koordinasi',
                'tanggal_kegiatan' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '12:00:00',
                'lokasi' => 'Ruang Rapat Intelijen Kejari Banjarmasin',
                'penanggung_jawab' => 'Kasi Intelijen Kejari Banjarmasin',
                'peserta_target' => 'BAIS, BINDA Kalsel, Intel Polresta, Kodim 1007/Bjm',
                'status' => 'terjadwal',
                'keterangan' => 'Pembahasan evaluasi Ipoleksosbudhankam Triwulan III dan pemetaan potensi kerawanan pilkada.',
            ],
            [
                'user_id' => $staff1->id,
                'nama_kegiatan' => 'Penerangan Hukum Program Jaksa Masuk Sekolah (JMS)',
                'kategori' => 'JMS',
                'tanggal_kegiatan' => Carbon::now()->format('Y-m-d'),
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '11:00:00',
                'lokasi' => 'Aula Utama SMAN 2 Banjarmasin',
                'penanggung_jawab' => 'Staff Intelijen 01',
                'peserta_target' => '150 Siswa-Siswi & Guru Pembina',
                'status' => 'berlangsung',
                'keterangan' => 'Materi pencegahan penyalahgunaan narkoba dan kesadaran hukum berlalu lintas.',
            ],
            [
                'user_id' => $staff2->id,
                'nama_kegiatan' => 'Operasi Pengamanan Sumber Daya Organisasi (PAM SDO) Aset Kejaksaan',
                'kategori' => 'PAM SDO',
                'tanggal_kegiatan' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '14:30:00',
                'lokasi' => 'Area Tanah Rumah Dinas Pegawai Kejari Banjarmasin',
                'penanggung_jawab' => 'Ahmad Fauzi, S.H.',
                'peserta_target' => 'Tim Pengamanan Fisik Seksi Intelijen',
                'status' => 'terjadwal',
                'keterangan' => 'Pemeriksaan patok batas fisik dan inventarisasi dokumen alas hak kepemilikan tanah negara.',
            ],
            [
                'user_id' => $staff1->id,
                'nama_kegiatan' => 'Pengawasan Lapangan Tenaga Kerja Asing (WNA)',
                'kategori' => 'Operasi Intelijen',
                'tanggal_kegiatan' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '16:00:00',
                'lokasi' => 'Kantor PT. Kalimantan Mining Tech & Lokasi Proyek',
                'penanggung_jawab' => 'Tim Operasional Intelijen Kejari',
                'peserta_target' => 'WNA dan Bagian HRD Sponsor Perusahaan',
                'status' => 'selesai',
                'keterangan' => 'Verifikasi keabsahan dokumen ITAS/ITAP WNA Tenaga Ahli Pertambangan.',
            ],
        ];

        foreach ($jadwals as $data) {
            JadwalKegiatan::create($data);
        }
    }
}
