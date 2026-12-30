# Implementasi data Dashboard

[Kembali ke indeks](../README.md)

Dokumen ini mencatat implementasi yang tersedia berdasarkan pembacaan kode. Rancangan Hospital BI yang lebih luas tetap berada di hospital-bi.md.

## Pengambilan data

Halaman dashboard/dashboard memakai Dashboard::index. Endpoint dashboard/dashboard/rows menerima year dan dataset. Tahun dibatasi 2015 sampai tahun berjalan di Asia/Jakarta, dataset IGD, RI, atau RJ. Lokasi pemanggilan model adalah 001.

Modeldashboard menyediakan getIgdRows, getRiRows, dan getRjRows. SQL menggunakan binding lokasi, awal tahun inklusif, dan awal tahun berikutnya eksklusif. Row dikirim tanpa identitas pasien langsung sebagai kolom hasil. Identitas tetap digunakan di dalam SQL untuk relasi dan filter.

Model menggunakan Generator dengan getUnbufferedRow('array') dan membebaskan recordset dalam finally. Controller mengirim application/x-ndjson, satu objek row per baris, diakhiri done, year, dataset, dan count. Pendekatan ini menghindari pembentukan array hasil tahunan penuh di PHP.

Endpoint saat ini hanya menerima REMOTE_ADDR loopback 127.0.0.1 atau ::1 karena RBAC belum diimplementasikan. Ini adalah batas implementasi lokal, bukan kebijakan akses produksi yang sudah lengkap.

## Perilaku browser

data.js mengambil IGD, RI, dan RJ secara berurutan. Reader NDJSON memvalidasi penanda selesai dan jumlah row, lalu menambahkan row ke AppAggregate. Data grafik dan tabel baru dirender setelah ketiga dataset selesai. Jika salah satu gagal, agregasi dibersihkan dan tidak ada ringkasan parsial.

Pergantian periode membatalkan fetch lama melalui AbortController. Instance grafik dan DataTables dihancurkan sebelum konten diganti. Pembatalan fetch browser tidak membuktikan query Oracle langsung berhenti.

Spinner dan pesan area kosong menandai loading. Teks progres dataset dan ringkasan jumlah row diproses disembunyikan. Kegagalan tetap menampilkan pesan dan tombol Coba lagi. Download hanya tersedia saat state ready.

## Definisi executive yang masih berbeda

| Tampilan | Penanda | Dasar |
| --- | --- | --- |
| Chart executive dan non-executive | IS_EXE_REG | Registrasi online aktif dengan IS_EXE Y, pasien dan episode yang sama |
| Tabel detail executive dan non-executive | IS_EXE_TRX | Transaksi aktif untuk layanan parameter ADMEXE001 sampai ADMEXE010 |

Perbedaan mengikuti sumber query lama dan dapat menghasilkan angka berbeda. Belum ada keputusan untuk menyamakan definisinya. IGD dan RI juga dapat beririsan sehingga jumlah layanan tidak otomatis boleh dijumlahkan menjadi pasien unik.

Query diadaptasi dari application/modules/dashboard/models/Modeldashboard.php pada proyek dataanalyst. Metadata, kardinalitas relasi, hasil angka, dan performa query terbaru belum diverifikasi melalui pengujian dalam pembaruan dokumentasi ini.
