# Komponen select tahun bersama

[Kembali ke indeks](../README.md)

Gunakan `app/Views/Template/controls/year-select.php` untuk pemilihan tahun pada toolbar atau area modul lain. Komponen mempertahankan struktur form-select dan Select2 Metronic.

## Rentang dan nilai awal

- Pilihan dimulai dari 2015 sampai tahun berjalan, inklusif.
- Tahun berjalan dihitung dalam partial menggunakan DateTimeImmutable dengan zona Asia/Jakarta, kompatibel dengan PHP 7.4.
- Tahun ditampilkan menurun, dari terbaru ke 2015.
- Default adalah tahun berjalan. Nilai selected di luar rentang dikembalikan ke tahun berjalan.
- Setiap pemakaian pada halaman yang sama harus memiliki id unik.

## Pemakaian

```php
<?php
$yearSelect = ['id' => 'dashboard-year', 'name' => 'year'];
require APPPATH . 'Views/Template/controls/year-select.php';
```

Untuk memilih tahun awal tertentu, tambahkan key selected pada konfigurasi tersebut. Jangan menyalin perhitungan tahun atau membuat ulang daftar option di setiap modul.

## Tema

Gaya dimuat sekali dari `public/assets/css/root/theme.css` melalui head.php.

| Elemen | Tampilan |
| --- | --- |
| Wadah app-toolbar-period | Latar teal soft Infinite #EAF6F4, border halus, sudut membulat |
| Label dan nilai select tertutup | Font dan warna teks bawaan Metronic |
| Ikon kalender dan border fokus | Teal #087E82 |
| Opsi hover atau disorot | Latar teal #087E82 dan teks putih |
| Opsi terpilih | Latar teal #087E82 dan teks putih, termasuk tema Select2 Bootstrap 5 |

Jangan menetapkan warna font teal untuk label atau nilai select tertutup. Jangan menggandakan CSS pada view atau folder modul.

## Integrasi Dashboard

`app/Modules/Dashboard/Toolbar/dashboard.php` memanggil partial dengan id dashboard-year. `public/assets/js/dashboard/period-filter.js` menangani perubahan nilai dan mengirim event dashboard:period-change dengan year, dateStart dalam format YYYY-01-01, dan dateEnd dalam format YYYY-12-31. Event ini merupakan kontrak UI; pengambilan data grafik harus dihubungkan oleh modul yang memakainya.

Komponen tidak menjalankan kueri database. Penambahan komponen atau pembaruan dokumentasi tidak mengizinkan testing otomatis. Pengujian hanya dilakukan atas perintah pengguna, dan tidak dijalankan pada pembaruan dokumentasi ini.
