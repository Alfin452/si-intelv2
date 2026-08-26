<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lapinhar;
use App\Models\Dpo;
use App\Models\Wna;
use App\Models\Ormas;
use App\Models\PamSdo;
use App\Models\JmsActivity;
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
    }
}
