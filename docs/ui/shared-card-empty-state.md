# Kartu dan empty state bersama

[Kembali ke indeks](../README.md)

Komponen ini berasal dari Dashboard dan telah dibuat umum agar dapat digunakan oleh modul lain. Implementasinya tidak mengubah struktur data atau menambahkan kueri.

## Aset dan pemuatan

| Aset | Pemuat | Penggunaan |
| --- | --- | --- |
| public/assets/css/root/card-layout.css | Template/head.php | Pola kartu analitik, judul, tab, dan tombol aksi |
| public/assets/js/root/empty-state.js | Template/script.php dengan defer | Pemantauan isi grafik dan tabel bertanda |
| public/assets/css/root/theme.css | Template/head.php | Tampilan app-empty-state, ikon teal, judul, dan deskripsi |

Muat masing-masing sekali. Jangan menggandakan aset bersama di folder modul. JavaScript modul tetap menangani pengambilan data, periode, dan pembaruan grafik atau tabel.

## Layout kartu

Tambahkan class app-card-layout ke wrapper modul. Kartu tetap menggunakan struktur Metronic card, card-header, card-title, card-toolbar, dan card-body. Tambahkan app-card-toolbar pada card-toolbar untuk menempatkan tombol aksi sejajar judul dan tab pada baris berikutnya.

Class bersama mengatur border kartu, padding, tipografi judul, tab horizontal yang dapat digulir, serta penyesuaian layar sempit. Warna tab dan tombol mengikuti theme.css. Tema dan outline tabel mengikuti table-theme.css.

Pertahankan ID grafik, tabel, tab, dan target href agar kontrak JavaScript modul tidak berubah. CSS Dashboard di css/dashboard/layout.css kini hanya menyimpan jarak kartu detail dan lebar minimum kolom nama. Modul lain boleh menambahkan aturan khusus tanpa menyalin seluruh card-layout.css.

## Penanda empty state

```html
<section class="app-card-layout" data-empty-state-scope
    data-empty-title="Belum ada data pada periode ini"
    data-empty-description="Ubah periode atau filter untuk melihat data yang tersedia.">
    <div id="module-chart" data-empty-chart></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nama</th><th>Jumlah</th></tr></thead>
            <tbody data-empty-table></tbody>
        </table>
    </div>
</section>
```

data-empty-state-scope membatasi wilayah pemantauan. data-empty-title dan data-empty-description bersifat opsional, dengan pesan umum bila tidak diisi. Dashboard memberikan judul khusus kunjungan melalui atribut wrapper.

Untuk grafik, pesan dibuat sebagai elemen setelah container data-empty-chart. Pesan disembunyikan ketika container memiliki elemen anak atau teks. Untuk tbody data-empty-table, pesan ditempatkan pada baris khusus dengan colspan mengikuti jumlah kolom header. Baris pesan dihapus ketika baris data tersedia dan ditambahkan kembali ketika tbody kosong.

MutationObserver menangani perubahan isi container yang sudah terdaftar saat inisialisasi. Container baru yang ditambahkan kemudian tidak otomatis didaftarkan. Jangan memakai penanda pada tabel yang dikelola pustaka lain tanpa menyesuaikan kontrak baris kosong pustaka tersebut.

## Batas perilaku

Komponen memantau perubahan atribut data-load-state pada wrapper. Nilai loading menampilkan spinner dan pesan Sedang mengambil data. Nilai ready memakai tampilan kosong bila container belum memiliki isi. Nilai error menyembunyikan empty state agar pesan kegagalan ditangani modul. Wrapper dengan data-rows-url menunggu status eksplisit. Wrapper tanpa status dan tanpa data-rows-url tetap memakai deteksi isi DOM.

Spinner app-loading-spinner berada di theme.css, dengan ukuran default 48px, dasar teal #087E82 dan lapisan light teal #B8E3DC. Bentuk lapisan menggunakan rotateX(65deg), rotasi 45 derajat, serta animasi bolak-balik satu detik. Animasi dimatikan jika pengguna memilih reduced motion. Ukuran dapat diubah melalui --app-spinner-size.

Posisi spinner mengikuti pusat app-empty-state yang sama dengan pesan kosong. Komponen ini dapat dipakai semua modul dan tidak bergantung pada event Dashboard. JavaScript modul cukup mengubah wrapper.dataset.loadState.

Grafik yang sudah memiliki elemen SVG tetapi tidak memiliki nilai tetap dianggap berisi oleh deteksi DOM. Jangan menggunakan pesan kosong sebagai bukti bahwa kueri database tidak menghasilkan data.

Pengujian hanya dilakukan atas perintah pengguna. Pembaruan dokumentasi ini tidak menjalankan testing atau verifikasi browser.
