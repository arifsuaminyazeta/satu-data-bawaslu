# Desain: Upload Excel/CSV → Grafik & Tabel Otomatis

**Tanggal:** 2026-12-31
**Project:** satu-data-bawaslu (Satu Data Bawaslu Provinsi Lampung)

## Maksud & alasan

Bawaslu Provinsi Lampung menjalankan (self-hosted) portal "Satu Data" versi
Laravel yang meniru dashboard Google Looker Studio mereka. Saat ini admin
mengisi data tiap grafik dengan **mengetik manual** baris `Nama | angka` di
`/admin`. Tujuan fitur ini: admin cukup **mengupload file Excel/CSV per grafik**,
lalu data otomatis menjadi grafik (batang/pie/garis) dan tabel yang tampil
seperti Looker — tanpa ketergantungan Google, seluruh data tetap di server
Bawaslu.

## Tujuan (goals)

- Tombol **Upload Excel/CSV per grafik** di editor admin yang mengurai file jadi data grafik.
- Dukungan **multi-kolom / multi-seri**: baris pertama = header, baris berikutnya = data.
- **Pilihan tipe per grafik**: batang, batang horizontal, pie, garis, tabel.
- Render grafik nyata dengan **Chart.js** di halaman publik maupun pratinjau admin.
- **Pratinjau sebelum simpan**; isian manual tetap tersedia sebagai cadangan.
- Data tetap tersimpan di `dashboard_contents` (JSON). Tidak ada koneksi ke Google.

## Bukan tujuan (non-goals)

- Bukan upload satu workbook per halaman (sudah diputuskan: **per-chart**).
- Tidak menyambungkan PostgreSQL langsung ke Looker Studio.
- Tidak mengubah model otentikasi (role admin sudah ada).
- Tidak menambah tabel database baru (pakai penyimpanan JSON yang ada).
- Bukan membangun BI tool generik; struktur 18 halaman tetap seperti sekarang.

## Anti-tujuan (dianggap gagal walau "jalan")

- Membocorkan data/DB ke layanan cloud eksternal.
- Merusak layout 18 halaman atau konten yang sudah tersimpan.
- Memaksa admin mempelajari aturan penamaan sheet yang rumit.

## Kendala (constraints)

- Laravel 13 / PHP 8.3; Blade + Tailwind 4 + Vite 8; **tanpa framework JS**.
- PostgreSQL; konten di satu baris JSON `dashboard_contents` (id = 1).
- CLAUDE.md: ikuti konvensi Laravel, jalankan Pint, tulis test PHPUnit, dilarang menambah dependency tanpa izin. **Disetujui user:** `phpoffice/phpspreadsheet` (baca Excel/CSV) + `chart.js` (render grafik).
- Pratinjau langsung sudah ada, berbasis atribut `data-preview-*` di `resources/views/dashboard/partials/report-page.blade.php` dan `resources/js/app.js`.
- Data pemerintahan: semua tetap on-premise.

## Pendekatan yang dipertimbangkan

- **A — Minimal (ditolak user):** pertahankan bar+tabel yang ada, upload hanya mengisi `label | nilai` 2 kolom. Cepat, tapi tidak menyerupai Looker (pie jenis kelamin, garis tren).
- **B — Lengkap (DIPILIH):** tambah Chart.js + model data multi-seri + upload per-chart + pilihan tipe. Menyerupai Looker, kerja lebih banyak.
- **C — Ganti penyimpanan ke tabel ternormalisasi (ditolak):** perubahan besar tanpa manfaat nyata; penyimpanan JSON sudah jalan dan tetap mudah diedit admin.

**Dipilih B.** Alasan tak pilih A: tidak memenuhi tampilan Looker. Alasan tak pilih C: churn skema tak perlu; JSON sudah memadai.

## Model data (keputusan)

Perluas tiap blok `chart` dari `data: [{label, value}]` menjadi:

```php
[
    'type'      => 'chart',
    'title'     => string,
    'span'      => int,            // layout lama, dipertahankan
    'size'      => string,         // layout lama, dipertahankan
    'tone'      => string,         // layout lama, dipertahankan
    'chartType' => 'bar'|'bar-horizontal'|'pie'|'line'|'table',
    'columns'   => [string, ...],  // header; columns[0] = label kategori/sumbu-X
    'rows'      => [[string|int|float, ...], ...],
]
```

