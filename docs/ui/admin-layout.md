# Tata letak admin Metronic

[Kembali ke indeks](../README.md)

Layout admin menggunakan Metronic Demo1 dengan sidebar putih dan tema navigasi teal yang mengikuti referensi lokal Infinite. Konten halaman tetap ditentukan masing-masing modul.

## Komponen Template

Semua berkas berikut berada di `app/Views/Template/`.

| Berkas | Tanggung jawab |
| --- | --- |
| light-aside.php | Menyusun layout dan menerima HTML konten melalui $contents |
| head.php | Metadata, URL dasar, CSS bersama, dan CSS controller aktif |
| script.php | Plugin, JavaScript inti, dan JavaScript controller aktif |
| aside-logo.php | Logo sidebar |
| aside-menu.php | Mengambil data menu sekali setiap permintaan dan menyiapkan struktur, status aktif, serta renderer sidebar |
| header.php | Menyusun navigasi header dan kontrol topbar |
| header-nav.php | Menu horizontal dengan dropdown bertingkat, memakai data yang sudah dimuat sidebar |
| topbar.php | Kontrol kanan header |
| toolbar.php | Breadcrumb, progress, team, filter, dan aksi toolbar modul |
| footer.php | Footer bersama |

Sidebar harus dimuat sebelum header agar daftar menu dan status aktif tersedia. Tidak ada partial `menu-data.php` atau `menu-items.php`; keduanya telah digabungkan kembali ke aside-menu.php.

## Menu database

Menu diperoleh melalui `Modelrouting::getMenus('001', 'ANALISA', '1')` dengan pengurutan `URUT`, lalu `MODULES_ID`. Data dimuat ulang pada setiap permintaan halaman tanpa cache persisten. Header memakai hasil yang sama tanpa kueri tambahan.

Pada sidebar, `PARENT = 'C'` menjadi judul kelompok. Header menampilkan kelompok tingkat atas sebagai navigasi horizontal, dengan submenu dropdown. Ikon menggunakan kelas CSS pada kolom ICON. Tautan dibuat dari PACKAGE dan DEF_CONTROLLER, dengan rute aplikasi tetap didaftarkan eksplisit.

Menu yang sesuai URL mendapat class `active` dan `aria-current="page"`. Induk sidebar dibuka melalui `here show`. Tema menu memakai warna teal `#087E82`, latar aktif `#EAF6F4`, sudut 9px, serta garis kiri pada tautan sidebar aktif. Tema hanya diterapkan pada navigasi melalui `navigation-menu.css`.

Referensi tabel dan asumsi relasi dijelaskan di [referensi database](../database/table-reference.md). Menu yang tampil tidak menggantikan otorisasi rute.

## Tema komponen bersama

Gunakan [kartu dan empty state bersama](shared-card-empty-state.md) untuk pola kartu analitik lintas modul. card-layout.css dan empty-state.js berada di root dan dimuat sekali oleh template. Setiap modul mengaktifkannya melalui class dan atribut yang didokumentasikan.

Tema tabel mengikuti [panduan tabel bersama](table-theme.md) dan dimuat dari css/root/table-theme.css. Outline tabel tetap dipertahankan sesuai pilihan pengguna. Jangan menghapus outline ketika memperbarui gaya Infinite.

`public/assets/css/root/theme.css` dimuat sekali melalui head.php untuk semua halaman admin. Tema ini melengkapi CSS navigasi, dengan aturan berikut.

| Komponen | Tampilan bersama |
| --- | --- |
| Tab nav-line-tabs | Teks awal #62858B, teks dan garis bawah aktif atau hover #087E82 |
| Tombol app-action atau btn-icon-primary | Ikon teal #087E82 dan latar interaksi #EAF6F4 |
| Fokus keyboard | Outline teal pada tab dan tombol aksi |

Gunakan class umum `app-action` dan `app-tabs` bila diperlukan. `app-tabs` menjadi penanda umum, sedangkan aturan CSS tab saat ini menargetkan nav-line-tabs. Jangan mengembalikan gaya bersama ini ke folder Dashboard atau menyisipkan style di view. CSS modul digunakan untuk kebutuhan visual yang khusus modul. Warna semantik kesalahan dan peringatan tetap dipertahankan.

