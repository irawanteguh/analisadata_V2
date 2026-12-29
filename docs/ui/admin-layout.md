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

## Toolbar modul

Toolbar memilih package dan controller berdasarkan rute CI4 yang cocok, bukan API URI CI3. Untuk controller Welcomepage dalam modul WelcomePage, contoh partial yang sudah ada adalah

- `app/Modules/WelcomePage/Breadcrumb/welcomepage.php`
- `app/Modules/WelcomePage/Toolbar/welcomepage.php`

Jenis partial yang didukung adalah Breadcrumb, Progress, Team, Filter, dan Toolbar. Implementasi juga mencari nama folder huruf kecil, nama berkas sesuai controller atau huruf kecil, serta folder lama `tollbar` sebagai fallback. Utamakan penamaan folder yang sudah dipakai modul dan hindari membuat duplikat berbeda kapitalisasi.

Partial yang tidak ada dilewati. Jika seluruh partial tidak ada, toolbar dan ruang tingginya tidak ditampilkan. Layout menampung hasil render toolbar sebelum menyusun body untuk menentukan class serta tinggi toolbar.

Template tidak mengambil pageTitle untuk area breadcrumb. Isi judul dan breadcrumb ditentukan partial modul masing-masing. Kontrol kanan memakai `flex-wrap gap-3` agar filter dan aksi modul memiliki jarak.

Filter ditampilkan bila partial menghasilkan HTML. Tombol Reset berada di form filter, sedangkan tombol Terapkan memakai class `btn-apply` dan perlu ditangani JavaScript modul. Partial filter sebaiknya berisi kontrol form tanpa membuat form bersarang.

Pengujian hanya dilakukan atas perintah pengguna. Dokumen ini mencatat struktur kode, bukan hasil verifikasi browser.