**Kompatibilitas mundur:** normalizer di `Dashboard::fromArray()` mengubah blok
lama (`data` + `size:'table'`) secara lazy menjadi bentuk baru
(`columns: ['Kategori','Jumlah']`, `rows: [...]`, `chartType` dari `size`).
Tidak perlu migrasi data; konten lama tetap tampil.

**Pemetaan Chart.js:** label sumbu-X = `columns[0]`; tiap kolom berikut = satu
seri/dataset. `pie` memakai seri pertama saja. `table` menampilkan semua kolom.
`line` untuk tren.

## Format Excel/CSV

- **Baris 1 = header**: sel pertama nama kategori (mis. "Kabupaten/Kota"), sel berikut = nama seri (mis. "Laki-laki", "Perempuan").
- **Baris 2..N = data**: sel pertama label teks, sisanya angka.
- Format: `.xlsx`, `.xls`, `.csv`. Hanya worksheet pertama.
- Batas: ≤ 12 kolom seri, ≤ 500 baris, angka berhingga 0..1.000.000.000.000.
- Angka toleran pemisah ribuan Indonesia (`1.234` → 1234; desimal `,`). Dinormalisasi di parser.
- Tiap grafik punya tautan **"Unduh template"** (header sesuai kolom grafik saat ini).

## Alur & tampilan admin (yang dilihat/dilakukan)

Tiap blok grafik di editor halaman (`resources/views/admin/content/page.blade.php`) mendapat:

- Dropdown **Tipe grafik** (Batang / Batang horizontal / Pie / Garis / Tabel).
- Input **Upload Excel/CSV** + tautan **Unduh template**.
- Saat file dipilih: dikirim via AJAX ke endpoint parse → balikan JSON `{columns, rows}` → mengisi field tersembunyi terstruktur (JSON) di form **dan** memperbarui pratinjau Chart.js langsung.
- Isian manual tetap ada sebagai cadangan: textarea menerima tempel CSV/TSV (baris header + baris data). Upload adalah jalur utama.
- Simpan: server memvalidasi JSON terstruktur dari field tersembunyi (bukan mengupload ulang file).

## Render (publik + pratinjau)

- `report-page.blade.php` mengeluarkan `<canvas data-chart='{json}'>` untuk tipe grafik, dan `<table>` penuh untuk tipe tabel; placeholder "Error Konfigurasi Set Data" bila kosong (dipertahankan).
- `resources/js/app.js`: modul chart membaca canvas lalu instansiasi Chart.js; pratinjau admin merender ulang saat form berubah.
- Warna: ikuti palet skill `dataviz` (kategoris, aksesibel, terang/gelap).

## Bagian server

- `composer require phpoffice/phpspreadsheet`.
- Service `App\Services\SpreadsheetDatasetParser`: `UploadedFile` → `{columns, rows}` dengan validasi & normalisasi angka.
- Route AJAX: `POST /admin/content/{slug}/chart/{index}/parse` → JSON.
- Route: `GET /admin/content/{slug}/chart/{index}/template` → unduh template.
- `ContentController::updatePage`: terima `blocks[i][chartType]`, `blocks[i][columns]`, `blocks[i][rows]` (JSON terstruktur); validasi batas; simpan. `parseDataset()` lama diganti validasi terstruktur, textarea CSV/TSV sebagai fallback.
- Normalizer bentuk-lama→baru di `Dashboard::fromArray()` + helper `chart()` pada `reportPages()` memakai bentuk baru.

## Bagian frontend

- `npm i chart.js`; import di `app.js`; modul renderer; perbarui partial render canvas/tabel; JS pratinjau admin memanggil renderer.

## Test (PHPUnit feature)

- Parser: `.xlsx`/`.csv` valid → `{columns, rows}`; menolak non-angka, kelebihan baris/kolom, kosong, angka di luar batas.
- `updatePage` menyimpan data terstruktur; normalizer kompatibel mundur.
- Halaman publik merender canvas grafik / tabel saat ada data; placeholder saat kosong.
- Endpoint template mengembalikan file; endpoint parse mengembalikan JSON benar.

## Yang diserahkan ke builder

- Konfigurasi Chart.js tiap tipe + palet warna (ikuti skill `dataviz`).
- Bentuk persis isian manual cadangan (textarea CSV vs grid kecil) — pilih yang paling sederhana.
- Perkabelan persis pratinjau admin ke Chart.js.
- Implementasi normalizer lazy di `fromArray()` agar konten lama tetap tampil tanpa migrasi.
