# Download Excel bersama

[Kembali ke indeks](../README.md)

Komponen bersama berada di `public/assets/js/root/downloadexcel.js` dan dimuat sekali dengan defer melalui `app/Views/Template/script.php`. JavaScript modul menyiapkan data untuk fungsi `AppExcel.download`.

## Kontrak pemanggilan

```javascript
AppExcel.download([
    { name: 'IGD', rows: [['#', 'Keterangan', 'Jan', 'Total'], [1, 'Kunjungan', 120, 120]] },
    { name: 'Rawat Inap', rows: [['#', 'Keterangan', 'Jan', 'Total'], [1, 'Kunjungan', 80, 80]] }
], 'Kunjungan_Pasien', 2026);
```

| Parameter | Isi |
| --- | --- |
| sheets | Array objek dengan name sebagai nama sheet dan rows sebagai array baris |
| fileName | Nama dasar file yang dinormalisasi menjadi huruf, angka, garis bawah, atau tanda hubung |
| period | Periode yang ditulis pada setiap sheet dan nama file |

Fungsi menghasilkan satu workbook. Nama sheet dibatasi 31 karakter, karakter terlarang diganti, dan nama duplikat diberi akhiran angka. Nilai JavaScript number yang finite ditulis sebagai sel numerik. Nilai lainnya ditulis sebagai teks dengan escaping XML.

## Isi setiap sheet

Baris pertama berisi keterangan tanggal dan jam download. Waktu diambil dari jam perangkat saat tombol diklik, diformat dalam bahasa Indonesia menggunakan zona waktu Asia/Jakarta, dan diberi penanda WIB. Waktu tersebut menunjukkan saat download, bukan waktu pembaruan SIMRS.

Baris kedua berisi periode, disusul satu baris kosong dan data yang dikirim modul. Modul bertanggung jawab menyediakan header, urutan baris, angka, serta total.

## Integrasi Dashboard

Menu kartu memakai judul Actions dan tautan Download Excel dengan ikon Bootstrap Icons bi-file-earmark-excel. Class app-action memberi warna teal pada teks dan ikon melalui theme.css.

Handler di public/assets/js/dashboard/data.js mengambil seluruh tab pada kartu yang dipilih. Dataset dibentuk kembali dari hasil agregasi melalui pivot, sehingga mencakup tab tidak aktif dan seluruh baris di luar halaman DataTables yang sedang ditampilkan. Grafik diekspor sebagai data bulanan, bukan gambar.

Setiap dataset tab menjadi sheet tersendiri. Apabila satu tab memuat beberapa dataset, nama dataset ditambahkan agar sheet dapat dibedakan. Setiap dataset menyertakan kolom bulan dan total, serta baris TOTAL.

Download hanya berjalan ketika data-load-state bernilai ready. Saat data belum selesai dimuat atau gagal, pengguna mendapat pemberitahuan untuk menunggu. Pembentukan file memakai data yang sudah tersedia di browser tanpa kueri tambahan.

## Format dan batas implementasi

File menggunakan Excel SpreadsheetML XML dengan ekstensi .xls dan MIME application/vnd.ms-excel. Format ini berbeda dari XLS biner dan XLSX OOXML. Excel dapat menampilkan pemberitahuan perbedaan ekstensi dan format. Kompatibilitas pembukaan file belum diuji.

Workbook dibuat di memori browser. Implementasi belum menyediakan styling sel, lebar kolom otomatis, pembagian file besar, atau gambar grafik. Jangan mengganti ekstensi menjadi .xlsx tanpa mengganti pembentukan workbook.

Pengujian hanya dilakukan atas perintah pengguna. Dokumentasi ini berdasarkan pembacaan kode dan tidak menyatakan hasil unduhan telah diuji.
