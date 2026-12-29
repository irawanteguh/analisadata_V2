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

Pemilihan aset menggunakan controller hasil pencocokan rute CI4 melalui `service('router')->controllerName()`. Dengan demikian URL `welcomepage` dan `WelcomePage/Welcomepage` memilih aset yang sama. Nama segmen URL tidak langsung digabungkan ke jalur berkas.

`$templateModuleAssets` berisi daftar CSS dan JavaScript untuk controller aktif. Saat menambahkan aset modul, daftarkan jalur yang diperlukan di pemetaan ini. Mekanisme saat ini berupa pemetaan eksplisit untuk WelcomePage, bukan pemindaian otomatis folder aset.

| Jenis | Lokasi | Pemuatan |
| --- | --- | --- |
| CSS plugin | `plugins/global/plugins.bundle.css` | head.php |
| CSS inti | `css/root/style.bundle.css` | head.php |
| Ikon | `plugins/global/bootstrap-icons/`, `plugins/global/fontawesome-6.5.1/` | head.php dan script.php sesuai jenis aset |
| Tema menu | `css/root/navigation-menu.css` | head.php |
| CSS WelcomePage | `css/welcomepage/welcome.css` | head.php, hanya controller WelcomePage |
| Banner bersama | `css/root/banner.css` | head.php, saat ini didaftarkan untuk WelcomePage |
| JavaScript inti | `js/root/scripts.bundle.js` | script.php setelah plugin global |
| JavaScript WelcomePage | `js/welcomepage/welcome.js` | script.php dengan defer, hanya controller WelcomePage |
| Gambar banner | `media/banners/faq-betawi-scatter.png` | Dirujuk banner.css |

Jalur tabel dihitung dari `public/assets/`. Banner di folder root merupakan aset yang dapat digunakan bersama, tetapi tidak harus dimuat pada halaman yang tidak memakainya. JavaScript WelcomePage tetap khusus modul.

Urutan CSS saat ini menempatkan CSS WelcomePage sebelum banner bersama. Pertahankan urutan ini karena gaya banner mengikuti referensi Infinite dan menyesuaikan tampilan judul banner.

## URL dan referensi aset

`$templateBaseUrl`, `$templateEscape`, dan `$templateAsset` didefinisikan di head.php untuk dipakai partial Template. Nilai default baseURL aplikasi adalah `http://localhost/rsudpasarminggu/analisadata/`, dengan indexPage kosong. Konfigurasi lingkungan dapat memberikan override.

Pertahankan struktur internal plugin dan font yang dirujuk CSS. Simpan aset modul di `css/<modul>/` dan `js/<modul>/`, aset bersama di folder `root/`, serta media dan plugin secara terpisah.

Lihat [tata letak admin](../ui/admin-layout.md), [WelcomePage](../ui/welcome-page.md), dan [aturan query model](../database/model-query-guidelines.md). Pengujian hanya dilakukan atas perintah pengguna.
