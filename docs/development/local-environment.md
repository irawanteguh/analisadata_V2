# Lingkungan lokal

[Kembali ke indeks](../README.md)

## Hasil pemeriksaan awal

| Komponen | Lokasi atau versi |
| --- | --- |
| Direktori proyek | `E:\xampp\htdocs\rsudpasarminggu\analisadata` |
| PHP CLI XAMPP | `E:\xampp\php\php.exe`, versi 7.4.27 |
| Ekstensi aktif pada PHP CLI | `intl`, `json`, `mbstring`, `oci8` |
| Composer | `C:\composer\composer.phar`, versi 2.11.3 |
| Template sumber | `E:\xampp\htdocs\template\metronic-admin\html\theme\demo1\dist` |
| Framework target | CodeIgniter 4.4.8, belum terpasang saat pemeriksaan |

PHP CLI dan PHP yang dijalankan Apache dapat memakai konfigurasi berbeda. Pemeriksaan ini hanya mencakup CLI. Gunakan jalur PHP XAMPP secara eksplisit agar perintah tidak memilih instalasi PHP lain.

## Pemeriksaan tanpa instalasi

Jalankan di PowerShell dari direktori proyek.

```powershell
$php = 'E:\xampp\php\php.exe'
$composer = 'C:\composer\composer.phar'
$demo = 'E:\xampp\htdocs\template\metronic-admin\html\theme\demo1\dist'

& $php -v
& $php --ini
& $php -m | Select-String -Pattern '^(intl|json|mbstring|oci8)$'
& $php $composer --version

foreach ($file in @(
    'index.html',
    'assets\css\style.bundle.css',
    'assets\js\scripts.bundle.js',
    'assets\plugins\global\plugins.bundle.css',
    'assets\plugins\global\plugins.bundle.js'
)) {
    $path = Join-Path $demo $file
    if (-not (Test-Path -LiteralPath $path -PathType Leaf)) {
        throw "Berkas Metronic tidak ditemukan di $path"
    }
}
```

Periksa keluaran PHP dan daftar ekstensi. Berkas dependensi resmi CI4 4.4.8 mencantumkan dukungan untuk PHP 7.4 serta kebutuhan `intl`, `json`, dan `mbstring`. OCI8 baru diperlukan untuk integrasi Oracle. [Persyaratan CodeIgniter 4.4.8](https://raw.githubusercontent.com/codeigniter4/framework/v4.4.8/composer.json)

## Batas penggunaan

Dukungan resmi PHP 7.4 berakhir pada 28 November 2022. Gunakan lingkungan lokal tanpa data pasien untuk tahap awal dan tinjau kembali keamanan runtime serta dependensi sebelum produksi. [Daftar versi PHP yang sudah tidak didukung](https://www.php.net/eol.php)

Jika Composer menolak dependensi, catat nama paket, versi, dan alasan penolakan. Evaluasi kompatibilitasnya tanpa menonaktifkan pemeriksaan keamanan atau mengabaikan persyaratan platform.

Saat aplikasi tersedia, arahkan web server ke folder `public/`. Folder `app/`, `writable/`, konfigurasi, dan dokumentasi internal berada di luar direktori publik aplikasi.
