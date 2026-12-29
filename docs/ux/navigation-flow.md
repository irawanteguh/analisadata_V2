# Alur navigasi Beranda

[Kembali ke indeks](../README.md)

Pengguna dapat mengenali halaman yang sedang dibuka, mengatur ruang kerja dengan sidebar, dan kembali ke konten. Alur berikut menjadi acuan saat template admin diimplementasikan.

## Skenario utama

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| --- | --- | --- |
| Aplikasi belum dibuka | Buka halaman utama | Judul dan menu aktif menunjukkan Beranda. Sapaan tampil tanpa login atau koneksi Oracle. |
| Sidebar desktop terbuka | Tekan tombol untuk memperkecil sidebar | Konten melebar. Halaman dan menu aktif tetap sama. |
| Sidebar desktop ringkas | Tekan kembali tombol sidebar | Label menu kembali terlihat. |
| Menu ponsel tertutup | Tekan tombol menu | Panel navigasi terbuka di atas konten dan menampilkan menu aktif. |
| Menu ponsel terbuka | Pilih Beranda | Panel menutup dan konten Beranda dapat dibaca. |

## Usulan aksesibilitas

- Beri tombol ikon nama yang dapat dibaca pembaca layar, misalnya “Buka menu” dan “Tutup menu”. Sesuaikan status `aria-expanded` dengan kondisi panel.
- Pastikan tombol dapat dijangkau dengan `Tab` dan diaktifkan dengan `Enter` atau spasi.
- Untuk panel yang menutupi layar ponsel, arahkan fokus ke menu saat dibuka. Saat pengguna menekan `Escape`, tutup panel dan kembalikan fokus ke tombol pembuka.
- Pastikan navigasi yang disembunyikan tidak tetap menerima fokus keyboard.

Lihat [komponen UI](../ui/admin-layout.md) untuk tampilan dan [kriteria penerimaan](../testing/acceptance-checklist.md) untuk pengujian.
