<?php

namespace Database\Seeders;

use App\Models\AcademicDocument;
use App\Models\Course;
use App\Models\Facility;
use App\Models\GraduateProfile;
use App\Models\Lecturer;
use App\Models\LearningOutcome;
use App\Models\Post;
use App\Models\ProdiProfile;
use App\Models\ResearchWork;
use Illuminate\Database\Seeder;

class ProdiPendmatSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Profil Utama Prodi
        ProdiProfile::updateOrCreate(
            ['id' => 1],
            [
                'prodi_name' => 'S1 Pendidikan Matematika',
                'university_name' => 'Universitas Catur Insan Cendekia',
                'tagline_headline' => 'Mencetak Pendidik Matematika Adaptif, Peneliti Pendidikan Matematika, & Digital Smart MathPreneur Berbasis AI',
                'tagline_subheadline' => 'Program Studi S1 Pendidikan Matematika UCIC memadukan pedagogi matematika modern, riset analitik pembelajaran berbasis AI, dan kewirausahaan edutech yang berlandaskan nilai GREAT serta Good University Governance.',
                'kaprodi_name' => null,
                'kaprodi_welcome' => null,
                'kaprodi_photo' => null,
                'kaprodi_status_label' => 'Menunggu naskah final Kaprodi',
                'vision' => 'Menjadi Program Studi yang unggul, inovatif dalam pengembangan media pendidikan yang berbasis teknologi dan kewirausahaan, untuk mendukung masyarakat daerah dengan menghasilkan lulusan yang mampu untuk menanggapi perubahan zaman.',
                'missions' => [
                    'Menyelenggarakan pendidikan dan pembelajaran matematika yang adaptif, inovatif, dan terintegrasi teknologi informasi serta kecerdasan buatan (AI).',
                    'Melaksanakan penelitian di bidang pendidikan matematika dan pengembangan media/analitik pembelajaran untuk menjawab tantangan pendidikan daerah dan nasional.',
                    'Melaksanakan Pengabdian kepada Masyarakat (PkM) melalui pendampingan guru, pelatihan media digital/AI, dan pemberdayaan masyarakat daerah.',
                    'Mengembangkan jiwa kewirausahaan digital (Digital Smart MathPreneur) serta memperluas kerja sama strategis (MoU/MoA) dengan sekolah mitra, industri edutech, dan asosiasi profesi.',
                ],
                'great_values' => [
                    ['code' => 'G', 'name' => 'Grit', 'desc' => 'Ketangguhan dan kegigihan dalam menyelesaikan tantangan akademik, riset, serta inovasi pembelajaran.'],
                    ['code' => 'R', 'name' => 'Respectful', 'desc' => 'Sikap saling menghargai, beretika akademik, dan inklusif dalam berkolaborasi di lingkungan kampus maupun masyarakat.'],
                    ['code' => 'E', 'name' => 'Entrepreneurship', 'desc' => 'Semangat kewirausahaan dan penciptaan produk/layanan edutech matematika bernilai tambah.'],
                    ['code' => 'A', 'name' => 'Accountable', 'desc' => 'Integritas dan tanggung jawab atas setiap proses akademik, data riset, dan luaran kinerja.'],
                    ['code' => 'T', 'name' => 'Teamwork', 'desc' => 'Kolaborasi lintas disiplin dan kemitraan sinergis untuk kemajuan pendidikan matematika.'],
                ],
                'governance_pillars' => [
                    ['title' => 'Kredibel', 'desc' => 'Menjaga kepercayaan publik melalui standar mutu akademik dan tata kelola yang dapat dipertanggungjawabkan.'],
                    ['title' => 'Transparan', 'desc' => 'Keterbukaan informasi kebijakan, layanan akademik, serta proses penjaminan mutu.'],
                    ['title' => 'Akuntabel', 'desc' => 'Setiap pelaksanaan tridarma perguruan tinggi terukur dan memiliki mekanisme pertanggungjawaban yang jelas.'],
                    ['title' => 'Bertanggung Jawab', 'desc' => 'Komitmen penuh terhadap regulasi pendidikan tinggi, etika keilmuan, dan dampak bagi masyarakat daerah.'],
                    ['title' => 'Adil', 'desc' => 'Kesetaraan akses layanan, pembinaan akademik, dan kesempatan pengembangan bagi seluruh sivitas akademika.'],
                ],
                'accreditation_status' => 'BAN-PT (Terakreditasi)',
                'accreditation_sk' => 'Dokumen SK & Sertifikat Akreditasi BAN-PT (Siap unggah via Panel Admin)',
                'accreditation_certificate_path' => null,
                'address' => 'Jl. Kesambi No. 202, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133',
                'phone' => '(0231) 200418',
                'whatsapp' => '628112200418',
                'email' => 'pendmat@cic.ac.id',
                'operational_hours' => 'Senin – Jumat: 08.00 – 16.00 WIB | Sabtu: 08.00 – 13.00 WIB',
                'maps_embed_url' => 'https://www.google.com/maps?q=Universitas+Catur+Insan+Cendekia+Jl.+Kesambi+No.+202+Cirebon&output=embed',
                'social_links' => [
                    ['platform' => 'Instagram', 'label' => '@pendmat.ucic', 'url' => 'https://www.instagram.com/'],
                    ['platform' => 'YouTube', 'label' => 'Pendidikan Matematika UCIC', 'url' => 'https://www.youtube.com/'],
                    ['platform' => 'TikTok', 'label' => '@pendmat.ucic', 'url' => 'https://www.tiktok.com/'],
                    ['platform' => 'Website UCIC', 'label' => 'cic.ac.id', 'url' => 'https://www.cic.ac.id/'],
                ],
                'pmb_info' => [
                    ' jalur_masuk' => 'Jalur Reguler, Jalur Prestasi Akademik/Non-Akademik, & Jalur Rekognisi/RPL',
                    'biaya_studi' => 'Informasi rincian biaya studi & skema potongan/beasiswa mengikuti pengumuman resmi PMB UCIC.',
                    'pmb_url' => 'https://www.cic.ac.id/',
                    'cta_text' => 'Daftar PMB UCIC Sekarang',
                ],
                'quick_links' => [
                    ['title' => 'Website Utama UCIC', 'subtitle' => 'Portal resmi universitas', 'url' => 'https://www.cic.ac.id/'],
                    ['title' => 'SIAKAD UCIC', 'subtitle' => 'Sistem informasi akademik mahasiswa & dosen', 'url' => 'https://www.cic.ac.id/'],
                    ['title' => 'LMS UCIC', 'subtitle' => 'Learning Management System perkuliahan', 'url' => 'https://www.cic.ac.id/'],
                    ['title' => 'UPT Perpustakaan', 'subtitle' => 'Katalog buku, jurnal & repository', 'url' => 'https://www.cic.ac.id/'],
                    ['title' => 'Portal PMB UCIC', 'subtitle' => 'Pendaftaran mahasiswa baru', 'url' => 'https://www.cic.ac.id/'],
                ],
            ]
        );

        // 2. Profil Lulusan (3 Pilar Utama)
        $profiles = [
            [
                'code' => 'PL01',
                'title' => 'Pendidik Matematika Adaptif',
                'description' => 'Guru profesional di bidang matematika yang menguasai pedagogi inovatif serta pemanfaatan teknologi dan Kecerdasan Buatan (AI) untuk pembelajaran berdiferensiasi, visualisasi konsep, dan asesmen pembelajaran yang adaptif.',
                'icon' => 'academic-cap',
                'sort_order' => 1,
            ],
            [
                'code' => 'PL02',
                'title' => 'Peneliti di Bidang Pendidikan Matematika',
                'description' => 'Peneliti yang menguasai metodologi penelitian pendidikan matematika dan analitik data berbasis AI untuk merancang, menguji, serta mengembangkan model, strategi, dan media pembelajaran berbasis bukti.',
                'icon' => 'magnifying-glass-chart',
                'sort_order' => 2,
            ],
            [
                'code' => 'PL03',
                'title' => 'Digital Smart MathPreneur',
                'description' => 'Wirausahawan digital dan pengembang produk maupun layanan edutech matematika berbasis AI yang kreatif, etis, dan berdaya saing untuk menjawab kebutuhan pendidikan daerah dan industri digital.',
                'icon' => 'rocket-launch',
                'sort_order' => 3,
            ],
        ];

        foreach ($profiles as $item) {
            GraduateProfile::updateOrCreate(['code' => $item['code']], $item);
        }

        // 3. Capaian Pembelajaran Lulusan (CPL01 - CPL06)
        $cpls = [
            [
                'code' => 'CPL01',
                'aspect' => 'Sikap & Tata Nilai',
                'reference_framework' => 'SN-Dikti (Permendikbud No. 3/2020) & GREAT',
                'description' => 'Menunjukkan sikap bertakwa, berintegritas akademik, menjunjung tinggi etika profesi keguruan dan keilmuan, menghargai keberagaman, serta menerapkan nilai GREAT dan tata kelola yang bertanggung jawab.',
                'sort_order' => 1,
            ],
            [
                'code' => 'CPL02',
                'aspect' => 'Penguasaan Pengetahuan Matematika & Pedagogi',
                'reference_framework' => 'KKNI Level 6 & I-MES',
                'description' => 'Menguasai konsep teoretis matematika sekolah dan perguruan tinggi, prinsip pedagogi matematika modern, serta teori belajar dan asesmen pendidikan matematika.',
                'sort_order' => 2,
            ],
            [
                'code' => 'CPL03',
                'aspect' => 'Keterampilan Khusus — Pendidik Matematika Adaptif',
                'reference_framework' => 'SN-Dikti & KKNI Level 6',
                'description' => 'Mampu merancang, melaksanakan, dan mengevaluasi pembelajaran matematika yang adaptif dan berdiferensiasi dengan memanfaatkan media digital, komputasi, dan kecerdasan buatan (AI).',
                'sort_order' => 3,
            ],
            [
                'code' => 'CPL04',
                'aspect' => 'Keterampilan Khusus — Riset Pendidikan Matematika',
                'reference_framework' => 'I-MES & SN-Dikti',
                'description' => 'Mampu merumuskan masalah, merancang penelitian pendidikan matematika, serta mengolah dan menganalisis data pembelajaran (termasuk analitik berbasis AI) secara ilmiah dan sistematis.',
                'sort_order' => 4,
            ],
            [
                'code' => 'CPL05',
                'aspect' => 'Keterampilan Khusus — Digital Smart MathPreneur',
                'reference_framework' => 'KKNI Level 6 & Kewirausahaan',
                'description' => 'Mampu mengembangkan media, konten, aplikasi, atau layanan edukasi matematika berbasis teknologi dan AI serta merintis peluang usaha edutech yang berkelanjutan.',
                'sort_order' => 5,
            ],
            [
                'code' => 'CPL06',
                'aspect' => 'Keterampilan Umum & Kolaborasi Profesional',
                'reference_framework' => 'SN-Dikti (Permendikbud No. 3/2020)',
                'description' => 'Mampu mengambil keputusan strategis secara mandiri maupun kolaboratif, berkomunikasi efektif secara lisan dan tulisan, serta mendokumentasikan dan mempublikasikan karya akademik maupun produk inovasi.',
                'sort_order' => 6,
            ],
        ];

        foreach ($cpls as $cpl) {
            LearningOutcome::updateOrCreate(['code' => $cpl['code']], $cpl);
        }

        // 4. 10 Fasilitas & Laboratorium Unggulan
        $facilities = [
            ['name' => 'Ruang Kuliah', 'category' => 'Ruang Kelas & Dosen', 'description' => 'Ruang perkuliahan representatif yang mendukung pembelajaran interaktif dan diskusi akademik.', 'status_label' => 'Tersedia', 'sort_order' => 1],
            ['name' => 'Ruang Dosen', 'category' => 'Ruang Kelas & Dosen', 'description' => 'Ruang kerja dosen untuk konsultasi akademik, pembimbingan tugas akhir/skripsi, dan riset.', 'status_label' => 'Tersedia', 'sort_order' => 2],
            ['name' => 'Perpustakaan', 'category' => 'Perpustakaan', 'description' => 'Akses koleksi referensi matematika, pendidikan matematika, jurnal ilmiah, dan literatur digital.', 'status_label' => 'Tersedia', 'sort_order' => 3],
            ['name' => 'Lab Komputer', 'category' => 'Laboratorium & AI', 'description' => 'Laboratorium komputasi untuk praktik pemrograman, pengolahan data matematis, dan perangkat lunak analisis.', 'status_label' => 'Tersedia', 'sort_order' => 4],
            ['name' => 'Lab Multimedia & AI', 'category' => 'Laboratorium & AI', 'description' => 'Fasilitas pengembangan media interaktif, visualisasi digital, dan eksperimen aplikasi kecerdasan buatan untuk pembelajaran.', 'status_label' => 'Tersedia', 'sort_order' => 5],
            ['name' => 'Lab Microteaching', 'category' => 'Laboratorium & AI', 'description' => 'Ruang praktik simulasi mengajar bagi mahasiswa calon pendidik matematika untuk melatih keterampilan pedagogis dan asesmen.', 'status_label' => 'Tersedia', 'sort_order' => 6],
            ['name' => 'Lab Pembelajaran / Simulasi Media Matematika', 'category' => 'Laboratorium & AI', 'description' => 'Laboratorium perancangan, pengujian, dan simulasi alat peraga serta media pembelajaran matematika.', 'status_label' => 'Tersedia', 'sort_order' => 7],
            ['name' => 'Incubator Center (CIC Hub)', 'category' => 'Inkubator & Kewirausahaan', 'description' => 'Pusat inkubasi inovasi dan rintisan usaha mahasiswa untuk mengembangkan produk edutech dan solusi digital.', 'status_label' => 'Tersedia', 'sort_order' => 8],
            ['name' => 'Startup Business Room', 'category' => 'Inkubator & Kewirausahaan', 'description' => 'Ruang diskusi dan pengembangan model bisnis bagi tim mahasiswa yang merintis usaha digital.', 'status_label' => 'Tersedia', 'sort_order' => 9],
            ['name' => 'Business Co-Working Space', 'category' => 'Inkubator & Kewirausahaan', 'description' => 'Area kerja kolaboratif untuk produktivitas tim, proyek akhir berbasis produk, dan jejaring kewirausahaan.', 'status_label' => 'Tersedia', 'sort_order' => 10],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility);
        }

        // 5. Kerangka Kurikulum (Semester 1-8 — Status Belum Final / Siap Diperbarui Admin)
        for ($sem = 1; $sem <= 8; $sem++) {
            Course::updateOrCreate(
                [
                    'name' => "Mata Kuliah Wajib Semester {$sem} (Dalam Tahap Finalisasi)",
                    'semester' => $sem,
                    'course_type' => 'wajib',
                ],
                [
                    'code' => "MTK-W{$sem}00",
                    'sks' => $sem <= 6 ? 18 : 6,
                    'status_label' => 'Belum final',
                    'description' => 'Struktur mata kuliah wajib semester ini sedang difinalisasi oleh tim kurikulum Prodi Pendidikan Matematika UCIC.',
                ]
            );
        }

        Course::updateOrCreate(
            [
                'name' => 'Mata Kuliah Pilihan: AI & Media Pembelajaran Matematika (Dalam Tahap Finalisasi)',
                'semester' => 5,
                'course_type' => 'pilihan',
            ],
            [
                'code' => 'MTK-P501',
                'sks' => 3,
                'status_label' => 'Belum final',
                'description' => 'Mata kuliah pilihan peminatan teknologi pendidikan/AI dan kewirausahaan digital matematika.',
            ]
        );

        // 6. Contoh Data SDM (Dosen & Tendik — Status Belum Final / Siap Diperbarui Admin)
        Lecturer::updateOrCreate(
            ['name' => 'Data Profil Dosen & Tenaga Kependidikan'],
            [
                'nidn' => 'Belum final',
                'employment_status' => 'Dosen Tetap',
                'expertise_area' => 'Teknologi Pendidikan & AI',
                'qualification' => 'Dalam tahap pembaruan data resmi Prodi',
                'certifications' => 'Menunggu pemutakhiran data dosen tetap, dosen tidak tetap, dan tenaga kependidikan.',
                'status_label' => 'Belum final / sedang diperbarui',
                'sort_order' => 1,
            ]
        );

        // 7. Riset, HKI, OJS, dan Mitra MoU/MoA
        $researchItems = [
            [
                'title' => 'Jurnal Ilmiah Program Studi Pendidikan Matematika (OJS)',
                'authors' => 'Tim Redaksi Prodi Pendidikan Matematika UCIC',
                'category' => 'ojs_jurnal',
                'year' => 2026,
                'venue_or_partner' => 'Open Journal Systems (OJS) Prodi',
                'status_label' => 'Dalam tahap pengembangan / segera hadir',
                'summary' => 'Platform publikasi artikel ilmiah pendidikan matematika, inovasi media pembelajaran, dan riset analitik pendidikan.',
            ],
            [
                'title' => 'Katalog Publikasi Ilmiah Dosen & Mahasiswa',
                'authors' => 'Sivitas Akademika Pendidikan Matematika UCIC',
                'category' => 'publikasi_ilmiah',
                'year' => 2026,
                'venue_or_partner' => 'Jurnal Nasional / Prosiding / Repositori UCIC',
                'status_label' => 'Siap diperbarui di Admin',
                'summary' => 'Katalog artikel ilmiah, penelitian terapan berbasis AI/teknologi pembelajaran, dan buku ajar.',
            ],
            [
                'title' => 'Kekayaan Intelektual (HKI) & Produk Inovasi Pembelajaran',
                'authors' => 'Dosen & Mahasiswa Pendidikan Matematika UCIC',
                'category' => 'hki',
                'year' => 2026,
                'venue_or_partner' => 'Sentra HKI / Inovasi Prodi',
                'summary' => 'Pendaftaran dan dokumentasi hak cipta media pembelajaran, modul ajar, dan perangkat lunak edukasi.',
            ],
            [
                'title' => 'Jejaring Kerja Sama (MoU / MoA): Sekolah Mitra, Industri Edutech & I-MES',
                'authors' => 'Prodi Pendidikan Matematika UCIC',
                'category' => 'kerjasama_mou',
                'year' => 2026,
                'venue_or_partner' => 'Sekolah Mitra, Industri Edutech, Komunitas I-MES & Perguruan Tinggi',
                'summary' => 'Kolaborasi pelaksanaan PPL/praktik mengajar, riset bersama, workshop AI/EdTech, serta benchmarking mutu.',
            ],
        ];

        foreach ($researchItems as $rItem) {
            ResearchWork::updateOrCreate(
                ['title' => $rItem['title'], 'category' => $rItem['category']],
                $rItem
            );
        }

        // 8. Berita, Agenda, Kemahasiswaan & PkM Awal
        $posts = [
            [
                'title' => 'Peluncuran Portal Informasi Program Studi S1 Pendidikan Matematika UCIC',
                'slug' => 'peluncuran-portal-informasi-prodi-pendidikan-matematika-ucic',
                'type' => 'berita',
                'status_label' => 'Informasi Resmi',
                'event_date' => now()->toDateString(),
                'excerpt' => 'Portal terpadu untuk mengakses profil prodi, kurikulum & CPL, SDM, riset & PkM, kemahasiswaan, layanan administrasi, serta informasi PMB UCIC.',
                'content' => 'Portal Informasi Program Studi S1 Pendidikan Matematika Universitas Catur Insan Cendekia hadir sebagai pusat informasi akademik, riset, kewirausahaan digital, dan layanan kemahasiswaan.',
                'is_published' => true,
            ],
            [
                'title' => 'Agenda Workshop Integrasi AI & Media Pembelajaran Matematika Adaptif',
                'slug' => 'agenda-workshop-integrasi-ai-media-pembelajaran-matematika',
                'type' => 'agenda',
                'status_label' => 'Agenda Prodi',
                'event_date' => now()->addWeeks(2)->toDateString(),
                'excerpt' => 'Kegiatan penguatan kompetensi perancangan media pembelajaran matematika dan asesmen berbasis kecerdasan buatan.',
                'content' => 'Agenda workshop dan diskusi akademik bersama dosen, mahasiswa, serta mitra pendidikan untuk memperkuat kompetensi Pendidik Matematika Adaptif dan Digital Smart MathPreneur.',
                'is_published' => true,
            ],
            [
                'title' => 'Program Pendampingan Guru & Pelatihan Media Digital/AI di Sekolah Mitra',
                'slug' => 'program-pendampingan-guru-pelatihan-media-digital-ai',
                'type' => 'pkm',
                'status_label' => 'Pengabdian kepada Masyarakat',
                'event_date' => now()->toDateString(),
                'excerpt' => 'Bentuk nyata pengabdian prodi kepada masyarakat daerah melalui peningkatan literasi digital dan inovasi pembelajaran matematika.',
                'content' => 'Program PkM prodi memfasilitasi pelatihan media pembelajaran interaktif, pemanfaatan AI secara etis, dan pengembangan bahan ajar kontekstual.',
                'is_published' => true,
            ],
            [
                'title' => 'Himpunan Mahasiswa (HIMA) & Inkubasi Karya Inovatif Mahasiswa',
                'slug' => 'hima-dan-inkubasi-karya-inovatif-mahasiswa',
                'type' => 'hima',
                'status_label' => 'Kemahasiswaan & Alumni',
                'event_date' => now()->toDateString(),
                'excerpt' => 'Wadah pengembangan kepemimpinan mahasiswa, kompetisi akademik, serta inkubasi produk edukasi melalui Student Business Corner & CIC Hub.',
                'content' => 'Mahasiswa didorong aktif di HIMA, mengikuti kompetisi dan sertifikasi kompetensi, serta mengembangkan prototipe media edukasi dan rintisan usaha.',
                'is_published' => true,
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 9. Dokumen Akademik, Layanan & Unduhan
        $docs = [
            ['title' => 'Kalender Akademik', 'category' => 'kalender_akademik', 'status_label' => 'Dalam tahap pembaruan', 'description' => 'Jadwal semester, masa registrasi/KRS, perkuliahan, evaluasi, dan agenda akademik kampus.'],
            ['title' => 'Panduan Skripsi / Proyek Akhir Berbasis Produk', 'category' => 'panduan_skripsi', 'status_label' => 'Dalam tahap pembaruan', 'description' => 'Pedoman penyusunan tugas akhir baik jalur penelitian akademik maupun proyek akhir berbasis produk/media/aplikasi.'],
            ['title' => 'Peraturan Akademik Prodi & Universitas', 'category' => 'peraturan_akademik', 'status_label' => 'Dalam tahap pembaruan', 'description' => 'Ketentuan studi, penilaian, etika akademik, dan administrasi perkuliahan.'],
            ['title' => 'Formulir Administrasi Akademik & SOP Layanan Prodi', 'category' => 'sop_layanan', 'status_label' => 'Siap diunggah', 'description' => 'Dokumen pengajuan KRS/KHS, konversi MBKM, pengajuan judul skripsi/proyek produk, dan standar operasional layanan.'],
            ['title' => 'Repository Dokumen Mutu (SPMI)', 'category' => 'spmi', 'status_label' => 'Terintegrasi Mutu Kampus', 'description' => 'Akses dokumen Sistem Penjaminan Mutu Internal (SPMI) dan standar mutu program studi.'],
            ['title' => 'Brosur Kurikulum & Informasi PMB', 'category' => 'brosur_pmb', 'status_label' => 'Siap diunggah', 'description' => 'Ringkasan profil lulusan, keunggulan prodi, jalur masuk, dan informasi pendaftaran mahasiswa baru UCIC.'],
        ];

        foreach ($docs as $doc) {
            AcademicDocument::updateOrCreate(
                ['title' => $doc['title'], 'category' => $doc['category']],
                $doc
            );
        }
    }
}