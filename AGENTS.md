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
- Muat aset modul admin secara otomatis berdasarkan segmen pertama URL yang dinormalisasi ke huruf kecil dan divalidasi. Jika folder segmen tidak tersedia, gunakan nama modul dari controller rute CI4 sebagai fallback. Jangan menambahkan pemetaan manual per controller. `head.php` mencari CSS dan `script.php` mencari JavaScript pada folder modul masing-masing; jangan memuat aset dari view konten.
- Semua berkas langsung `*.css` dan `*.js` dalam folder modul terpilih dimuat sesuai urutan nama. Folder tidak dipindai secara rekursif. Simpan hanya entry point browser di folder JavaScript yang dimuat otomatis; helper yang diimpor tidak boleh ikut dimuat sebagai entry point. Dependensi harus memperhatikan urutan nama dan atribut defer.
- CSS banner bersama berada di `public/assets/css/root/banner.css` dan dimuat sekali di head.php untuk halaman admin. CSS dan JavaScript WelcomePage tetap di `css/welcomepage/welcome.css` serta `js/welcomepage/welcome.js`. Lihat [pemuatan aset](docs/architecture/hmvc-structure.md).
- Pertahankan peran komponen. `topbar.php` berisi kontrol kanan header, sedangkan `toolbar.php` memuat partial Breadcrumb, Progress, Team, Filter, dan Toolbar modul berdasarkan controller aktif. Jangan menukar atau menggandakan kedua area. Template breadcrumb tidak mengambil `$pageTitle`; isi judul berasal dari partial modul. Lewati partial yang tidak ada dan sembunyikan ruang toolbar bila semua partial tidak tersedia. Beri jarak filter dan aksi modul dengan `gap-3`.
- Data menu dimuat oleh `aside-menu.php` sebelum `header-nav.php`. Gunakan hasil yang sama untuk keduanya tanpa kueri tambahan dan tanpa membuat kembali `menu-data.php` atau `menu-items.php`. Pertahankan class Metronic, ikon database, penanda aktif, dan tema navigasi Infinite. Lihat [tata letak admin](docs/ui/admin-layout.md).

## Tema UI bersama

- Gunakan `public/assets/css/root/card-layout.css` untuk pola kartu analitik bersama dengan wrapper `app-card-layout` dan toolbar kartu `app-card-toolbar`. Pertahankan ID tab, tabel, dan grafik ketika mengubah tata letak. CSS khusus modul hanya mengatur kebutuhan khusus, seperti jarak kartu detail atau lebar kolom.
- Gunakan `public/assets/js/root/empty-state.js` untuk tampilan kosong lintas modul. Wrapper harus memiliki `data-empty-state-scope`, grafik `data-empty-chart`, dan tbody `data-empty-table`. Pesan dapat diatur melalui `data-empty-title` dan `data-empty-description` pada wrapper. Jangan mengaktifkan otomatis pada semua grafik atau tabel aplikasi tanpa penanda.
- Muat card-layout.css dan empty-state.js sekali melalui head.php dan script.php. Komponen membaca data-load-state pada wrapper untuk membedakan loading, ready, dan error serta memantau isi DOM. Jangan menganggap tampilan kosong sebagai bukti hasil kueri kosong. Lihat [kartu dan empty state bersama](docs/ui/shared-card-empty-state.md).
- Spinner bersama memakai class app-loading-spinner dari theme.css dengan animasi lapisan, dasar teal #087E82, lapisan light teal #B8E3DC, dan ukuran default 48px. Hormati prefers-reduced-motion. Tempatkan di tengah area kosong tabel atau grafik.
- Gunakan initDataTable dari js/root/filterdatatables.js untuk pagination bersama. Inisialisasi setelah data lengkap tersedia dan hancurkan instance sebelum mengganti baris pada pergantian periode. Pertahankan seluruh data agregasi untuk ekspor, bukan hanya halaman tabel aktif.
- Grafik memakai AppCharts.area dan AppCharts.donut dari js/root/charts.js. Area default 400px, label data teal dengan teks putih, rentang sumbu 10% di luar nilai terendah dan tertinggi, serta anotasi rata-rata merah dengan teks putih. Angka tampilan dibulatkan tanpa desimal. Lihat [grafik dan agregasi bersama](docs/ui/shared-charts-aggregation.md).

## Alur data Dashboard

- Pertahankan pembagian pengambilan data IGD, RI, RJ dan tampilkan hasil hanya setelah seluruh dataset lengkap. Jangan menampilkan ringkasan parsial. Pergantian tahun membatalkan permintaan sebelumnya.
- Dashboard menggunakan row Oracle melalui Generator dan NDJSON, lalu agregasi JavaScript bersama AppAggregate. Ini merupakan kebutuhan khusus yang telah diminta pengguna, lihat [implementasi Dashboard](docs/analytics/dashboard-data-flow.md). Pertahankan SQL berparameter dan pembebasan recordset.
- Jangan menampilkan teks progres dataset atau jumlah baris diproses. Gunakan spinner dan pesan pada area kosong saat loading, serta pesan kesalahan dan tombol Coba lagi jika gagal.
- Saat ini chart executive memakai IS_EXE_REG, sedangkan tabel detail memakai IS_EXE_TRX sesuai query lama. Jangan menyamakan definisi diam-diam. Catat bahwa kedua hasil dapat berbeda.

