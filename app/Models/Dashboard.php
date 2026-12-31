<?php

namespace App\Models;

final readonly class Dashboard
{
    /**
     * @param  list<array{name: string, role: string, initials: string, assignments?: list<string>, photo?: string|null}>  $commissioners
     * @param  array{name: string, role: string, initials: string, photo?: string|null}  $secretariat
     * @param  list<string>  $taskRoles
     * @param  list<string>  $divisions
     * @param  list<array{title: string, description: string, items: list<array{name: string, slug: string}>}>  $categories
     * @param  list<string>  $quickLinks
     * @param  array<string, array{title: string, metrics: list<string>, blocks: list<array<string, mixed>>}>  $pages
     */
    private function __construct(
        public string $title,
        public string $subtitle,
        public string $posterLabel,
        public string $posterTitle,
        public string $sectionTitle,
        public array $commissioners,
        public array $secretariat,
        public array $taskRoles,
        public array $divisions,
        public array $categories,
        public array $quickLinks,
        public array $pages,
    ) {}

    public static function homepage(): self
    {
        $defaults = new self(
            title: 'SATU DATA BAWASLU PROVINSI LAMPUNG',
            subtitle: 'Portal Data dan Informasi Kelembagaan',
            posterLabel: 'SATU DATA',
            posterTitle: 'BAWASLU PROVINSI LAMPUNG',
            sectionTitle: 'PIMPINAN DAN SEKRETARIAT',
            commissioners: [
                ['name' => 'Iskardo P. Panggar, S.H., M.H.', 'role' => 'Ketua', 'initials' => 'IP'],
                [
                    'name' => 'Suheri, S.IP., S.H.',
                    'role' => 'Anggota',
                    'initials' => 'S',
                    'assignments' => [
                        'Kordiv. Hukum & Diklat',
                        'Wakordiv. SDM & Organisasi',
                        'Korwil: Lampung Utara, Tulang Bawang Barat, dan Mesuji',
                        'Wakorwil: Pesisir Barat, Lampung Timur, dan Pesawaran',
                    ],
                ],
                [
                    'name' => 'Imam Bukhori, S.H.',
                    'role' => 'Anggota',
                    'initials' => 'IB',
                    'assignments' => [
                        'Kordiv. SDM & Organisasi',
                        'Wakordiv. Humas & Datin',
                        'Korwil: Pringsewu dan Way Kanan',
                        'Wakorwil: Lampung Utara, Tulang Bawang Barat, dan Mesuji',
                    ],
                ],
                [
                    'name' => 'Tamri, S.Hut., S.H., M.H.',
                    'role' => 'Anggota',
                    'initials' => 'T',
                    'assignments' => [
                        'Kordiv. Penanganan Pelanggaran',
                        'Wakordiv. Pencegahan & Parmas',
                        'Korwil: Tanggamus dan Lampung Tengah',
                        'Wakorwil: Tulang Bawang, Lampung Barat, dan Metro',
                    ],
                ],
                [
                    'name' => 'Gistiawan, S.H., M.H.',
                    'role' => 'Anggota',
                    'initials' => 'G',
                    'assignments' => [
                        'Kordiv. Penyelesaian Sengketa',
                        'Wakordiv. Hukum & Diklat',
                        'Korwil: Tulang Bawang, Lampung Barat, dan Metro',
                        'Wakorwil: Lampung Selatan dan Bandar Lampung',
                    ],
                ],
                [
                    'name' => 'Ahmad Qohar, S.Sos., M.Si.',
                    'role' => 'Anggota',
                    'initials' => 'AQ',
                    'assignments' => [
                        'Kordiv. Humas & Datin',
                        'Wakordiv. Penanganan Pelanggaran',
                        'Korwil: Pesisir Barat, Lampung Timur, dan Pesawaran',
                        'Wakorwil: Pringsewu dan Way Kanan',
                    ],
                ],
                [
                    'name' => 'Hamid Badrul Munir, S.H.I.',
                    'role' => 'Anggota',
                    'initials' => 'HB',
                    'assignments' => [
                        'Kordiv. Pencegahan & Parmas',
                        'Wakordiv. Penyelesaian Sengketa',
                        'Korwil: Lampung Selatan dan Bandar Lampung',
                        'Wakorwil: Tanggamus dan Lampung Tengah',
                    ],
                ],
            ],
            secretariat: [
                'name' => 'Drs. Achmad Sutiono, M.I.P.',
                'role' => 'Plt. Kepala Sekretariat',
                'initials' => 'AS',
            ],
            taskRoles: [
                'Koordinator Divisi (Kordiv)',
                'Wakil Koordinator Divisi (Wakordiv)',
                'Koordinator Wilayah (Korwil)',
                'Wakil Koordinator Wilayah (Wakorwil)',
            ],
            divisions: [
                'Hukum dan Diklat',
                'SDM dan Organisasi',
                'Penanganan Pelanggaran',
                'Penyelesaian Sengketa',
                'Humas dan Datin',
                'Pencegahan dan Parmas',
            ],
            categories: [
                [
                    'title' => 'Kelembagaan',
                    'description' => 'Kenali jajaran dan struktur Bawaslu di Lampung.',
                    'items' => [
                        ['name' => 'Data Komisioner Bawaslu se-Provinsi Lampung', 'slug' => 'komisioner'],
                        ['name' => 'Data Sekretariat Bawaslu se-Provinsi Lampung', 'slug' => 'sekretariat'],
                    ],
                ],
                [
                    'title' => 'Data Pemilu',
                    'description' => 'Data pemilih dan pemutakhiran berkelanjutan.',
                    'items' => [
                        ['name' => 'DPT Pemilu Tahun 2024', 'slug' => 'dpt-pemilu-2024'],
                        ['name' => 'DPT Pemilihan Tahun 2024', 'slug' => 'dpt-pemilihan-2024'],
                        ['name' => 'PDPB Semester II Tahun 2025', 'slug' => 'pdpb-semester-ii-2025'],
                        ['name' => 'PDPB Tahun 2026', 'slug' => 'pdpb-2026'],
                    ],
                ],
                [
                    'title' => 'Partisipasi & Kemitraan',
                    'description' => 'Kolaborasi dan keterlibatan masyarakat.',
                    'items' => [
                        ['name' => 'Partisipasi Masyarakat Bawaslu Provinsi Lampung', 'slug' => 'partisipasi-masyarakat'],
                        ['name' => 'MoU Bawaslu Provinsi Lampung', 'slug' => 'mou'],
                    ],
                ],
                [
                    'title' => 'Hukum & Informasi Publik',
                    'description' => 'Akses informasi, dokumentasi, dan publikasi.',
                    'items' => [
                        ['name' => 'Data PHP dan PHPU', 'slug' => 'php-phpu'],
                        ['name' => 'Data JDIH', 'slug' => 'jdih'],
                        ['name' => 'Jumlah Postingan Berita Tahun 2026', 'slug' => 'berita-2026'],
                        ['name' => 'Jumlah Postingan Media Sosial Tahun 2026', 'slug' => 'media-sosial-2026'],
                        ['name' => 'Permohonan Informasi Publik', 'slug' => 'permohonan-informasi-publik'],
                    ],
                ],
                [
                    'title' => 'Penanganan & Sengketa',
                    'description' => 'Informasi penanganan pelanggaran dan penyelesaian sengketa.',
                    'items' => [
                        ['name' => 'Data Penanganan Pelanggaran pada Pemilu Tahun 2024', 'slug' => 'pelanggaran-pemilu-2024'],
                        ['name' => 'Data Penanganan Pelanggaran pada Pemilihan Tahun 2024', 'slug' => 'pelanggaran-pemilihan-2024'],
                        ['name' => 'Penyelesaian Sengketa pada Pemilu', 'slug' => 'sengketa-pemilu'],
                        ['name' => 'Penyelesaian Sengketa pada Pemilihan', 'slug' => 'sengketa-pemilihan'],
                    ],
                ],
            ],
            quickLinks: [
                'Visi dan Misi',
                'Sejarah Pengawasan Pemilu',
                'Tugas, Wewenang, dan Kewajiban Bawaslu',
                'Struktur Organisasi',
                'Susunan Penanggung Jawab Kordiv',
                'Rencana Strategis',
                'Indikator Kinerja Utama (IKU)',
                'Indeks Kerawanan Pemilu (IKP)',
                'Alamat Kantor Bawaslu se-Provinsi Lampung',
                'Akun Media Sosial Bawaslu se-Provinsi Lampung',
            ],
            pages: self::reportPages(),
        );

        $content = DashboardContent::query()->find(1)?->content;

        return $content === null ? $defaults : self::fromArray($content);
    }

    /**
     * @param  array<string, mixed>  $content
     */
    public static function fromArray(array $content): self
    {
        $pages = $content['pages'];

        foreach ($pages as $slug => $page) {
            if (isset($page['blocks']) && is_array($page['blocks'])) {
                $pages[$slug]['blocks'] = array_map(
                    [self::class, 'normalizeBlock'],
                    $page['blocks'],
                );
            }
        }

        return new self(
            title: $content['title'],
            subtitle: $content['subtitle'],
            posterLabel: $content['posterLabel'],
            posterTitle: $content['posterTitle'],
            sectionTitle: $content['sectionTitle'],
            commissioners: $content['commissioners'],
            secretariat: $content['secretariat'],
            taskRoles: $content['taskRoles'],
            divisions: $content['divisions'],
            categories: $content['categories'],
            quickLinks: $content['quickLinks'],
            pages: $pages,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'posterLabel' => $this->posterLabel,
            'posterTitle' => $this->posterTitle,
            'sectionTitle' => $this->sectionTitle,
            'commissioners' => $this->commissioners,
            'secretariat' => $this->secretariat,
            'taskRoles' => $this->taskRoles,
            'divisions' => $this->divisions,
            'categories' => $this->categories,
            'quickLinks' => $this->quickLinks,
            'pages' => $this->pages,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPage(string $slug): ?array
    {
        $details = $this->pages[$slug] ?? null;

        if ($details === null) {
            return null;
        }

        foreach ($this->navigationPages() as $page) {
            if ($page['slug'] === $slug) {
                return [...$page, ...$details];
            }
        }

        return null;
    }

    /**
     * @return list<array{name: string, slug: string, category: string, pageNumber: int}>
     */
    public function navigationPages(): array
    {
        $pages = [];
        $pageNumber = 2;

        foreach ($this->categories as $category) {
            foreach ($category['items'] as $item) {
                $pages[] = [
                    ...$item,
                    'category' => $category['title'],
                    'pageNumber' => $pageNumber++,
                ];
            }
        }

        return $pages;
    }

    /**
     * @return array<string, array{title: string, metrics: list<string>, blocks: list<array<string, mixed>>}>
     */
    private static function reportPages(): array
    {
        return [
            'komisioner' => [
                'title' => 'PROFIL KETUA DAN ANGGOTA BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Ketua dan Anggota', 'Jumlah Ketua', 'Jumlah Anggota'],
                'blocks' => [
                    self::chart('Jumlah Pimpinan Berdasarkan Jabatan', 6, 'medium', 'cream'),
                    self::chart('Jumlah Pimpinan Berdasarkan Jenis Kelamin', 6, 'medium', 'cream'),
                    self::chart('Jumlah Anggota Berdasarkan Wilayah', 10, 'large'),
                    self::chart('Rekap Profil Ketua dan Anggota', 12, 'table', 'cream'),
                ],
            ],
            'sekretariat' => [
                'title' => 'DATA SEKRETARIAT BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Pegawai Sekretariat'],
                'blocks' => [
                    self::chart('Jumlah Pegawai Berdasarkan Wilayah', 4, 'small', 'cream'),
                    self::chart('Jumlah Pegawai Berdasarkan Jenis Kelamin', 4, 'small', 'cream'),
                    self::chart('Jumlah Pegawai Berdasarkan Jenis Pegawai', 4, 'small', 'cream'),
                    self::chart('Jumlah Pegawai Berdasarkan Wilayah', 7, 'large'),
                    self::chart('Jumlah Pegawai Berdasarkan Pendidikan', 5, 'medium'),
                    self::chart('Jumlah Pegawai Berdasarkan Jabatan', 5, 'medium'),
                    self::chart('Jumlah Pegawai Sekretariat se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'dpt-pemilu-2024' => [
                'title' => 'DAFTAR PEMILIH TETAP (DPT) PEMILU TAHUN 2024 PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Pemilih Pemilu Tahun 2024', 'Jumlah Kabupaten/Kota', 'Jumlah TPS Pemilu 2024'],
                'blocks' => [
                    self::chart('Jumlah Pemilih Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::chart('Jumlah TPS Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::chart('Jumlah Pemilih Berdasarkan Jenis Kelamin', 8, 'medium', 'cream'),
                    self::chart('Rincian DPT Pemilu Tahun 2024 Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'dpt-pemilihan-2024' => [
                'title' => 'DAFTAR PEMILIH TETAP (DPT) PEMILIHAN TAHUN 2024 PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Pemilih Pemilihan Tahun 2024', 'Jumlah Kabupaten/Kota', 'Jumlah TPS Pemilihan 2024'],
                'blocks' => [
                    self::chart('Jumlah Pemilih Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::chart('Jumlah TPS Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::chart('Jumlah Pemilih Berdasarkan Jenis Kelamin', 8, 'medium', 'cream'),
                    self::chart('Rincian DPT Pemilihan Tahun 2024 Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'pdpb-semester-ii-2025' => [
                'title' => 'PEMUTAKHIRAN DAFTAR PEMILIH BERKELANJUTAN (PDPB) SEMESTER II TAHUN 2026 PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Pemilih Baru', 'Total Jumlah Pemilih', 'Jumlah Pemilih TMS'],
                'blocks' => [
                    self::chart('Jumlah Pemilih Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::chart('Jumlah Pemilih Baru dan Jumlah Pemilih TMS', 6, 'medium'),
                    self::chart('Jumlah Pemilih Berdasarkan Jenis Kelamin', 8, 'medium', 'cream'),
                    self::note('Berdasarkan PKPU Nomor 1 Tahun 2025 tentang Pemutakhiran Data Pemilih Berkelanjutan sebagaimana telah diubah dengan PKPU Nomor 1 Tahun 2026. Pemutakhiran data meliputi penambahan pemilih baru dan penandaan pemilih tidak memenuhi syarat (TMS).', 4),
                    self::chart('Rincian PDPB Semester II Tahun 2025 Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'pdpb-2026' => [
                'title' => 'PEMUTAKHIRAN DAFTAR PEMILIH BERKELANJUTAN (PDPB) PROVINSI LAMPUNG TAHUN 2026',
                'metrics' => ['Pemilih Baru', 'Pemilih Tidak Memenuhi Syarat (TMS)'],
                'blocks' => [
                    self::chart('Rekap DPB Pemilih Baru dan Tidak Memenuhi Syarat (TMS)', 6, 'large'),
                    self::note('Pemutakhiran data pemilih berkelanjutan mencakup penambahan Pemilih Baru dan penandaan Pemilih Tidak Memenuhi Syarat (TMS).', 5),
                    self::chart('Rekap DPB Akhir Berdasarkan Triwulan', 12, 'small'),
                    self::chart('DPB Triwulan I-IV se-Provinsi Lampung', 12, 'small', 'cream'),
                    self::chart('Rincian DPB se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'partisipasi-masyarakat' => [
                'title' => 'KEGIATAN PARTISIPASI MASYARAKAT (PARMAS) BAWASLU SE-PROVINSI LAMPUNG TAHUN 2026',
                'metrics' => ['Jumlah Kegiatan Parmas', 'Jumlah Program Parmas'],
                'blocks' => [
                    self::chart('Jumlah Kegiatan Berdasarkan Program', 4, 'medium'),
                    self::chart('Jumlah Kegiatan Berdasarkan Wilayah', 4, 'medium'),
                    self::chart('Jumlah Kegiatan Berdasarkan Level Pengembangan', 4, 'medium'),
                    self::chart('Program Pengawasan Partisipatif Berdasarkan Level Pengembangan', 8, 'large', 'cream'),
                    self::note('LEVEL PENGEMBANGAN PENGAWASAN PARTISIPATIF BAWASLU: Terlatih, Terbentuk, Berfungsi, dan Bergerak. Program pengawasan partisipatif dikembangkan bertahap di tengah masyarakat.', 4),
                    self::chart('Rekap Kegiatan Partisipasi Masyarakat se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'mou' => [
                'title' => 'DATA KERJA SAMA BAWASLU PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Nota Kesepahaman/Perjanjian Kerja Sama'],
                'blocks' => [
                    self::chart('Jumlah Nota Kesepahaman', 6, 'medium', 'cream'),
                    self::chart('Jumlah Perjanjian Kerja Sama (PKS)', 6, 'medium', 'cream'),
                    self::chart('Bawaslu Provinsi Lampung Sebagai Inisiator Kerja Sama', 12, 'medium'),
                    self::chart('Bawaslu Provinsi Lampung Sebagai Mitra Kerja Sama', 12, 'medium', 'cream'),
                ],
            ],
            'php-phpu' => [
                'title' => 'DATA PERSELISIHAN HASIL PEMILIHAN KEPALA DAERAH (PHP) DAN PERSELISIHAN HASIL PEMILIHAN UMUM (PHPU) BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Total PHP', 'Total PHPU', 'Total Putusan'],
                'blocks' => [
                    self::chart('Jumlah Putusan', 6, 'medium', 'cream'),
                    self::chart('Jumlah Putusan Berdasarkan Tahun', 6, 'medium', 'cream'),
                    self::chart('Jumlah Putusan Berdasarkan Wilayah', 6, 'medium'),
                    self::chart('Jumlah Putusan Berdasarkan Jenis Amar Putusan', 6, 'medium'),
                    self::chart('Rincian Putusan Pada Bawaslu se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'jdih' => [
                'title' => 'JDIH BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Total SK JDIH', 'Total SK JDIH Berlaku', 'Total SK JDIH Tidak Berlaku'],
                'blocks' => [
                    self::chart('Jumlah SK JDIH Berdasarkan Keterangan', 6, 'medium', 'cream'),
                    self::chart('Jumlah SK JDIH Berdasarkan Wilayah dan Keterangan', 6, 'medium'),
                    self::chart('Jumlah SK JDIH Berdasarkan Tahun', 6, 'medium'),
                    self::chart('Jumlah SK JDIH Berdasarkan Wilayah', 6, 'medium'),
                    self::chart('Rekap SK JDIH Bawaslu se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'berita-2026' => [
                'title' => 'DASHBOARD DATA PUBLIKASI PEMBERITAAN BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Total Publikasi Pemberitaan Tahun 2026'],
                'blocks' => [
                    self::chart('Tren Publikasi Berita Bulanan', 12, 'medium'),
                    self::chart('Jumlah Publikasi Pemberitaan Berdasarkan Wilayah', 6, 'medium'),
                    self::chart('Jumlah Publikasi Pemberitaan Berdasarkan Triwulan', 6, 'medium'),
                    self::chart('Rekap Publikasi Pemberitaan Pada Bawaslu se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'media-sosial-2026' => [
                'title' => 'DATA PUBLIKASI MEDIA SOSIAL BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => ['Total Publikasi Media Sosial Tahun 2026'],
                'blocks' => [
                    self::chart('Tren Publikasi Media Sosial', 12, 'small'),
                    self::chart('Jumlah Publikasi Media Sosial', 6, 'medium'),
                    self::chart('Jumlah Publikasi Media Sosial Per-Triwulan', 6, 'medium'),
                    self::chart('Rekap Publikasi Media Sosial Pada Bawaslu se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'permohonan-informasi-publik' => [
                'title' => 'PERMOHONAN INFORMASI PUBLIK PADA BAWASLU SE-PROVINSI LAMPUNG',
                'metrics' => [],
                'blocks' => [
                    self::chart('Jumlah Permohonan Informasi Publik Tahun 2024-2026', 6, 'medium'),
                    self::chart('Jumlah Permohonan Informasi Berdasarkan Tahun', 6, 'medium'),
                    self::note('Informasi publik dapat diakses sesuai ketentuan keterbukaan informasi. Informasi yang dikecualikan, termasuk data pribadi, tidak diberikan kepada pemohon.', 12),
                    self::chart('Jumlah Rincian Status Permohonan Informasi Publik', 6, 'medium'),
                    self::chart('Rincian Status Permohonan Informasi Publik Berdasarkan Tahun', 6, 'medium'),
                ],
            ],
            'pelanggaran-pemilu-2024' => [
                'title' => 'DATA PENANGANAN PELANGGARAN PEMILU TAHUN 2024 BAWASLU PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Penerimaan Laporan dan Temuan', 'Jumlah Laporan dan Temuan yang Diregistrasi', 'Jumlah Laporan yang Tidak Diregistrasi'],
                'blocks' => [
                    self::note('Penanganan Temuan dan Laporan Pelanggaran Pemilu dilaksanakan berdasarkan Peraturan Bawaslu Nomor 7 Tahun 2022.', 12),
                    self::chart('Jumlah Perbandingan Temuan dan Laporan yang Diregistrasi', 12, 'small'),
                    self::chart('Rincian Status Penerimaan Laporan Penanganan Pelanggaran', 6, 'medium'),
                    self::chart('Hasil Penanganan Pelanggaran per Kabupaten/Kota', 6, 'medium'),
                    self::note('Status laporan dan temuan diproses melalui kajian awal dan penanganan sesuai ketentuan yang berlaku.', 6),
                    self::note('Hasil penanganan pelanggaran dikategorikan berdasarkan ketentuan Perbawaslu Nomor 7 Tahun 2022.', 6),
                    self::chart('Jenis Pelanggaran Berdasarkan Hasil Penanganan Pelanggaran', 9, 'medium'),
                    self::note('Jenis pelanggaran dapat mencakup kode etik, administrasi, tindak pidana, dan pelanggaran lainnya.', 3),
                    self::chart('Rekap Penanganan Pelanggaran pada Pemilu Tahun 2024 se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'pelanggaran-pemilihan-2024' => [
                'title' => 'DATA PENANGANAN PELANGGARAN PEMILIHAN TAHUN 2024 BAWASLU PROVINSI LAMPUNG',
                'metrics' => ['Jumlah Penerimaan Laporan dan Temuan', 'Jumlah Laporan dan Temuan yang Diregistrasi', 'Jumlah Laporan yang Tidak Diregistrasi'],
                'blocks' => [
                    self::note('Penanganan laporan pelanggaran Pemilihan dilaksanakan sesuai Peraturan Bawaslu Nomor 9 Tahun 2024 dan ketentuan yang berlaku.', 12),
                    self::chart('Jumlah Perbandingan Temuan dan Laporan yang Diregistrasi', 12, 'small'),
                    self::chart('Rincian Status Penerimaan Laporan Penanganan Pelanggaran', 6, 'medium'),
                    self::chart('Hasil Penanganan Pelanggaran per Kabupaten/Kota', 6, 'medium'),
                    self::note('Laporan yang belum memenuhi syarat formal dan/atau materiil dapat diberitahukan kepada pelapor untuk dilengkapi.', 6),
                    self::note('Hasil penanganan pelanggaran Pemilihan ditangani berdasarkan tahapan dan kewenangan pengawas.', 6),
                    self::chart('Jenis Pelanggaran Berdasarkan Hasil Penanganan Pelanggaran', 9, 'medium'),
                    self::note('Satu perkara dapat mencakup lebih dari satu jenis pelanggaran.', 3),
                    self::chart('Rekap Penanganan Pelanggaran pada Pemilihan Tahun 2024 se-Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'sengketa-pemilu' => [
                'title' => 'DATA PENYELESAIAN SENGKETA PROSES PEMILU BAWASLU PROVINSI LAMPUNG',
                'metrics' => [],
                'blocks' => [
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Tahun', 6, 'medium'),
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Provinsi/Kabupaten/Kota', 6, 'medium'),
                    self::note('Penyelesaian sengketa proses Pemilu dilaksanakan melalui penerimaan dan pengkajian permohonan, mediasi, atau adjudikasi sesuai ketentuan.', 12),
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Tahapan Pemilu', 12, 'medium'),
                    self::note('Penyelesaian sengketa peserta Pemilu dilaksanakan melalui tahapan penerimaan, verifikasi, registrasi, mediasi, dan putusan.', 5),
                    self::note('Penyelesaian sengketa antarpeserta Pemilu mengutamakan musyawarah untuk mencapai mufakat.', 5),
                    self::chart('Rincian Penyelesaian Sengketa pada Pemilihan Umum di Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
            'sengketa-pemilihan' => [
                'title' => 'DATA PENYELESAIAN SENGKETA PROSES PILKADA BAWASLU PROVINSI LAMPUNG',
                'metrics' => [],
                'blocks' => [
                    self::note('Penyelesaian sengketa Pemilihan mencakup sengketa antarpeserta dan sengketa antara peserta dengan penyelenggara Pemilihan.', 12),
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Tahun', 6, 'medium'),
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Kabupaten/Kota', 6, 'medium'),
                    self::note('Sengketa antara peserta dengan penyelenggara dapat berupa keputusan dan/atau berita acara KPU Provinsi atau KPU Kabupaten/Kota.', 5),
                    self::chart('Jumlah Penyelesaian Sengketa Berdasarkan Tahapan Pemilihan', 7, 'medium'),
                    self::chart('Rincian Penyelesaian Sengketa pada Pemilihan Kepala Daerah di Provinsi Lampung', 12, 'table', 'cream'),
                ],
            ],
        ];
    }

    /**
     * @return array{type: string, title: string, span: int, size: string, tone: string, chartType: string, columns: list<string>, rows: list<list<string|int|float>>}
     */
    private static function chart(string $title, int $span, string $size, string $tone = 'white', ?string $chartType = null): array
    {
        return [
            'type' => 'chart',
            'title' => $title,
            'span' => $span,
            'size' => $size,
            'tone' => $tone,
            'chartType' => $chartType ?? self::defaultChartType($title, $size),
            'columns' => ['Kategori', 'Jumlah'],
            'rows' => [],
        ];
    }

    private static function defaultChartType(string $title, string $size): string
    {
        if ($size === 'table') {
            return 'table';
        }

        if (mb_stripos($title, 'Tren') !== false) {
            return 'line';
        }

        if (mb_stripos($title, 'Jenis Kelamin') !== false) {
            return 'pie';
        }

        return 'bar';
    }

    /**
     * Upgrade a legacy chart block (label/value `data`) to the structured shape.
     *
     * @param  array<string, mixed>  $block
     * @return array<string, mixed>
     */
    private static function normalizeBlock(array $block): array
    {
        if (($block['type'] ?? null) !== 'chart') {
            return $block;
        }

        if (! array_key_exists('chartType', $block)) {
            $block['chartType'] = self::defaultChartType(
                is_string($block['title'] ?? null) ? $block['title'] : '',
                is_string($block['size'] ?? null) ? $block['size'] : '',
            );
        }

        $legacy = is_array($block['data'] ?? null) ? $block['data'] : [];
        $hasStructuredRows = array_key_exists('columns', $block)
            && array_key_exists('rows', $block)
            && is_array($block['rows'])
            && $block['rows'] !== [];

        if (! $hasStructuredRows && $legacy !== []) {
            $block['columns'] = ['Kategori', 'Jumlah'];
            $block['rows'] = array_values(array_map(
                static fn (array $point): array => [(string) ($point['label'] ?? ''), $point['value'] ?? 0],
                $legacy,
            ));
        } else {
            $block['columns'] ??= ['Kategori', 'Jumlah'];
            $block['rows'] ??= [];
        }

        return $block;
    }

    /**
     * @return array{type: string, title: string, body: string, span: int}
     */
    private static function note(string $body, int $span): array
    {
        return [
            'type' => 'note',
            'title' => '',
            'body' => $body,
            'span' => $span,
        ];
    }

    public function pageCount(): int
    {
        return array_sum(array_map(
            static fn (array $category): int => count($category['items']),
            $this->categories,
        ));
    }
}
