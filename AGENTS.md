# Panduan agen AnalisaData

AnalisaData adalah aplikasi analisis data rumah sakit. Baca [indeks dokumentasi](docs/README.md) dan periksa berkas yang ada sebelum mengubah proyek. Bedakan rancangan dari fitur yang sudah berjalan.

## Konfirmasi sebelum menambah dokumentasi

Jika selama pekerjaan ditemukan informasi baru yang perlu dicatat di `docs/`, **minta konfirmasi pengguna sebelum menulisnya**. Aturan ini berlaku untuk penambahan isi ke dokumen yang ada maupun pembuatan dokumen baru. Contohnya adalah tabel Oracle yang baru dikenali, perubahan alur pengguna, komponen UI baru, atau keputusan arsitektur.

1. Periksa indeks dan dokumen terkait agar tidak mengusulkan materi yang sudah ada.
2. Tampilkan dalam percakapan ringkasan temuan, manfaat pencatatan, dan jalur dokumen tujuan. Gabungkan temuan terkait dalam satu permintaan jika memungkinkan.
3. Tunggu persetujuan eksplisit. Jika belum dijawab atau ditolak, jangan tambahkan materi tersebut ke berkas maupun indeks. Lanjutkan pekerjaan lain yang tidak bergantung pada persetujuan ini.
4. Setelah disetujui, tulis hanya cakupan yang disetujui. Perbarui indeks dan tautan terkait, lalu periksa hasilnya. Permintaan langsung pengguna untuk menulis materi tertentu sudah merupakan persetujuan atas materi tersebut.

Saat pengguna memberikan SQL, nama tabel, kolom, filter bisnis, atau relasi baru, periksa `docs/database/table-reference.md` dan tawarkan pencatatan dalam pekerjaan yang sama. Jangan melewatkan penawaran ini hanya karena tugas utamanya mengubah model. Jika pengguna meminta pembaruan referensi tersebut, langsung kerjakan dalam cakupan yang diminta. Bedakan informasi dari pengguna, asumsi implementasi, dan metadata yang benar-benar diverifikasi. Pencatatan tidak mengizinkan eksekusi kueri atau pengujian database.

Contoh konfirmasi yang ditampilkan kepada pengguna

> Saya menemukan aturan baru untuk menutup menu di ponsel. Boleh saya menambahkannya ke `docs/ux/navigation-flow.md` agar pengujian navigasi mengikuti perilaku terbaru?

Gunakan folder sesuai konteks dan nama berkas deskriptif dalam `kebab-case` sesuai [konvensi dokumentasi](docs/README.md). Untuk tabel atau view, gunakan [referensi tabel](docs/database/table-reference.md). Jangan memasukkan data pasien dalam permintaan konfirmasi.

## Batas pekerjaan

- Ikuti permintaan terbaru pengguna. Tahap pertama berfokus pada kerangka CodeIgniter 4, HMVC, dan template admin Metronic Demo1 dengan modul `Home`.
- Untuk tugas dokumentasi, perbarui panduan yang relevan dan periksa tautan serta contoh jalurnya. Instalasi framework dan pembuatan modul adalah pekerjaan terpisah.
- Beranda harus bisa berjalan tanpa Oracle, autentikasi, atau data pasien. Login, RBAC, integrasi SIMRS, dan dasbor analitik masuk [tahap lanjutan](docs/analytics/hospital-bi.md).

## Konvensi proyek

1. Gunakan PHP 7.4 XAMPP. Target framework adalah CodeIgniter 4.4.8. Hindari sintaks PHP 8 dan periksa kompatibilitas dependensi dengan PHP 7.4.
2. Letakkan setiap modul di `app/Modules/<NamaModul>/` dengan `Controllers/`, `Models/`, dan `Views/`. Gunakan `app/Views/Template/` untuk tata letak admin bersama.
3. Pisahkan CSS dan JavaScript di tingkat pertama `public/assets/`. Tempatkan aset aplikasi bersama di `css/root/` dan `js/root/`. Gunakan nama modul huruf kecil untuk aset khusus, misalnya `css/home/` dan `js/home/`.
4. Muat aset bersama satu kali, lalu hanya aset modul yang aktif. Pertahankan dependensi relatif plugin. Ikuti [pemetaan Metronic](docs/architecture/hmvc-structure.md), [tata letak admin](docs/ui/admin-layout.md), dan [alur navigasi](docs/ux/navigation-flow.md).
5. Gunakan template asli sebagai sumber baca. Salin hanya komponen yang diperlukan ke proyek. Pertahankan perubahan pengguna dan hindari perubahan pada instalasi XAMPP bersama.
6. Gunakan bahasa Indonesia untuk teks antarmuka dan dokumentasi. Jangan menyimpan kredensial, isi `.env`, identitas pasien, atau hasil kueri SIMRS di repositori maupun contoh.

## Template admin dan modul WelcomePage