- Tema tabel admin mengikuti referensi Infinite dan dimuat satu kali dari `public/assets/css/root/table-theme.css` melalui head.php. Pertahankan outline pada wadah table-responsive dengan border `1px solid #DCE9E5` dan radius 9px; jangan menghapus border luar saat menyamakan tema.
- Header tabel memakai latar `#EFF7F5`, teks `#62858B`, sudut tepi membulat, dan baris pemisah tipis. Pagination aktif memakai teal `#087E82` dengan teks putih; hover memakai teal soft. Jangan mengubah data, struktur kolom, atau menambahkan pagination palsu hanya untuk meniru tampilan. Lihat [tema tabel bersama](docs/ui/table-theme.md).

- Gunakan partial `app/Views/Template/controls/year-select.php` untuk select tahun lintas modul. Rentang tetap 2015 sampai tahun berjalan berdasarkan Asia/Jakarta, urutan terbaru lebih dahulu, dan default tahun berjalan. Kirim konfigurasi `$yearSelect` berisi `id` unik, `name`, dan opsional `selected`; jangan mengulang perhitungan tahun pada tiap modul.
- Wadah `app-toolbar-period` menggunakan teal soft Infinite `#EAF6F4`. Label dan nilai tahun mengikuti warna teks serta font bawaan Metronic. Opsi dropdown terpilih atau disorot memakai latar teal `#087E82` dengan teks putih. Semua gaya berada di `public/assets/css/root/theme.css`; jangan menambahkan override font teal pada nilai select.
- Komponen tahun hanya menyediakan kontrol UI. Penanganan perubahan periode dan pemuatan data tetap berada di JavaScript modul. Lihat [komponen select tahun](docs/ui/year-select.md).

- Letakkan gaya komponen yang berlaku lintas modul di `public/assets/css/root/theme.css`, lalu muat satu kali melalui `app/Views/Template/head.php`. Jangan menggandakan gaya tema bersama di CSS modul atau view.
- Tab `nav-line-tabs` menggunakan teks serta garis bawah teal `#087E82` saat aktif atau hover. Tombol aksi bersama memakai class `app-action`; tombol `btn-icon-primary` juga mengikuti tema teal dengan latar interaksi `#EAF6F4`.
- Gunakan nama class umum untuk komponen bersama, seperti `app-action` dan `app-tabs`, bukan nama yang terikat Dashboard. Gaya yang benar-benar khusus modul tetap berada di folder CSS modul.
- Pertahankan ikon, class struktur Metronic, status aktif, fokus keyboard, dan perilaku komponen. Jangan mengubah warna semantik peringatan atau kesalahan hanya untuk menyamakan tema.

## Download Excel bersama

- Gunakan `AppExcel.download(sheets, fileName, period)` dari `public/assets/js/root/downloadexcel.js`, dimuat sekali melalui `Template/script.php`. Siapkan dataset pada JavaScript modul tanpa menyalin fungsi pembentukan workbook.
- Menu menggunakan judul `Actions` dan label `Download Excel` dengan ikon `bi bi-file-earmark-excel`, class `app-action`, serta teks dan ikon teal dari tema root.
- Ekspor mencakup seluruh data agregasi kartu, termasuk tab tidak aktif dan baris di luar halaman pagination. Setiap dataset tab menjadi worksheet terpisah dengan nama yang unik.
- Baris pertama setiap sheet mencantumkan tanggal dan jam download berdasarkan `Asia/Jakarta` dengan penanda WIB. Baris kedua mencantumkan periode. Pertahankan angka sebagai nilai numerik dan sertakan total.
- Dashboard hanya mengizinkan download setelah seluruh dataset selesai dimuat. Hindari ekspor hasil parsial saat loading atau gagal.
- Implementasi saat ini memakai Excel SpreadsheetML XML berakhiran `.xls`, bukan workbook OOXML `.xlsx`. Jangan mengubah ekstensi saja untuk mengklaim format XLSX. Lihat [Download Excel bersama](docs/ui/excel-export.md) untuk kontrak dan batas implementasi.

## Format penulisan kode

- Jangan membungkus `require`, `require_once`, `include`, `include_once`, atau kode PHP lain dengan komentar HTML untuk menonaktifkannya. PHP tetap dieksekusi sebelum browser memproses komentar HTML. Komentar di dalam partial dapat menutup komentar luar dan menyebabkan tag penutup merusak susunan layout. Gunakan komentar PHP, misalnya `<?php // require __DIR__ . '/aside-footer.php'; ?>`, atau hilangkan pemanggilan yang tidak digunakan.
- Saat menelusuri masalah jarak layout, periksa urutan dan keseimbangan tag serta pemanggilan partial sebelum menambahkan override CSS. Pertahankan `kt_aside` dan `kt_wrapper` sebagai anak dari wadah `.page`. Pemeriksaan browser tetap memerlukan perintah pengguna sesuai aturan pengujian.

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
