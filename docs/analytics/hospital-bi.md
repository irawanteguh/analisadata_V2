# Analitik rumah sakit pada tahap lanjutan

[Kembali ke indeks](../README.md)

Dokumen ini menyimpan keputusan untuk pengembangan setelah template admin siap. Beranda tahap pertama tidak mengakses SIMRS.

Dashboard kini memiliki implementasi pengambilan row Oracle dan agregasi browser yang dicatat dalam [alur data Dashboard](dashboard-data-flow.md). Pilihan interval refresh dan RBAC di bawah tetap merupakan rancangan, belum menjadi fitur otomatis yang tersedia.

## Keputusan yang sudah disepakati

- Dasbor direksi, analisis pelayanan dan keuangan, indikator rumah sakit, serta eksplorasi data dengan filter dikembangkan bertahap.
- Seluruh laporan, termasuk laporan historis, membaca data langsung dari Oracle SIMRS saat dibuka, diperbarui, atau diberi filter. Perhitungan agregat tidak menunggu sinkronisasi terjadwal.
- Admin mengatur pembaruan per dasbor. Pilihannya adalah manual, setiap 30 detik, setiap 1 menit, atau setiap 5 menit. Pengaturan berlaku untuk semua kartu, grafik, dan tabel pada dasbor tersebut.
- Hak akses pengguna mengikuti peran (RBAC). Rincian izin tiap peran belum ditetapkan.

## Usulan validasi

| Situasi | Perilaku yang perlu diuji |
| --- | --- |
| Pasien yang sama berkunjung dua kali dalam satu periode | Jika kedua kunjungan sah, tampilkan dua kunjungan dan satu pasien unik untuk periode tersebut. |
| Petugas mengoreksi transaksi kemarin | Laporan kemarin mencerminkan koreksi setelah dimuat ulang. |
| Filter berganti dari unit A ke unit B saat permintaan pertama berlangsung | Respons unit A yang terlambat tidak menimpa hasil unit B. |
| Kueri masih berjalan saat interval berikutnya tiba | Hindari permintaan yang tumpang tindih. Jika gagal, tunjukkan waktu pembaruan terakhir yang berhasil. |
| Beberapa pengguna membuka laporan tahunan bersamaan | Ukur waktu respons serta dampak pada transaksi SIMRS menggunakan lingkungan uji yang representatif. |

## Keputusan yang masih diperlukan

1. Tentukan modul analisis pertama dan laporan pembanding untuk memvalidasi indikatornya.
2. Konfirmasi versi server Oracle, tabel atau view yang tersedia, dan kemungkinan memakai akun baca terbatas. Gunakan [referensi tabel](../database/table-reference.md) untuk menelusuri sumber indikator.
3. Tentukan penyimpanan akun, peran, konfigurasi dasbor, dan catatan audit.
4. Definisikan hak akses per unit untuk data agregat, rincian, dan ekspor. Tetapkan cara melindungi identitas pasien sebelum mengaktifkan akses ke data nyata.
