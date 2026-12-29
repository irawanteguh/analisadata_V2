# Strategi frontend AnalisaData

[Kembali ke indeks](../README.md)

## Keputusan

Metronic menjadi tampilan utama aplikasi. React digunakan sesuai kebutuhan interaksi pada modul tertentu. CI4 tetap menjadi backend dengan PHP 7.4 dan struktur HMVC yang disepakati.

Layout bersama, sidebar, header, Beranda, pengaturan, serta form dan tabel standar memakai Metronic melalui view CI4. Tahap pertama berfokus pada template admin. Integrasi React dinilai ketika kebutuhan modul sudah jelas.

## Pemilihan pendekatan per fitur

| Kebutuhan | Pendekatan awal |
| --- | --- |
| Navigasi, layout, dan halaman informasi | Metronic dan view CI4 |
| Form atau tabel dengan interaksi standar | Komponen Metronic |
| Filter yang saling bergantung dengan banyak perubahan keadaan | Pertimbangkan React pada area fitur tersebut |
| Dashboard dengan banyak grafik dan drill-down tanpa memuat ulang halaman | Pertimbangkan React jika kompleksitas interaksinya memerlukan |

Nilai kebutuhan React dari alur pengguna dan kompleksitas pengelolaan keadaan komponen. Penggunaan grafik atau pembaruan otomatis saja tidak otomatis mewajibkan React.

## Konsistensi pengalaman pengguna

Semua halaman mengikuti [tata letak admin](../ui/admin-layout.md) dan [palet warna](../ui/color-palette.md). Komponen React menggunakan identitas visual yang sama agar tombol, form, status, dan navigasi terasa konsisten.

Pada area yang memakai React, tentukan batas elemen yang dikelolanya. Hindari React dan skrip Metronic mengubah elemen DOM yang sama. Layout di luar area tersebut tetap dikelola oleh view CI4 dan Metronic.

## Hal yang ditentukan saat React diperlukan

- Pilih fitur yang akan memakai React dan definisikan data yang diterima dari CI4.
- Tentukan versi dependensi, perangkat build, lokasi sumber, serta pemetaan hasil build ke struktur aset proyek.
- Muat kode React hanya pada halaman yang menggunakannya. Pertahankan pemisahan aset bersama dan aset modul sesuai [struktur HMVC](hmvc-structure.md).
- Uji konsistensi visual, navigasi keyboard, waktu pemuatan, dan perilaku komponen saat data berubah.

Dokumen ini mencatat arah arsitektur. React, perangkat build, dan HeroUI belum dipasang melalui keputusan ini. HeroUI belum ditetapkan sebagai dependensi aplikasi.
