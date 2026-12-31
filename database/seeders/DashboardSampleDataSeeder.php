<?php

namespace Database\Seeders;

use App\Models\Dashboard;
use App\Models\DashboardContent;
use Illuminate\Database\Seeder;

/**
 * Populate DashboardContent (id=1) with realistic data modelled on the
 * "SATU DATA BAWASLU PROVINSI LAMPUNG" Looker Studio report, so every
 * chart and table on the public dashboard renders with content instead
 * of the empty "Error Konfigurasi Set Data" placeholder.
 *
 * Numbers are transcribed from the published report; a few per-wilayah
 * breakdowns that the report only shows partially are filled with
 * representative values consistent with the published totals.
 */
class DashboardSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $content = Dashboard::homepage()->toArray();

        foreach ($this->chartData() as $slug => $blocks) {
            foreach ($blocks as $index => $data) {
                if (! isset($content['pages'][$slug]['blocks'][$index])) {
                    continue;
                }

                $block = $content['pages'][$slug]['blocks'][$index];

                if (($block['type'] ?? null) !== 'chart') {
                    continue;
                }

                $block['chartType'] = $data['chartType'];
                $block['columns'] = $data['columns'];
                $block['rows'] = $data['rows'];

                $content['pages'][$slug]['blocks'][$index] = $block;
            }
        }

        DashboardContent::query()->updateOrCreate(
            ['id' => 1],
            ['content' => $content],
        );
    }

    /**
     * @return array<string, array<int, array{chartType: string, columns: list<string>, rows: list<list<string|int|float>>}>>
     */
    private function chartData(): array
    {
        return [
            'komisioner' => [
                0 => $this->chart('pie', ['Jabatan', 'Jumlah'], [
                    ['Ketua', 16], ['Anggota', 52],
                ]),
                1 => $this->chart('pie', ['Jenis Kelamin', 'Jumlah'], [
                    ['Laki-Laki', 60], ['Perempuan', 8],
                ]),
                2 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 7], ['Lampung Tengah', 5], ['Pesawaran', 5],
                    ['Lampung Timur', 5], ['Tanggamus', 5], ['Bandar Lampung', 5],
                    ['Lampung Selatan', 5], ['Lampung Utara', 5], ['Way Kanan', 5],
                    ['Lampung Barat', 3], ['Metro', 3], ['Tulang Bawang', 3],
                    ['Tulang Bawang Barat', 3], ['Pesisir Barat', 3], ['Pringsewu', 3],
                    ['Mesuji', 3],
                ]),
                3 => $this->chart('table', ['Wilayah', 'Ketua', 'Anggota', 'Jumlah'], [
                    ['Provinsi Lampung', 1, 6, 7], ['Lampung Tengah', 1, 4, 5],
                    ['Pesawaran', 1, 4, 5], ['Lampung Timur', 1, 4, 5],
                    ['Tanggamus', 1, 4, 5], ['Bandar Lampung', 1, 4, 5],
                    ['Lampung Selatan', 1, 4, 5], ['Lampung Utara', 1, 4, 5],
                    ['Way Kanan', 1, 4, 5], ['Lampung Barat', 1, 2, 3],
                    ['Metro', 1, 2, 3], ['Tulang Bawang', 1, 2, 3],
                    ['Tulang Bawang Barat', 1, 2, 3], ['Pesisir Barat', 1, 2, 3],
                    ['Pringsewu', 1, 2, 3], ['Mesuji', 1, 2, 3],
                ]),
            ],
            'sekretariat' => [
                0 => $this->chart('pie', ['Wilayah', 'Jumlah'], [
                    ['Bawaslu Provinsi', 51], ['Bawaslu Kabupaten/Kota', 254],
                ]),
                1 => $this->chart('pie', ['Jenis Kelamin', 'Jumlah'], [
                    ['Laki-Laki', 198], ['Perempuan', 107],
                ]),
                2 => $this->chart('pie', ['Jenis Pegawai', 'Jumlah'], [
                    ['PNS', 116], ['PPPK', 189],
                ]),
                3 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 51], ['Tanggamus', 20], ['Bandar Lampung', 20],
                    ['Pesawaran', 19], ['Metro', 18], ['Lampung Barat', 18],
                    ['Pesisir Barat', 18], ['Lampung Selatan', 17], ['Lampung Utara', 17],
                    ['Lampung Timur', 17], ['Way Kanan', 16], ['Mesuji', 16],
                    ['Lampung Tengah', 16], ['Tulang Bawang Barat', 15], ['Tulang Bawang', 14],
                    ['Pringsewu', 13],
                ]),
                4 => $this->chart('bar', ['Pendidikan', 'Jumlah'], [
                    ['SMP', 1], ['D-IV', 3], ['SMA', 14], ['D-III', 19],
                    ['S-2', 23], ['S-1', 245],
                ]),
                5 => $this->chart('bar', ['Jabatan', 'Jumlah'], [
                    ['Struktural', 23], ['Pelaksana', 68], ['Fungsional Tertentu', 214],
                ]),
                6 => $this->chart('table', ['Wilayah', 'Jumlah Pegawai'], [
                    ['Provinsi Lampung', 51], ['Tanggamus', 20], ['Bandar Lampung', 20],
                    ['Pesawaran', 19], ['Metro', 18], ['Lampung Barat', 18],
                    ['Pesisir Barat', 18], ['Lampung Selatan', 17], ['Lampung Utara', 17],
                    ['Lampung Timur', 17], ['Way Kanan', 16], ['Mesuji', 16],
                    ['Lampung Tengah', 16], ['Tulang Bawang Barat', 15], ['Tulang Bawang', 14],
                    ['Pringsewu', 13],
                ]),
            ],
            'dpt-pemilu-2024' => [
                0 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Jumlah Pemilih'], [
                    ['Lampung Tengah', 1020141], ['Lampung Timur', 822906], ['Lampung Selatan', 796779],
                    ['Bandar Lampung', 790125], ['Lampung Utara', 479467], ['Tanggamus', 451682],
                    ['Way Kanan', 346258], ['Pesawaran', 344903], ['Pringsewu', 318314],
                    ['Tulang Bawang', 306767], ['Lampung Barat', 223066], ['Tulang Bawang Barat', 220698],
                    ['Mesuji', 169997], ['Metro', 128370], ['Pesisir Barat', 119655],
                ]),
                1 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Jumlah TPS'], [
                    ['Lampung Tengah', 4071], ['Lampung Timur', 3178], ['Lampung Selatan', 3029],
                    ['Bandar Lampung', 2880], ['Lampung Utara', 1954], ['Tanggamus', 1887],
                    ['Way Kanan', 1490], ['Pesawaran', 1381], ['Tulang Bawang', 1307],
                    ['Pringsewu', 1209], ['Lampung Barat', 982], ['Tulang Bawang Barat', 842],
                    ['Mesuji', 663], ['Pesisir Barat', 490], ['Metro', 462],
                ]),
                2 => $this->chart('pie', ['Jenis Kelamin', 'Jumlah'], [
                    ['Laki-Laki', 3326334], ['Perempuan', 3212794],
                ]),
                3 => $this->chart('table', ['Kabupaten/Kota', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Pemilih Laki-Laki', 'Pemilih Perempuan', 'Total Pemilih'], [
                    ['Lampung Tengah', 28, 311, 4071, 518071, 502070, 1020141],
                    ['Lampung Timur', 24, 264, 3178, 417699, 405207, 822906],
                    ['Lampung Selatan', 17, 260, 3029, 404745, 392034, 796779],
                    ['Bandar Lampung', 20, 126, 2880, 395037, 395088, 790125],
                    ['Lampung Utara', 23, 247, 1954, 242031, 237436, 479467],
                    ['Tanggamus', 20, 302, 1887, 233325, 218357, 451682],
                    ['Way Kanan', 15, 227, 1490, 176638, 169620, 346258],
                    ['Pesawaran', 11, 148, 1381, 176324, 168579, 344903],
                    ['Tulang Bawang', 15, 151, 1307, 158336, 148431, 306767],
                    ['Pringsewu', 9, 131, 1209, 162658, 155656, 318314],
                    ['Lampung Barat', 15, 136, 982, 116059, 107007, 223066],
                    ['Tulang Bawang Barat', 9, 103, 842, 112023, 108675, 220698],
                    ['Mesuji', 7, 105, 663, 87452, 82545, 169997],
                    ['Pesisir Barat', 11, 118, 490, 62156, 57499, 119655],
                    ['Metro', 5, 22, 462, 63780, 64590, 128370],
                ]),
            ],
            'dpt-pemilihan-2024' => [
                0 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Jumlah Pemilih'], [
                    ['Lampung Tengah', 1001344], ['Lampung Timur', 823417], ['Lampung Selatan', 790716],
                    ['Bandar Lampung', 786182], ['Lampung Utara', 470052], ['Tanggamus', 453261],
                    ['Pesawaran', 347979], ['Way Kanan', 345599], ['Pringsewu', 321976],
                    ['Tulang Bawang', 309963], ['Lampung Barat', 222236], ['Tulang Bawang Barat', 220140],
                    ['Mesuji', 170255], ['Metro', 131482], ['Pesisir Barat', 121267],
                ]),
                1 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Jumlah TPS'], [
                    ['Lampung Tengah', 1998], ['Lampung Timur', 1621], ['Lampung Selatan', 1592],
                    ['Bandar Lampung', 1433], ['Lampung Utara', 1065], ['Tanggamus', 981],
                    ['Pesawaran', 760], ['Way Kanan', 711], ['Tulang Bawang', 670],
                    ['Pringsewu', 628], ['Lampung Barat', 518], ['Tulang Bawang Barat', 431],
                    ['Mesuji', 346], ['Pesisir Barat', 293], ['Metro', 235],
                ]),
                2 => $this->chart('pie', ['Jenis Kelamin', 'Jumlah'], [
                    ['Laki-Laki', 3304463], ['Perempuan', 3211406],
                ]),
                3 => $this->chart('table', ['Kabupaten/Kota', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Pemilih Laki-Laki', 'Pemilih Perempuan', 'Total Pemilih'], [
                    ['Lampung Tengah', 28, 311, 1998, 507012, 494332, 1001344],
                    ['Lampung Timur', 24, 264, 1621, 415749, 407668, 823417],
                    ['Lampung Selatan', 17, 260, 1592, 400575, 390141, 790716],
                    ['Bandar Lampung', 20, 126, 1433, 390858, 395324, 786182],
                    ['Lampung Utara', 23, 247, 1065, 236986, 233066, 470052],
                    ['Tanggamus', 20, 302, 981, 233872, 219389, 453261],
                    ['Pesawaran', 11, 148, 760, 177170, 170809, 347979],
                    ['Way Kanan', 15, 227, 711, 175962, 169637, 345599],
                    ['Tulang Bawang', 15, 151, 670, 159545, 150418, 309963],
                    ['Pringsewu', 9, 131, 628, 164241, 157735, 321976],
                    ['Lampung Barat', 15, 136, 518, 115433, 106803, 222236],
                    ['Tulang Bawang Barat', 9, 103, 431, 111529, 108611, 220140],
                    ['Mesuji', 7, 105, 346, 87466, 82789, 170255],
                    ['Pesisir Barat', 11, 118, 293, 62938, 58329, 121267],
                    ['Metro', 5, 22, 235, 65127, 66355, 131482],
                ]),
            ],
            'pdpb-semester-ii-2025' => [
                0 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Total Pemilih'], [
                    ['Lampung Tengah', 1038112], ['Lampung Timur', 844612], ['Lampung Selatan', 816428],
                    ['Bandar Lampung', 787886], ['Lampung Utara', 491765], ['Tanggamus', 465245],
                    ['Pesawaran', 366543], ['Way Kanan', 358422], ['Pringsewu', 330052],
                    ['Tulang Bawang', 320769], ['Tulang Bawang Barat', 228766], ['Lampung Barat', 227687],
                    ['Mesuji', 176586], ['Metro', 135407], ['Pesisir Barat', 124852],
                ]),
                1 => $this->chart('bar-horizontal', ['Kabupaten/Kota', 'Pemilih Baru', 'TMS'], [
                    ['Lampung Tengah', 46128, 20078], ['Lampung Selatan', 43637, 17380],
                    ['Bandar Lampung', 35205, 32566], ['Lampung Timur', 31388, 19696],
                    ['Lampung Utara', 29967, 6880], ['Pesawaran', 27483, 8919],
                    ['Tanggamus', 20466, 10559], ['Way Kanan', 14254, 3708],
                    ['Pringsewu', 13863, 4615], ['Tulang Bawang', 11026, 5020],
                    ['Tulang Bawang Barat', 8854, 3571], ['Mesuji', 6251, 2885],
                    ['Metro', 5941, 2305], ['Lampung Barat', 5683, 4370],
                    ['Pesisir Barat', 4371, 2425],
                ]),
                2 => $this->chart('pie', ['Jenis Kelamin', 'Jumlah'], [
                    ['Laki-Laki', 3405500], ['Perempuan', 3307632],
                ]),
                4 => $this->chart('table', ['Kabupaten/Kota', 'Laki-Laki', 'Perempuan', 'Pemilih Baru', 'TMS', 'Total Pemilih'], [
                    ['Lampung Tengah', 526067, 512045, 46128, 20078, 1038112],
                    ['Lampung Timur', 426601, 418011, 31388, 19696, 844612],
                    ['Lampung Utara', 248489, 243276, 29967, 6880, 491765],
                    ['Tanggamus', 239938, 225307, 20466, 10559, 465245],
                    ['Bandar Lampung', 391782, 396104, 35205, 32566, 787886],
                    ['Lampung Selatan', 412366, 404062, 43637, 17380, 816428],
                    ['Lampung Barat', 118194, 109493, 5683, 4370, 227687],
                    ['Tulang Bawang', 165398, 155371, 11026, 5020, 320769],
                    ['Way Kanan', 182346, 176076, 14254, 3708, 358422],
                    ['Pesisir Barat', 64813, 60039, 4371, 2425, 124852],
                    ['Pesawaran', 187323, 179220, 27483, 8919, 366543],
                    ['Tulang Bawang Barat', 116065, 112701, 8854, 3571, 228766],
                    ['Pringsewu', 168253, 161799, 13863, 4615, 330052],
                    ['Mesuji', 90714, 85872, 6251, 2885, 176586],
                    ['Metro', 67151, 68256, 5941, 2305, 135407],
                ]),
            ],
            'pdpb-2026' => [
                0 => $this->chart('bar', ['Triwulan', 'Pemilih Baru', 'TMS'], [
                    ['TW I', 90054, 69052], ['TW II', 69199, 21549],
                    ['TW III', 93443, 67605], ['TW IV', 60168, 17877],
                ]),
                2 => $this->chart('line', ['Triwulan', 'DPB Akhir'], [
                    ['TW I', 6734134], ['TW II', 6781784], ['TW III', 6807622], ['TW IV', 6849913],
                ]),
                3 => $this->chart('table', ['Triwulan', 'DPB Awal', 'Pemilih Baru', 'TMS', 'DPB Akhir', 'Perubahan'], [
                    ['TW I', 6713132, 90054, 69052, 6734134, 21002],
                    ['TW II', 6734134, 69199, 21549, 6781784, 47650],
                    ['TW III', 6781784, 93443, 67605, 6807622, 25838],
                    ['TW IV', 6807622, 60168, 17877, 6849913, 42291],
                ]),
                4 => $this->chart('table', ['Triwulan', 'Kab/Kota', 'DPB Awal', 'Pemilih Baru', 'TMS', 'DPB Akhir', 'Perubahan'], [
                    ['TW I', 'Pesisir Barat', 124852, 1804, 1515, 125141, 289],
                    ['TW I', 'Lampung Tengah', 1038112, 12674, 8914, 1041872, 3760],
                    ['TW I', 'Tanggamus', 465245, 5266, 4765, 465746, 501],
                    ['TW I', 'Lampung Timur', 844612, 9597, 7294, 846915, 2303],
                    ['TW I', 'Lampung Utara', 491765, 7518, 5389, 493894, 2129],
                    ['TW I', 'Lampung Selatan', 816428, 11232, 7311, 820349, 3921],
                    ['TW I', 'Way Kanan', 358422, 3223, 3939, 357706, -716],
                    ['TW I', 'Metro', 135407, 1903, 1385, 135925, 518],
                    ['TW I', 'Pringsewu', 330052, 3805, 2776, 331081, 1029],
                    ['TW I', 'Tulang Bawang Barat', 228766, 2942, 2662, 229046, 280],
                    ['TW I', 'Bandar Lampung', 787886, 12843, 11071, 789658, 1772],
                    ['TW I', 'Pesawaran', 366543, 5631, 3004, 369170, 2627],
                    ['TW I', 'Tulang Bawang', 320769, 6137, 4294, 322612, 1843],
                    ['TW I', 'Lampung Barat', 227687, 2808, 2626, 227869, 182],
                    ['TW I', 'Mesuji', 176586, 2671, 2107, 177150, 564],
                ]),
            ],
            'partisipasi-masyarakat' => [
                0 => $this->chart('bar-horizontal', ['Program', 'Jumlah'], [
                    ['Forum Warga', 189], ['Kerjasama Perguruan Tinggi', 23],
                    ['Kampung Pengawasan', 23], ['P2P', 20],
                    ['Pojok Pengawasan', 20], ['Saka Adhyasta', 16],
                ]),
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Lampung Selatan', 85], ['Provinsi Lampung', 36], ['Pringsewu', 36],
                    ['Tulang Bawang', 25], ['Pesisir Barat', 23], ['Lampung Utara', 20],
                    ['Tanggamus', 9], ['Metro', 9], ['Tulang Bawang Barat', 8],
                    ['Way Kanan', 8], ['Bandar Lampung', 8], ['Lampung Timur', 5],
                    ['Lampung Tengah', 5], ['Pesawaran', 5], ['Mesuji', 5], ['Lampung Barat', 4],
                ]),
                2 => $this->chart('bar', ['Level Pengembangan', 'Jumlah'], [
                    ['Level 1 - Terlatih', 195], ['Level 2 - Terbentuk', 30],
                    ['Level 3 - Berfungsi', 43], ['Level 4 - Bergerak', 3],
                ]),
                3 => $this->chart('table', ['Wilayah', 'Terlatih', 'Terbentuk', 'Berfungsi', 'Bergerak'], [
                    ['Lampung Selatan', 79, 2, 3, 0], ['Pringsewu', 30, 2, 3, 0],
                    ['Provinsi Lampung', 20, 6, 2, 3], ['Tulang Bawang', 21, 1, 3, 0],
                    ['Pesisir Barat', 14, 3, 3, 0], ['Lampung Utara', 8, 2, 3, 0],
                    ['Tanggamus', 3, 2, 4, 0], ['Bandar Lampung', 5, 0, 3, 0],
                    ['Metro', 4, 1, 3, 0], ['Tulang Bawang Barat', 3, 1, 4, 0],
                    ['Way Kanan', 4, 0, 4, 0], ['Lampung Tengah', 0, 4, 1, 0],
                    ['Pesawaran', 2, 2, 1, 0], ['Lampung Barat', 1, 3, 0, 0],
                ]),
                5 => $this->chart('table', ['Wilayah', 'Forum Warga', 'Kampung Pengawasan', 'Kerjasama Perguruan Tinggi', 'P2P', 'Pojok Pengawasan', 'Saka Adhyasta'], [
                    ['Lampung Selatan', 80, 2, 0, 1, 1, 1], ['Provinsi Lampung', 20, 0, 9, 1, 5, 1],
                    ['Pringsewu', 28, 3, 2, 1, 1, 1], ['Tulang Bawang', 22, 1, 0, 1, 0, 1],
                    ['Pesisir Barat', 14, 1, 2, 2, 3, 1], ['Lampung Utara', 8, 2, 1, 1, 7, 1],
                    ['Metro', 4, 1, 1, 1, 1, 1], ['Tanggamus', 3, 2, 0, 3, 0, 1],
                    ['Bandar Lampung', 2, 1, 3, 1, 0, 1], ['Tulang Bawang Barat', 2, 3, 1, 1, 0, 1],
                    ['Way Kanan', 1, 1, 3, 2, 0, 1], ['Lampung Tengah', 1, 2, 0, 1, 0, 1],
                    ['Lampung Timur', 1, 1, 0, 1, 1, 1], ['Mesuji', 1, 1, 0, 1, 1, 1],
                ]),
            ],
            'mou' => [
                0 => $this->chart('bar', ['Tahun', 'Jumlah Dokumen'], [
                    ['2022', 43], ['2023', 5], ['2024', 4], ['2025', 1],
                ]),
                1 => $this->chart('bar', ['Tahun', 'Jumlah Dokumen'], [
                    ['2021', 3], ['2022', 2], ['2023', 1], ['2024', 1], ['2025', 0], ['2026', 1],
                ]),
                2 => $this->chart('table', ['Judul Dokumen', 'Instansi Pihak Kedua'], [
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Komisi Informasi Provinsi Lampung'],
                    ['Perjanjian Kerja Sama Bawaslu Provinsi Lampung', 'Pascasarjana Universitas Bandar Lampung'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Gerakan Mahasiswa Kristen Indonesia Lampung'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Badan Koordinasi Himpunan Mahasiswa Islam'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Kesatuan Aksi Mahasiswa Muslim Indonesia'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'DPD Komite Nasional Pemuda Indonesia'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Dewan Pimpinan Daerah Ikatan Mahasiswa'],
                    ['Nota Kesepahaman Bawaslu Provinsi Lampung', 'Komisi Penyiaran Indonesia Daerah Lampung'],
                    ['Perjanjian Kerja Sama Bawaslu Provinsi Lampung', 'Dinas Kependudukan dan Pencatatan Sipil'],
                    ['Perjanjian Kerja Sama Fakultas Ilmu Sosial', 'Fakultas Ilmu Sosial dan Ilmu Politik (FISIP)'],
                ]),
                3 => $this->chart('table', ['Judul Dokumen', 'Instansi Pihak Pertama'], [
                    ['Nota Kesepahaman', 'Institut Agama Islam Negeri Metro'],
                    ['Perjanjian Kerja Sama', 'Lembaga Penyiaran Publik Radio Republik Indonesia'],
                    ['Perjanjian Kerja Sama Fakultas Ilmu Sosial', 'Fakultas Ilmu Sosial dan Ilmu Politik'],
                    ['Perjanjian Kerja Sama Prodi Pemikiran Politik', 'Universitas Islam Negeri (UIN) Raden Intan'],
                    ['Nota Kesepahaman Rumah Perempuan dan Anak', 'Rumah Perempuan dan Anak (RPA) Provinsi'],
                    ['Perjanjian Kerja Sama Fakultas Syariah', 'Universitas Islam Negeri (UIN) Raden Intan'],
                ]),
            ],
            'php-phpu' => [
                0 => $this->chart('pie', ['Jenis', 'Jumlah'], [
                    ['PHP', 25], ['PHPU', 18],
                ]),
                1 => $this->chart('bar', ['Tahun', 'Jumlah'], [
                    ['2011', 5], ['2012', 3], ['2013', 1], ['2014', 11], ['2016', 2],
                    ['2018', 2], ['2019', 5], ['2021', 5], ['2024', 3], ['2025', 6],
                ]),
                2 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 20], ['Kab. Pesisir Barat', 4], ['Kab. Tulang Bawang', 3],
                    ['Kab. Pringsewu', 3], ['Kab. Mesuji', 3], ['Kab. Pesawaran', 2],
                    ['Kab. Lampung Selatan', 2], ['Kota Bandar Lampung', 2], ['Kab. Tulang Bawang Barat', 1],
                    ['Kab. Tanggamus', 1], ['Kab. Lampung Utara', 1], ['Kab. Lampung Tengah', 1],
                ]),
                3 => $this->chart('bar-horizontal', ['Jenis Amar Putusan', 'Jumlah'], [
                    ['Tidak Dapat Diterima', 17], ['Ditolak', 17], ['Mengabulkan Sebagian', 2],
                    ['Ditarik Kembali', 2], ['Tidak Berwenang', 1], ['Menolak Seluruhnya', 1],
                    ['Sela / Provisi', 1], ['Gugur', 1],
                ]),
                4 => $this->chart('table', ['Tahun', 'Wilayah', 'Jenis', 'Jenis Amar Putusan'], [
                    ['2011', 'Kab. Pringsewu', 'PHP', 'Ditolak'],
                    ['2011', 'Kab. Mesuji', 'PHP', 'Ditolak'],
                    ['2011', 'Kab. Tulang Bawang Barat', 'PHP', 'Ditolak'],
                    ['2012', 'Kab. Tulang Bawang', 'PHP', 'Tidak Dapat Diterima'],
                    ['2012', 'Kab. Tanggamus', 'PHP', 'Ditolak'],
                    ['2013', 'Kab. Lampung Utara', 'PHP', 'Menolak Seluruhnya'],
                    ['2014', 'Provinsi Lampung', 'PHPU', 'Tidak Dapat Diterima'],
                    ['2014', 'Provinsi Lampung', 'PHPU', 'Ditolak'],
                    ['2014', 'Provinsi Lampung', 'PHPU', 'Mengabulkan Sebagian'],
                    ['2014', 'Kab. Pesisir Barat', 'PHP', 'Ditolak'],
                ]),
            ],
            'jdih' => [
                0 => $this->chart('pie', ['Keterangan', 'Jumlah'], [
                    ['Berlaku', 9], ['Tidak Berlaku', 7],
                ]),
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Berlaku', 'Tidak Berlaku'], [
                    ['Provinsi Lampung', 1, 3], ['Bandar Lampung', 1, 2], ['Way Kanan', 1, 1],
                    ['Lampung Utara', 1, 1], ['Tulang Bawang', 1, 0], ['Lampung Selatan', 1, 0],
                    ['Tanggamus', 1, 0], ['Lampung Tengah', 1, 0], ['Lampung Barat', 1, 0],
                ]),
                2 => $this->chart('bar', ['Tahun', 'Jumlah'], [
                    ['2022', 3], ['2023', 3], ['2025', 1], ['2026', 9],
                ]),
                3 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 4], ['Bandar Lampung', 3], ['Way Kanan', 2],
                    ['Lampung Utara', 2], ['Tulang Bawang', 1], ['Lampung Selatan', 1],
                    ['Tanggamus', 1], ['Lampung Tengah', 1], ['Lampung Barat', 1],
                ]),
                4 => $this->chart('table', ['Tahun', 'Wilayah', 'Keterangan'], [
                    ['2022', 'Bandar Lampung', 'Tidak Berlaku'],
                    ['2022', 'Provinsi Lampung', 'Tidak Berlaku'],
                    ['2022', 'Provinsi Lampung', 'Tidak Berlaku'],
                    ['2023', 'Lampung Utara', 'Tidak Berlaku'],
                    ['2023', 'Provinsi Lampung', 'Tidak Berlaku'],
                    ['2023', 'Way Kanan', 'Tidak Berlaku'],
                    ['2025', 'Bandar Lampung', 'Tidak Berlaku'],
                    ['2026', 'Lampung Tengah', 'Berlaku'],
                    ['2026', 'Bandar Lampung', 'Berlaku'],
                    ['2026', 'Lampung Selatan', 'Berlaku'],
                    ['2026', 'Lampung Utara', 'Berlaku'],
                    ['2026', 'Tulang Bawang', 'Berlaku'],
                    ['2026', 'Way Kanan', 'Berlaku'],
                    ['2026', 'Tanggamus', 'Berlaku'],
                    ['2026', 'Lampung Barat', 'Berlaku'],
                    ['2026', 'Provinsi Lampung', 'Berlaku'],
                ]),
            ],
            'berita-2026' => [
                0 => $this->chart('line', ['Bulan', 'Jumlah'], [
                    ['Jan 2026', 472], ['Feb 2026', 567], ['Mar 2026', 390], ['Apr 2026', 852],
                    ['Mei 2026', 1000], ['Jun 2026', 887], ['Jul 2026', 1208], ['Agu 2026', 1273],
                    ['Sep 2026', 1055], ['Okt 2026', 2047], ['Nov 2026', 37],
                ]),
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Tulang Bawang', 2286], ['Lampung Tengah', 1773], ['Tulang Bawang Barat', 953],
                    ['Provinsi Lampung', 874], ['Metro', 696], ['Lampung Utara', 465],
                    ['Bandar Lampung', 428], ['Pringsewu', 421], ['Lampung Selatan', 325],
                    ['Lampung Barat', 287], ['Way Kanan', 278], ['Pesisir Barat', 240],
                    ['Pesawaran', 222], ['Lampung Timur', 183], ['Tanggamus', 181], ['Mesuji', 176],
                ]),
                2 => $this->chart('bar', ['Triwulan', 'Jumlah'], [
                    ['TW 1', 1429], ['TW 2', 2739], ['TW 3', 3536], ['TW 4', 2084],
                ]),
                3 => $this->chart('table', ['Wilayah', 'Jumlah Publikasi'], [
                    ['Tulang Bawang', 2286], ['Lampung Tengah', 1773], ['Tulang Bawang Barat', 953],
                    ['Provinsi Lampung', 874], ['Metro', 696], ['Lampung Utara', 465],
                    ['Bandar Lampung', 428], ['Pringsewu', 421], ['Lampung Selatan', 325],
                    ['Lampung Barat', 287], ['Way Kanan', 278], ['Pesisir Barat', 240],
                    ['Pesawaran', 222], ['Lampung Timur', 183], ['Tanggamus', 181], ['Mesuji', 176],
                ]),
            ],
            'media-sosial-2026' => [
                0 => $this->chart('line', ['Bulan', 'Jumlah'], [
                    ['Jan 2026', 543], ['Feb 2026', 576], ['Mar 2026', 601], ['Apr 2026', 925],
                    ['Mei 2026', 1136], ['Jun 2026', 1078], ['Jul 2026', 1422], ['Agu 2026', 1589],
                    ['Sep 2026', 1200], ['Okt 2026', 2261],
                ]),
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 2009], ['Lampung Selatan', 1245], ['Tulang Bawang', 1054],
                    ['Bandar Lampung', 823], ['Mesuji', 709], ['Tulang Bawang Barat', 641],
                    ['Pesawaran', 581], ['Lampung Tengah', 547], ['Lampung Barat', 547],
                    ['Lampung Utara', 529], ['Tanggamus', 514], ['Lampung Timur', 468],
                    ['Way Kanan', 428], ['Metro', 426], ['Pesisir Barat', 410], ['Pringsewu', 400],
                ]),
                2 => $this->chart('bar', ['Triwulan', 'Jumlah'], [
                    ['TW 1', 1720], ['TW 2', 3140], ['TW 3', 4210], ['TW 4', 2261],
                ]),
                3 => $this->chart('table', ['Wilayah', 'Jumlah Publikasi'], [
                    ['Provinsi Lampung', 2009], ['Lampung Selatan', 1245], ['Tulang Bawang', 1054],
                    ['Bandar Lampung', 823], ['Mesuji', 709], ['Tulang Bawang Barat', 641],
                    ['Pesawaran', 581], ['Lampung Tengah', 547], ['Lampung Barat', 547],
                    ['Lampung Utara', 529], ['Tanggamus', 514], ['Lampung Timur', 468],
                    ['Way Kanan', 428], ['Metro', 426], ['Pesisir Barat', 410], ['Pringsewu', 400],
                ]),
            ],
            'permohonan-informasi-publik' => [
                0 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 17], ['Kota Metro', 12], ['Kota Bandar Lampung', 11],
                    ['Kab. Pesawaran', 10], ['Kab. Lampung Tengah', 9], ['Kab. Lampung Selatan', 9],
                    ['Kab. Lampung Timur', 8], ['Kab. Tanggamus', 7], ['Kab. Tulang Bawang', 7],
                    ['Kab. Lampung Utara', 7], ['Kab. Mesuji', 7], ['Kab. Lampung Barat', 6],
                    ['Kab. Way Kanan', 6], ['Kab. Pesisir Barat', 6], ['Kab. Tulang Bawang Barat', 5],
                    ['Kab. Pringsewu', 5],
                ]),
                1 => $this->chart('bar', ['Tahun', 'Jumlah'], [
                    ['2024', 67], ['2025', 18], ['2026', 47],
                ]),
                3 => $this->chart('pie', ['Status', 'Jumlah'], [
                    ['Diberikan', 124], ['Tidak Dapat Diberikan', 5], ['Diberikan Sebagian', 3],
                ]),
                4 => $this->chart('bar', ['Tahun', 'Diberikan', 'Tidak Dapat Diberikan', 'Diberikan Sebagian'], [
                    ['2024', 64, 3, 0], ['2025', 15, 1, 2], ['2026', 45, 1, 1],
                ]),
            ],
            'pelanggaran-pemilu-2024' => [
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Laporan Registrasi', 'Temuan Registrasi'], [
                    ['Tanggamus', 6, 1], ['Lampung Timur', 5, 6], ['Lampung Selatan', 4, 4],
                    ['Bandar Lampung', 3, 4], ['Pringsewu', 3, 2], ['Mesuji', 3, 1],
                    ['Lampung Barat', 3, 0], ['Lampung Tengah', 2, 6], ['Pesawaran', 2, 6],
                    ['Lampung Utara', 2, 1], ['Way Kanan', 2, 1], ['Pesisir Barat', 1, 5],
                    ['Provinsi Lampung', 1, 0],
                ]),
                2 => $this->chart('bar-horizontal', ['Wilayah', 'Laporan Registrasi', 'Laporan Tidak Registrasi'], [
                    ['Tanggamus', 6, 1], ['Lampung Timur', 5, 4], ['Lampung Selatan', 4, 5],
                    ['Mesuji', 3, 5], ['Pringsewu', 3, 3], ['Lampung Barat', 3, 4],
                    ['Bandar Lampung', 3, 0], ['Pesawaran', 2, 1], ['Lampung Utara', 2, 3],
                    ['Way Kanan', 2, 2], ['Lampung Tengah', 2, 7], ['Pesisir Barat', 1, 4],
                    ['Provinsi Lampung', 1, 3],
                ]),
                3 => $this->chart('bar-horizontal', ['Wilayah', 'Pelanggaran', 'Bukan Pelanggaran'], [
                    ['Pesisir Barat', 5, 1], ['Lampung Timur', 5, 6], ['Lampung Tengah', 4, 4],
                    ['Bandar Lampung', 4, 3], ['Tanggamus', 3, 4], ['Pesawaran', 3, 5],
                    ['Lampung Utara', 2, 1], ['Lampung Selatan', 2, 6], ['Lampung Barat', 2, 1],
                    ['Provinsi Lampung', 1, 0], ['Way Kanan', 1, 2], ['Mesuji', 1, 3],
                    ['Pringsewu', 0, 5],
                ]),
                6 => $this->chart('bar-horizontal', ['Wilayah', 'Administrasi', 'Kode Etik', 'Pidana', 'Hukum Lain'], [
                    ['Lampung Tengah', 0, 2, 0, 2], ['Lampung Timur', 1, 2, 2, 0],
                    ['Lampung Selatan', 0, 2, 0, 0], ['Pesisir Barat', 0, 1, 1, 3],
                    ['Pesawaran', 1, 0, 0, 1], ['Mesuji', 0, 0, 0, 1],
                    ['Tanggamus', 0, 1, 2, 0], ['Lampung Barat', 0, 2, 0, 0],
                ]),
                8 => $this->chart('table', ['Wilayah', 'Penerimaan', 'Diregistrasi', 'Pelanggaran', 'Bukan Pelanggaran', 'Administrasi', 'Kode Etik', 'Pidana', 'Hukum Lain'], [
                    ['Lampung Tengah', 15, 8, 4, 4, 0, 2, 0, 2],
                    ['Lampung Timur', 15, 11, 5, 6, 1, 2, 2, 0],
                    ['Lampung Selatan', 13, 8, 2, 6, 0, 2, 0, 0],
                    ['Pesisir Barat', 10, 6, 5, 1, 0, 1, 1, 3],
                    ['Pesawaran', 9, 8, 3, 5, 1, 0, 0, 1],
                    ['Mesuji', 9, 4, 1, 3, 0, 0, 0, 1],
                    ['Pringsewu', 8, 5, 0, 5, 0, 0, 0, 0],
                    ['Tanggamus', 8, 7, 3, 4, 0, 1, 2, 0],
                    ['Lampung Barat', 7, 3, 2, 1, 0, 2, 0, 0],
                ]),
            ],
            'pelanggaran-pemilihan-2024' => [
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Laporan Registrasi', 'Temuan Registrasi'], [
                    ['Lampung Tengah', 12, 5], ['Lampung Selatan', 9, 4], ['Way Kanan', 7, 0],
                    ['Tulang Bawang', 7, 2], ['Pesawaran', 6, 2], ['Lampung Timur', 5, 0],
                    ['Pesisir Barat', 4, 5], ['Lampung Utara', 4, 0], ['Tanggamus', 3, 3],
                    ['Mesuji', 2, 2], ['Metro', 2, 1], ['Pringsewu', 1, 2],
                    ['Bandar Lampung', 0, 1], ['Tulang Bawang Barat', 0, 1],
                ]),
                2 => $this->chart('bar-horizontal', ['Wilayah', 'Laporan Registrasi', 'Laporan Tidak Registrasi'], [
                    ['Lampung Tengah', 12, 4], ['Lampung Selatan', 9, 7], ['Tulang Bawang', 7, 0],
                    ['Way Kanan', 7, 2], ['Pesawaran', 6, 12], ['Lampung Timur', 5, 6],
                    ['Lampung Utara', 4, 2], ['Pesisir Barat', 4, 5], ['Tanggamus', 3, 0],
                    ['Mesuji', 2, 1], ['Metro', 2, 4], ['Pringsewu', 1, 0], ['Lampung Barat', 0, 2],
                ]),
                3 => $this->chart('bar-horizontal', ['Wilayah', 'Pelanggaran', 'Bukan Pelanggaran'], [
                    ['Lampung Tengah', 9, 8], ['Pesisir Barat', 6, 3], ['Tulang Bawang', 5, 4],
                    ['Lampung Selatan', 4, 9], ['Lampung Utara', 2, 2], ['Mesuji', 2, 2],
                    ['Pesawaran', 2, 6], ['Pringsewu', 2, 1], ['Tanggamus', 1, 5],
                    ['Bandar Lampung', 1, 0], ['Way Kanan', 1, 6], ['Metro', 1, 2],
                    ['Tulang Bawang Barat', 1, 0], ['Lampung Timur', 0, 5],
                ]),
                6 => $this->chart('bar-horizontal', ['Wilayah', 'Administrasi', 'Kode Etik', 'Pidana', 'Hukum Lain'], [
                    ['Lampung Tengah', 0, 2, 1, 8], ['Lampung Selatan', 0, 0, 0, 4],
                    ['Pesawaran', 1, 0, 1, 1], ['Pesisir Barat', 0, 2, 0, 4],
                    ['Lampung Timur', 0, 0, 0, 0], ['Tulang Bawang', 0, 0, 2, 3],
                    ['Way Kanan', 0, 0, 0, 1], ['Metro', 0, 0, 1, 0],
                    ['Lampung Utara', 0, 0, 0, 2], ['Tanggamus', 0, 0, 1, 1],
                ]),
                8 => $this->chart('table', ['Wilayah', 'Penerimaan', 'Diregistrasi', 'Pelanggaran', 'Bukan Pelanggaran', 'Administrasi', 'Kode Etik', 'Pidana', 'Hukum Lain'], [
                    ['Lampung Tengah', 21, 17, 9, 8, 0, 2, 1, 8],
                    ['Lampung Selatan', 20, 13, 4, 9, 0, 0, 0, 4],
                    ['Pesawaran', 20, 8, 2, 6, 1, 0, 1, 1],
                    ['Pesisir Barat', 14, 9, 6, 3, 0, 2, 0, 4],
                    ['Lampung Timur', 11, 5, 0, 5, 0, 0, 0, 0],
                    ['Tulang Bawang', 9, 9, 5, 4, 0, 0, 2, 3],
                    ['Way Kanan', 9, 7, 1, 6, 0, 0, 0, 1],
                    ['Metro', 7, 3, 1, 2, 0, 0, 1, 0],
                    ['Lampung Utara', 6, 4, 2, 2, 0, 0, 0, 2],
                    ['Tanggamus', 6, 6, 1, 5, 0, 0, 1, 1],
                ]),
            ],
            'sengketa-pemilu' => [
                0 => $this->chart('bar', ['Tahun', 'Jumlah'], [
                    ['2019', 20], ['2024', 5],
                ]),
                1 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Provinsi Lampung', 5], ['Kab. Pringsewu', 3], ['Kab. Pesisir Barat', 3],
                    ['Kab. Tanggamus', 2], ['Kab. Pesawaran', 2], ['Kab. Tulang Bawang', 2],
                    ['Kab. Lampung Selatan', 2], ['Kab. Lampung Timur', 2], ['Kab. Mesuji', 1],
                    ['Kab. Way Kanan', 1], ['Kota Metro', 1], ['Kota Bandar Lampung', 1],
                ]),
                3 => $this->chart('bar-horizontal', ['Tahapan Pemilu', 'Jumlah'], [
                    ['Tahapan Daftar Calon Sementara (DCS)', 10], ['Tahapan Daftar Calon Tetap (DCT)', 6],
                    ['Tahapan Laporan Awal Dana Kampanye (LADK)', 4], ['Penetapan Daftar Calon Tetap (DCT) - PSPP', 2],
                    ['Penyampaian LADK - PSPP', 2], ['Tahapan Kampanye - PSAP', 1],
                ]),
                6 => $this->chart('table', ['Tahun', 'Wilayah', 'Pemohon', 'Proses Penyelesaian', 'Putusan'], [
                    ['2019', 'Kab. Tulang Bawang', 'Partai Berkarya', 'Adjudikasi', 'Sepakat Keterwakilan Perempuan'],
                    ['2019', 'Kab. Pringsewu', 'PDI Perjuangan', 'Mediasi', 'Sepakat di Mediasi'],
                    ['2019', 'Provinsi Lampung', 'Partai Kebangkitan Bangsa (PKB)', 'Mediasi', 'Sepakat di Mediasi'],
                    ['2019', 'Kota Bandar Lampung', 'Partai Solidaritas Indonesia (PSI)', 'Adjudikasi', 'Koreksi Bawaslu RI'],
                    ['2019', 'Kab. Tanggamus', 'Partai Gerindra', 'Adjudikasi', 'Sepakat di Adjudikasi'],
                    ['2019', 'Kab. Lampung Selatan', 'Partai Persatuan Pembangunan (PPP)', 'Mediasi', 'Sepakat di Mediasi'],
                    ['2019', 'Provinsi Lampung', 'Partai Amanat Nasional (PAN)', 'Mediasi', 'Sepakat di Mediasi'],
                    ['2019', 'Provinsi Lampung', 'Partai Amanat Nasional (PAN)', 'Mediasi', 'Sepakat di Mediasi'],
                    ['2019', 'Kab. Pesisir Barat', 'PDI Perjuangan', 'Adjudikasi', 'Sepakat di Adjudikasi'],
                    ['2019', 'Kab. Pesisir Barat', 'Partai Demokrat', 'Adjudikasi', 'Koreksi Bawaslu RI'],
                ]),
            ],
            'sengketa-pemilihan' => [
                1 => $this->chart('bar', ['Tahun', 'Jumlah'], [
                    ['2020', 3], ['2024', 3], ['2025', 1],
                ]),
                2 => $this->chart('bar-horizontal', ['Wilayah', 'Jumlah'], [
                    ['Lampung Tengah', 2], ['Lampung Selatan', 1], ['Pesawaran', 1],
                    ['Pringsewu', 1], ['Lampung Timur', 1], ['Bandar Lampung', 1],
                ]),
                4 => $this->chart('bar-horizontal', ['Tahapan Pemilihan', 'Jumlah'], [
                    ['Pendaftaran Bakal Pasangan Calon - PSPP', 2], ['Kampanye - PSAP', 2],
                    ['Penetapan Pasangan Calon', 2], ['Penetapan Bakal Pasangan Calon Perseorangan', 1],
                ]),
                5 => $this->chart('table', ['Tahun', 'Wilayah', 'Tahapan', 'Objek Permohonan', 'Putusan'], [
                    ['2020', 'Bandar Lampung', 'Penetapan Bakal Pasangan Calon Perseorangan', 'Surat Hasil Rekapitulasi Dukungan Calon Perseorangan', 'Menolak permohonan untuk seluruhnya'],
                    ['2020', 'Lampung Selatan', 'Penetapan Pasangan Calon', 'SK KPU Penetapan Pasangan Calon Bupati', 'Menerima permohonan untuk seluruhnya'],
                    ['2020', 'Lampung Tengah', 'Penetapan Pasangan Calon', 'SK KPU Penetapan Pasangan Calon Bupati', 'Menolak permohonan untuk seluruhnya'],
                    ['2024', 'Lampung Timur', 'Pendaftaran Bakal Pasangan Calon - PSPP', 'Tanda Terima Pengembalian Berkas Pendaftaran', 'Putusan Gugur'],
                    ['2024', 'Lampung Tengah', 'Kampanye - PSAP', 'Penimpaan APK Pasangan Calon Nomor Urut 2', 'Putusan Pengawas Pemilihan'],
                ]),
            ],
        ];
    }

    /**
     * @param  list<string>  $columns
     * @param  list<list<string|int|float>>  $rows
     * @return array{chartType: string, columns: list<string>, rows: list<list<string|int|float>>}
     */
    private function chart(string $chartType, array $columns, array $rows): array
    {
        return [
            'chartType' => $chartType,
            'columns' => $columns,
            'rows' => $rows,
        ];
    }
}