- Gunakan `app/Views/Template/light-aside.php` sebagai layout admin bersama. Layout ini menerima HTML konten modul melalui variabel `$contents`.
- Controller modul merender view kontennya terlebih dahulu, lalu mengirim hasilnya ke `view('Template/light-aside', ['contents' => $contents])`. View konten tidak mengulang elemen HTML, head, body, atau pemuatan aset bersama.
- Pertahankan pemisahan partial yang tersedia. `head.php` memuat metadata dan CSS, `script.php` memuat JavaScript. Sidebar disusun dari `aside-logo.php`, `aside-menu.php`, dan `aside-footer.php`. `header.php`, `toolbar.php`, dan `footer.php` membentuk kerangka halaman.
- `drawer.php`, `toggle.php`, `toggle-body.php`, `modal.php`, dan `scrolltop.php` adalah komponen tambahan yang saat ini dipanggil layout. Jangan menyalin seluruh layout atau partial ke setiap modul.
- Template masih memuat teks, tautan, widget, dan jalur aset bawaan demo Metronic. Jangan menganggap data demo sebagai data rumah sakit atau menganggap semua tautan dan plugin sudah terintegrasi. Sesuaikan hanya bagian yang diminta.
- Aset bersama mengikuti `public/assets/css/root/` dan `public/assets/js/root/`. Aset khusus WelcomePage berada di `public/assets/css/welcomepage/` dan `public/assets/js/welcomepage/` bila diperlukan. Plugin dan media tetap terpisah. Hindari jalur aset relatif yang berubah mengikuti URL modul.
- Modul WelcomePage menggunakan namespace `App\Modules\WelcomePage`, controller `Controllers/Welcomepage.php`, dan view `Views/v_welcomepage.php`. Semua rute modul didaftarkan langsung di `app/Config/Routes.php`, tanpa berkas rute terpisah di modul. Models diisi hanya ketika ada kebutuhan data.
- LandingPage tetap menggunakan tampilan publiknya sendiri. Pemakaian Template admin tidak otomatis mengganti landing page atau menambahkan autentikasi dan RBAC.
- Muat CSS modul admin melalui `head.php` dan JavaScript melalui `script.php`, berdasarkan controller hasil pencocokan rute CI4 dalam `$templateModuleAssets`. Jangan menyisipkan tag pemuatan aset di view konten modul. URL alias controller yang sama harus memperoleh aset yang sama.
- CSS banner bersama berada di `public/assets/css/root/banner.css`. Daftarkan hanya pada halaman yang memerlukannya. CSS dan JavaScript WelcomePage tetap di `css/welcomepage/welcome.css` serta `js/welcomepage/welcome.js`. Lihat [pemuatan aset](docs/architecture/hmvc-structure.md).
- Pertahankan peran komponen. `topbar.php` berisi kontrol kanan header, sedangkan `toolbar.php` memuat partial Breadcrumb, Progress, Team, Filter, dan Toolbar modul berdasarkan controller aktif. Jangan menukar atau menggandakan kedua area. Template breadcrumb tidak mengambil `$pageTitle`; isi judul berasal dari partial modul. Lewati partial yang tidak ada dan sembunyikan ruang toolbar bila semua partial tidak tersedia. Beri jarak filter dan aksi modul dengan `gap-3`.
- Data menu dimuat oleh `aside-menu.php` sebelum `header-nav.php`. Gunakan hasil yang sama untuk keduanya tanpa kueri tambahan dan tanpa membuat kembali `menu-data.php` atau `menu-items.php`. Pertahankan class Metronic, ikon database, penanda aktif, dan tema navigasi Infinite. Lihat [tata letak admin](docs/ui/admin-layout.md).

## Format penulisan kode

- Jika memungkinkan, tulis satu pernyataan sederhana dalam satu baris, termasuk assignment, return, dan pemanggilan fungsi atau method beserta parameternya. Jangan memecahnya menjadi beberapa baris tanpa kebutuhan keterbacaan.
- Blok `if`, `elseif`, `else`, perulangan, `switch`, `try/catch`, fungsi, class, dan struktur lainnya tetap menggunakan susunan beberapa baris serta indentasi yang jelas. Jangan memadatkan seluruh blok ke satu baris.
- Jangan menggabungkan beberapa pernyataan berbeda ke dalam satu baris. SQL tetap mengikuti format per baris dalam panduan query model.

## Penulisan model

Semua model, termasuk yang berada di `app/Modules/<NamaModul>/Models/`, mengikuti [aturan penulisan query model](docs/database/model-query-guidelines.md).

## Pengujian hanya atas perintah pengguna

- Tunggu perintah eksplisit pengguna sebelum menjalankan pengujian. Permintaan implementasi, perbaikan, atau melanjutkan pekerjaan tidak otomatis mengizinkan pengujian.
- Jangan menjalankan browser, Playwright, pengujian responsif, benchmark, permintaan HTTP, server pengujian, test suite, pemeriksaan sintaks, atau build untuk verifikasi tanpa perintah tersebut.
- Membaca berkas dan meninjau perubahan secara manual diperbolehkan untuk menyelesaikan pekerjaan. Batasi pembacaan pada berkas yang relevan.
- Jika pengguna memerintahkan pengujian, jalankan pemeriksaan minimum yang sesuai cakupan. Jangan memperluas ke banyak browser, ukuran layar, atau pengulangan tanpa diminta.
- Hindari proses pengujian lama yang menghabiskan waktu dan limit. Jika pengujian lebih luas diperlukan, jelaskan cakupannya dan tunggu perintah pengguna.
- Aturan ini mengatur pelaksanaan panduan pengujian di docs/ dan instruksi pengujian dalam brief sebelumnya. Daftar pemeriksaan merupakan referensi sampai pengguna memerintahkan pengujian.
- Jika pengujian tidak diminta, laporkan singkat bahwa pengujian belum dijalankan sesuai arahan pengguna. Jangan mengklaim hasil teruji.

## Penyerahan hasil

- Hanya setelah pengguna memerintahkan pengujian, gunakan [panduan pengujian](docs/testing/acceptance-checklist.md) sesuai cakupan yang diminta. Untuk pengujian PHP, gunakan executable XAMPP dalam [lingkungan lokal](docs/development/local-environment.md).
- Jika implementasi memerlukan informasi baru di `docs/`, ikuti alur konfirmasi di atas. Sebutkan usulan yang masih menunggu jawaban dalam laporan pekerjaan.
- Laporkan berkas yang berubah, pemeriksaan yang dijalankan, serta hal yang belum teruji. Jangan menyatakan aplikasi sudah berjalan hanya berdasarkan pemeriksaan dokumentasi.
