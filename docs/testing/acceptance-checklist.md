# Pemeriksaan tahap pertama

[Kembali ke indeks](../README.md)

Daftar berikut adalah referensi kriteria penerimaan. Jalankan pengujian hanya setelah perintah eksplisit pengguna sesuai [panduan agen](../../AGENTS.md). Permintaan implementasi atau perbaikan tidak otomatis mengizinkan pengujian. Pilih pemeriksaan minimum sesuai cakupan yang diminta, lalu tandai hasil yang benar-benar dijalankan. Jangan menjalankan seluruh daftar, banyak browser, banyak ukuran layar, benchmark, atau pengujian berulang tanpa diminta.

## Dokumentasi

- [ ] Buka setiap tautan lokal dari [indeks](../README.md) dan [panduan agen](../../AGENTS.md). Cocokkan kapitalisasi jalur dengan nama berkas.
- [ ] Pastikan setiap materi baru yang ditambahkan ke `docs/` termasuk dalam permintaan atau persetujuan pengguna.
- [ ] Periksa [referensi tabel](../database/table-reference.md). Pastikan setiap nama objek terverifikasi memiliki sumber metadata dan tidak ada contoh berisi data pasien.
- [ ] Pastikan contoh menggunakan `app/Modules/Home/`, `public/assets/css/root/`, dan `public/assets/js/root/`.
- [ ] Pastikan jalur aset modul mengikuti pola `css/home/` dan `js/home/`.
- [ ] Cocokkan versi PHP, lokasi Composer, dan berkas sumber dengan [pemeriksaan lingkungan](../development/local-environment.md).

## Setelah CI4 dan template terpasang

Dari direktori proyek, gunakan PowerShell untuk memeriksa dependensi, sintaks PHP, dan rute.

```powershell
$php = 'E:\xampp\php\php.exe'
& $php 'C:\composer\composer.phar' check-platform-reqs
if ($LASTEXITCODE -ne 0) { throw 'Persyaratan platform belum terpenuhi' }

Get-ChildItem -LiteralPath '.\app' -Recurse -File -Filter '*.php' |
    ForEach-Object {
        & $php -l $_.FullName
        if ($LASTEXITCODE -ne 0) { throw "Periksa $($_.FullName)" }
    }

& $php spark routes
```

Pastikan rute `GET /` mengarah ke modul Home. Jika memakai server lokal untuk uji mandiri, jalankan perintah berikut setelah `public/index.php` tersedia. Hentikan dengan `Ctrl+C`.

```powershell
& 'E:\xampp\php\php.exe' -S 127.0.0.1:8080 -t public
```

Buka `http://127.0.0.1:8080/`. Gunakan panel Network dan Console di browser untuk mengecek permintaan aset serta kesalahan JavaScript.

Bandingkan tampilan dengan [rancangan UI](../ui/admin-layout.md) dan uji perilaku menu mengikuti [alur UX](../ux/navigation-flow.md).

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Buka Beranda tanpa konfigurasi Oracle | Respons HTTP 200, judul Beranda dan sapaan terlihat, tanpa koneksi SIMRS. |
| Periksa tampilan desktop | Menu Beranda aktif. Sidebar dapat diperkecil dan dibuka kembali. |
| Uji layar ponsel, misalnya lebar 375 piksel | Tombol menu membuka dan menutup sidebar. Teks terlihat tanpa gulir horizontal. |
| Muat ulang tanpa cache browser | Setiap aset inti dimuat sekali. Tidak ada 404 untuk CSS, JavaScript, font, atau gambar yang dipakai. |
| Periksa cakupan aset | Hanya aset bersama, plugin yang diperlukan, dan aset Home yang diminta. Tidak ada aset User atau skrip demo. |
| Buka Beranda tanpa aset khusus Home | Bila tidak ada penyesuaian modul, halaman tetap berfungsi dengan aset bersama. |
| Periksa interaksi dan konsol | Tidak ada kesalahan JavaScript atau tautan yang mengarah ke halaman demo. |

Catat versi PHP, alamat lokal, ukuran layar, hasil tiap skenario, serta pesan kesalahan jika ada. Gunakan data sintetis dalam contoh dan tangkapan layar.
