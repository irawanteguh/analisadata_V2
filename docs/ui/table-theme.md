# Tema tabel bersama

[Kembali ke indeks](../README.md)

Tema tabel AnalisaData mengikuti referensi lokal Infinite, dengan penyesuaian yang diminta pengguna agar border outline tetap tersedia. CSS berada di `public/assets/css/root/table-theme.css` dan dimuat sekali melalui head.php setelah theme.css. Selector dibatasi pada halaman admin, dengan gaya tabel konten berada di bawah kt_content.

## Tampilan

| Elemen | Aturan |
| --- | --- |
| Outline | Wadah table-responsive memakai border 1px solid #DCE9E5 dan radius 9px |
| Header | Latar #EFF7F5, teks #62858B, font 11px dengan bobot 600 |
| Ujung header | Sudut kiri dan kanan membulat 6px |
| Isi | Teks #62858B, font 11px, bobot 400, padding 8px 12px |
| Garis baris | Garis bawah #E9F0EF, tanpa garis bawah pada baris terakhir |
| Footer tabel | Latar #F7FBFA dan teks #234A54 |
| Pagination aktif | Latar dan border #087E82 dengan teks putih |
| Pagination hover | Latar #EAF6F4 dan teks #087E82 |
| Progress dalam tabel | Jalur #EDF4F2, isi #65AAA0, tinggi 5px |

Outline berada pada wadah tabel, bukan border ganda di setiap sel. Pertahankan pengguliran horizontal pada tabel lebar. Border kartu di luar tabel mengikuti tata letak modul.

## Pemakaian dan batas tanggung jawab

Gunakan markup table.table di dalam table-responsive. Tema hanya mengubah tampilan dan tidak mengubah data, urutan, kolom, ID tabel, atau logika pengambilan data.

Pagination, jumlah baris per halaman, dan informasi record mengikuti DataTables yang sudah diinisialisasi oleh modul. CSS tidak membuat DataTables atau pagination secara otomatis. Jangan menambahkan angka atau baris contoh hanya untuk menyerupai referensi.

Gaya umum tetap di root. CSS modul hanya menambahkan kebutuhan tata letak yang khusus dan tidak boleh menghapus outline atau mengganti teal dengan warna primer biru bawaan tanpa permintaan pengguna.

Pengujian hanya dilakukan atas perintah eksplisit pengguna. Pembaruan tema dan dokumentasi ini tidak disertai testing atau verifikasi browser.

## Fungsi pagination bersama

public/assets/js/root/filterdatatables.js menyediakan initDataTable(element, searchSelector, pageLength, options), diadaptasi dari Infinite. Implementasi saat ini menggunakan elemen tabel, default 10 baris, dan options. Parameter searchSelector dipertahankan pada signature tetapi belum menghubungkan pencarian eksternal.

Plugin lokal berada di plugins/custom/datatables/datatables.bundle.js dan CSS pasangannya. Template memuat plugin sebelum helper, kemudian JavaScript modul. Tidak ada pemindaian otomatis seluruh tabel.

Pilihan jumlah baris adalah 10, 25, 50, dan 100. Footer memakai app-table-footer dan app-table-meta, berisi select jumlah baris, informasi Showing, serta pagination Sebelumnya dan Berikutnya. Select memakai Select2 bila tersedia. Pengurutan dan pencarian default nonaktif.

Dashboard hanya menginisialisasi tabel dengan hasil yang tidak kosong. Instance dihancurkan sebelum pemuatan periode berikutnya agar baris dan pagination lama tidak terbawa. Baris TOTAL tetap menghitung seluruh hasil, bukan hanya halaman aktif. Nomor baris kolom pertama diratakan kiri dengan padding 12px agar sejajar dengan header #.
