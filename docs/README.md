# Dokumentasi AnalisaData

AnalisaData menggunakan PHP 7.4, CodeIgniter 4.4.8, HMVC, dan Metronic Demo1. LandingPage menjadi halaman publik, sedangkan WelcomePage menggunakan layout admin bersama di app/Views/Template/.

Dependensi CI4 telah dipasang. Dokumentasi mencatat implementasi menu Oracle, template admin, dan pemuatan aset per controller. Status pengujian tetap mengikuti laporan pekerjaan masing-masing. Pengujian baru hanya dilakukan atas perintah eksplisit pengguna.

## Indeks berdasarkan konteks

| Konteks | Dokumen | Isi |
| --- | --- | --- |
| Panduan agen | [Aturan kerja](../AGENTS.md) | Konfirmasi dokumentasi dan konvensi proyek |
| Pengembangan | [Lingkungan lokal](development/local-environment.md) | PHP, Composer, XAMPP, dan sumber Metronic |
| Arsitektur | [Struktur HMVC](architecture/hmvc-structure.md) | Modul, layout, dan pemuatan aset |
| Arsitektur | [Strategi frontend](architecture/frontend-strategy.md) | Metronic sebagai tampilan utama dan React sesuai kebutuhan interaksi |
| UI | [Tata letak admin](ui/admin-layout.md) | Komponen visual dan tampilan responsif |
| UI | [WelcomePage](ui/welcome-page.md) | Banner Infinite, akses modul, dan aset halaman sambutan |
| UI | [Select tahun bersama](ui/year-select.md) | Rentang 2015–tahun berjalan, konfigurasi partial, dan tema kontrol periode |
| UI | [Tema tabel bersama](ui/table-theme.md) | Referensi Infinite, outline, header teal soft, dan pagination teal |
| UI | [Download Excel bersama](ui/excel-export.md) | Fungsi root, sheet per tab, seluruh data agregasi, serta tanggal dan jam download WIB |
| UI | [Grafik dan agregasi bersama](ui/shared-charts-aggregation.md) | AppAggregate, chart area dan donut, label data, anotasi rata-rata, dan format angka |
| Analitik | [Alur data Dashboard](analytics/dashboard-data-flow.md) | Tiga dataset, streaming NDJSON, agregasi browser, status pemuatan, dan definisi executive |
| UI | [Kartu dan empty state bersama](ui/shared-card-empty-state.md) | Class kartu analitik, penanda data kosong, dan batas integrasi |
| UI | [Palet warna](ui/color-palette.md) | Tema teal terang, referensi warna pengguna, dan usulan fungsi |
| UX | [Alur navigasi](ux/navigation-flow.md) | Interaksi, fokus, dan perilaku menu |
| Basis data | [Referensi tabel dan view](database/table-reference.md) | Pemetaan sumber, kolom, relasi, dan status verifikasi |
| Basis data | [Aturan query model](database/model-query-guidelines.md) | Format SQL, binding, kontrak hasil CI4, dan batas tanggung jawab model |
| Pengujian | [Kriteria penerimaan](testing/acceptance-checklist.md) | Pemeriksaan dokumentasi dan aplikasi |
| Analitik | [Analitik rumah sakit](analytics/hospital-bi.md) | Indikator, akses, dan pembaruan data SIMRS |

## Konvensi dokumentasi

- Gunakan nama folder dan berkas berbahasa Inggris, huruf kecil, dan tanda hubung antarkata, misalnya `database/table-reference.md`. Pertahankan nama khusus `README.md` dan `AGENTS.md`.
- Tulis isi dalam bahasa Indonesia. Pilih folder berdasarkan topik utama. Simpan satu penjelasan utama per topik dan gunakan tautan relatif dari topik lain.
- Ikuti [aturan konfirmasi](../AGENTS.md) sebelum menambahkan materi baru. Setelah disetujui, tambahkan tautan dari indeks untuk dokumen baru dan sediakan tautan kembali ke indeks.

## Urutan implementasi yang direncanakan

1. Periksa PHP 7.4 dan dependensi CI4 di lingkungan lokal.
2. Siapkan kerangka CI4 dan arahkan rute `/` ke modul `Home`.
3. Pisahkan layout Metronic menjadi komponen bersama. Tampilkan menu Beranda dan sapaan singkat.
4. Hubungkan aset lokal dan periksa pemuatan otomatis untuk modul aktif.
5. Uji navigasi, tampilan responsif, serta kemampuan memuat Beranda tanpa basis data.

Modul `User` hanya contoh perluasan struktur. Tahap pertama tidak mencakup halaman pengelolaan akun.