## Toolbar modul

Untuk kontrol periode tahunan, gunakan [select tahun bersama](year-select.md). Wadah memakai teal soft Infinite, label dan nilai memakai font serta warna teks default Metronic, dan opsi aktif memakai teal. Partial bersama menangani rentang 2015 sampai tahun berjalan agar tidak diulang pada tiap modul.

Toolbar memilih package dan controller berdasarkan rute CI4 yang cocok, bukan API URI CI3. Untuk controller Welcomepage dalam modul WelcomePage, contoh partial yang sudah ada adalah

- `app/Modules/WelcomePage/Breadcrumb/welcomepage.php`
- `app/Modules/WelcomePage/Toolbar/welcomepage.php`

Jenis partial yang didukung adalah Breadcrumb, Progress, Team, Filter, dan Toolbar. Implementasi juga mencari nama folder huruf kecil, nama berkas sesuai controller atau huruf kecil, serta folder lama `tollbar` sebagai fallback. Utamakan penamaan folder yang sudah dipakai modul dan hindari membuat duplikat berbeda kapitalisasi.

Partial yang tidak ada dilewati. Jika seluruh partial tidak ada, toolbar dan ruang tingginya tidak ditampilkan. Layout menampung hasil render toolbar sebelum menyusun body untuk menentukan class serta tinggi toolbar.

Template tidak mengambil pageTitle untuk area breadcrumb. Isi judul dan breadcrumb ditentukan partial modul masing-masing. Kontrol kanan memakai `flex-wrap gap-3` agar filter dan aksi modul memiliki jarak.

Filter ditampilkan bila partial menghasilkan HTML. Tombol Reset berada di form filter, sedangkan tombol Terapkan memakai class `btn-apply` dan perlu ditangani JavaScript modul. Partial filter sebaiknya berisi kontrol form tanpa membuat form bersarang.

## Menonaktifkan partial dengan benar

Jangan memakai komentar HTML untuk menonaktifkan PHP. Contoh berikut dilarang dalam template aplikasi.

```php
<!-- <?php require __DIR__ . '/aside-footer.php'; ?> -->
```

PHP tetap mengeksekusi require sebelum mengirim HTML ke browser. Jika partial mengandung komentar HTML, penutup komentar di dalamnya dapat mengakhiri komentar luar. Sebagian HTML kemudian diproses browser dan tag penutup dapat menutup wadah layout terlalu awal.

Gunakan komentar PHP untuk menonaktifkan pemanggilan.

```php
<?php // require __DIR__ . '/aside-footer.php'; ?>
```

Aturan yang sama berlaku pada require_once, include, include_once, dan kode PHP lain. Untuk pemanggilan yang tidak diperlukan lagi, hapus pemanggilannya.

## Catatan perbaikan jarak Dashboard

Pada pemeriksaan browser yang sebelumnya diizinkan pengguna, pemanggilan aside-footer.php di dalam komentar HTML menyebabkan kt_wrapper keluar dari wadah .page dan terdorong ke bawah. Perbaikannya menggunakan komentar PHP. Override sementara admin-layout.css beserta pemuatannya telah dihapus setelah penyebab ditemukan.

Pertahankan kt_aside dan kt_wrapper di dalam .page. Periksa struktur HTML dan partial terlebih dahulu ketika menemukan jarak kosong yang besar. Hindari menutup masalah struktur dengan perubahan margin atau padding berulang.

Verifikasi terbatas saat perbaikan sebelumnya mencatat batas bawah header pada 65px dan awal kartu pada 78px, yaitu jarak 13px, tanpa toolbar kosong. Angka ini adalah hasil satu kondisi desktop saat itu, bukan jaminan semua ukuran layar.

Pengujian baru hanya dilakukan atas perintah pengguna. Pembaruan dokumentasi ini tidak menjalankan pengujian.
