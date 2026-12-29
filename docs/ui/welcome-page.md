# WelcomePage

[Kembali ke indeks](../README.md)

WelcomePage berada di `app/Modules/WelcomePage/Views/v_welcomepage.php` dan dirender melalui layout `Template/light-aside`. Rute `welcomepage` dan `WelcomePage/Welcomepage` mengarah ke controller yang sama.

## Banner dan konten

Banner mengikuti referensi lokal proyek Infinite. Gambar `media/banners/faq-betawi-scatter.png` disalin ke proyek AnalisaData. Banner menampilkan identitas ANALISADATA WORKSPACE, sapaan dan tanggal berdasarkan zona Asia/Jakarta, serta panel tanggal. Nama dari variabel `$name` dipakai jika tersedia, dengan fallback AnalisaData. Banner tidak mengambil identitas contoh dari proyek sumber.

Bagian lainnya menampilkan perjalanan Data–Informasi–Wawasan–Keputusan, akses modul, dan catatan pemanfaatan data. Tidak ada statistik rumah sakit atau identitas pengguna contoh.

## Aset

| Aset | Lokasi relatif terhadap public/assets |
| --- | --- |
| CSS halaman | css/welcomepage/welcome.css |
| CSS banner bersama | css/root/banner.css |
| JavaScript halaman | js/welcomepage/welcome.js |
| Gambar banner | media/banners/faq-betawi-scatter.png |

CSS ditemukan otomatis oleh head.php dan JavaScript ditemukan secara terpisah oleh script.php berdasarkan folder segmen pertama URL, dengan fallback nama modul dari controller rute CI4. View konten tidak memuat tag link atau script sendiri. CSS banner terletak di root dan dimuat sekali sebagai aset bersama halaman admin. Tidak diperlukan pemetaan manual untuk WelcomePage.

## Akses modul

JavaScript membaca tautan menu yang sudah tersedia pada DOM sidebar tanpa kueri atau permintaan tambahan. Tautan yang sama dan halaman saat ini dikecualikan. Tampilan awal memuat paling banyak enam akses cepat; pencarian menampilkan paling banyak 24 hasil. Daftar penuh tetap tersedia di navigasi aplikasi. Jika JavaScript atau menu tidak tersedia, pengguna diarahkan memakai navigasi utama.

Tanggal kecil di bagian pengantar mengikuti zona waktu browser. Panel tanggal banner mengikuti Asia/Jakarta. Data menu mengikuti aturan di [tata letak admin](admin-layout.md).

Perubahan pemuatan aset ini belum diuji di browser sesuai arahan pengguna. Jangan menganggap dokumentasi ini sebagai hasil pengujian. Pengujian hanya dilakukan setelah perintah eksplisit.
