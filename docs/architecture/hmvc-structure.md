# Struktur HMVC dan pemuatan aset

[Kembali ke indeks](../README.md)

## Struktur yang digunakan

- Controller awal berada di `app/Controllers/Home.php` dan merender view LandingPage.
- Modul berada di `app/Modules/<Package>/` dengan folder `Controllers/`, `Models/`, dan `Views/`.
- WelcomePage menggunakan `app/Modules/WelcomePage/Controllers/Welcomepage.php` dan `Views/v_welcomepage.php`.
- Semua rute didaftarkan langsung di `app/Config/Routes.php`.
- Layout admin berada di `app/Views/Template/light-aside.php`. Controller merender view konten ke variabel `$contents`, kemudian mengirimkannya ke layout.
- Model bersama untuk menu berada di `app/Models/Modelrouting.php`.

LandingPage menggunakan tata letak publiknya sendiri. Aturan pemuatan aset admin di bawah berlaku pada layout Template.

## Pemuatan aset admin

`head.php` memuat metadata dan CSS. `script.php` memuat JavaScript. View konten modul tidak menyisipkan tag pemuatan CSS atau JavaScript.

Pemilihan aset menggunakan segmen pertama URL dari URI CI4, dinormalisasi ke huruf kecil dan dibatasi ke huruf, angka, underscore, serta tanda hubung. Jika folder aset segmen tidak ada, nama modul dari controller rute CI4 digunakan sebagai fallback. URL welcomepage dan WelcomePage/Welcomepage memilih folder welcomepage.

Tidak ada pemetaan manual per controller. head.php mencari seluruh berkas langsung *.css di public/assets/css/<segmen-atau-modul>/, sedangkan script.php secara terpisah mencari *.js di public/assets/js/<segmen-atau-modul>/. Folder pertama yang ada dipilih, tanpa pemindaian rekursif. Folder kosong menghasilkan daftar kosong. Berkas dimuat menurut urutan nama bawaan glob. JavaScript memakai defer dan dimuat setelah plugin serta skrip inti. Folder JavaScript otomatis hanya berisi entry point browser, agar helper yang diimpor tidak dieksekusi dua kali.

| Jenis | Lokasi | Pemuatan |
| --- | --- | --- |
| CSS plugin | `plugins/global/plugins.bundle.css` | head.php |
| CSS inti | `css/root/style.bundle.css` | head.php |
| Ikon | `plugins/global/bootstrap-icons/`, `plugins/global/fontawesome-6.5.1/` | head.php dan script.php sesuai jenis aset |
| Tema menu | `css/root/navigation-menu.css` | head.php |
| Tema komponen bersama | `css/root/theme.css` | head.php, satu kali untuk seluruh halaman admin |
| Tema tabel bersama | `css/root/table-theme.css` | head.php, setelah theme.css untuk tabel admin |
| Layout kartu bersama | `css/root/card-layout.css` | head.php, satu kali; aktif pada wrapper app-card-layout |
| Empty state bersama | `js/root/empty-state.js` | script.php dengan defer setelah skrip inti; aktif melalui penanda data |
| Agregasi bersama | `js/root/aggregate.js` | script.php sebelum JavaScript modul |
| Grafik bersama | `js/root/charts.js` | script.php setelah plugin global yang menyediakan ApexCharts |
| Download Excel bersama | `js/root/downloadexcel.js` | script.php sebelum handler modul |
| Plugin DataTables | `plugins/custom/datatables/datatables.bundle.js` dan CSS pasangannya | script.php sebelum helper dan head.php sebelum tema tabel |
| Helper DataTables | `js/root/filterdatatables.js` | script.php setelah plugin DataTables |
| CSS WelcomePage | `css/welcomepage/welcome.css` | head.php, hanya controller WelcomePage |
| Banner bersama | `css/root/banner.css` | head.php, sekali untuk halaman admin |
| JavaScript inti | `js/root/scripts.bundle.js` | script.php setelah plugin global |
| JavaScript WelcomePage | `js/welcomepage/welcome.js` | script.php dengan defer, hanya controller WelcomePage |
| Gambar banner | `media/banners/faq-betawi-scatter.png` | Dirujuk banner.css |

Jalur tabel dihitung dari `public/assets/`. Banner di folder root dimuat sebagai aset bersama halaman admin. JavaScript WelcomePage tetap khusus modul dan ditemukan otomatis dari folder welcomepage.

Gaya tab dan tombol aksi Dashboard telah dipindahkan ke `css/root/theme.css`. Berkas `css/dashboard/dashboard.css` dan pemetaan CSS khusus Dashboard tidak lagi digunakan. Jangan membuat salinan gaya tema tersebut pada modul baru. Tab bergaris mengikuti selector `nav-line-tabs`, sedangkan tombol aksi bersama menggunakan `app-action` atau `btn-icon-primary`.

Urutan CSS saat ini menempatkan CSS WelcomePage sebelum banner bersama. Pertahankan urutan ini karena gaya banner mengikuti referensi Infinite dan menyesuaikan tampilan judul banner.

## URL dan referensi aset

`$templateBaseUrl`, `$templateEscape`, dan `$templateAsset` didefinisikan di head.php untuk dipakai partial Template. Nilai default baseURL aplikasi adalah `http://localhost/rsudpasarminggu/analisadata/`, dengan indexPage kosong. Konfigurasi lingkungan dapat memberikan override.

Pertahankan struktur internal plugin dan font yang dirujuk CSS. Simpan aset modul di `css/<modul>/` dan `js/<modul>/`, aset bersama di folder `root/`, serta media dan plugin secara terpisah.

Lihat [tata letak admin](../ui/admin-layout.md), [WelcomePage](../ui/welcome-page.md), dan [aturan query model](../database/model-query-guidelines.md). Pengujian hanya dilakukan atas perintah pengguna.
