# Referensi tabel dan view

[Kembali ke indeks](../README.md)

Dokumen ini memetakan kebutuhan aplikasi ke objek basis data. Tabel menu `SR01_GEN_MODULES_MS` telah diperkenalkan melalui SQL dari pengguna. Metadata Oracle, tipe kolom, dan constraint belum diverifikasi melalui database. Nama pada daftar kebutuhan analitik di bawah merupakan istilah bisnis, bukan nama objek Oracle.

## SR01_GEN_MODULES_MS

Sumber referensi adalah kueri menu yang diberikan pengguna dalam percakapan proyek. Tabel digunakan oleh `app/Models/Modelrouting.php` untuk memasok sidebar `app/Views/Template/aside-menu.php`. Pemilik skema dan makna formal satu baris belum dikonfirmasi. Implementasi memperlakukan satu baris sebagai satu entri menu atau judul kelompok.

### Kolom yang diketahui dari kueri pengguna

Tipe Oracle, ukuran, nullable, constraint, dan klasifikasi sensitivitas semua kolom berikut belum diverifikasi.

| Kolom | Penggunaan yang diketahui |
| --- | --- |
| MODULES_ID | Identitas entri yang digunakan implementasi; status primary key database belum diverifikasi |
| MODULES_NAME | Teks menu atau judul kelompok |
| MODULES_VERSION | Dipilih dalam kueri; belum digunakan untuk tampilan |
| MODULES_HEADER_ID | Diasumsikan implementasi sebagai referensi ke MODULES_ID induk; relasi dan kardinalitas belum dikonfirmasi |
| PACKAGE | Digabungkan dengan DEF_CONTROLLER sebagai URL relatif; format aktual belum dikonfirmasi |
| DEF_CONTROLLER | Bagian tujuan navigasi; format aktual belum dikonfirmasi |
| PARENT | Nilai 'C' ditetapkan pengguna sebagai judul kelompok menu |
| ICON | Dipakai implementasi sebagai kelas CSS ikon; format nilai aktual belum dikonfirmasi |
| LOKASI_ID | Filter lokasi bernilai '001' pada pemanggilan sidebar saat ini |
| AKTIF | Filter menu aktif bernilai '1' |
| SOURCECODE | Filter aplikasi bernilai 'ANALISA' |
| URUT | Kolom pengurutan menu yang ditambahkan atas instruksi pengguna; tipe dan constraint belum diverifikasi |

### Filter dan pemuatan

- Method `getMenus(string $location, string $source, string $active): array` menerima parameter eksplisit dengan binding SQL.
- Sidebar memanggil `getMenus('001', 'ANALISA', '1')` setiap permintaan halaman, tanpa cache persisten atau session menu.
- Hasil menggunakan `getResultArray()`. Model tidak menetapkan properti `$table`, `$primaryKey`, atau `$returnType`, sesuai arahan pengguna.
- Kueri menu memilih A.URUT dan menggunakan ORDER BY A.URUT, A.MODULES_ID secara menaik. Struktur submenu mempertahankan urutan hasil query.
- Header memakai daftar yang sudah dimuat sidebar tanpa kueri tambahan. Penanda aktif mengikuti URL halaman dan induk sidebar dibuka otomatis.
- Akses model hanya membaca data. Menu yang tampil tidak menggantikan pemeriksaan otorisasi pada rute tujuan.

Belum ada eksekusi kueri, pemeriksaan metadata, atau pengujian koneksi untuk memverifikasi referensi ini.

## Daftar kebutuhan data

| Kebutuhan | Sumber yang direncanakan | Makna satu baris yang perlu dikonfirmasi | Status |
| --- | --- | --- | --- |
| Kunjungan pelayanan | Oracle SIMRS | Satu kunjungan atau satu tindakan dalam kunjungan | Perlu pemetaan |
| Unit pelayanan | Oracle SIMRS | Satu unit atau satu versi unit untuk periode tertentu | Perlu pemetaan |
| Transaksi keuangan | Oracle SIMRS | Satu tagihan, rincian tagihan, atau pembayaran | Perlu pemetaan |
| Pengguna dan peran | Penyimpanan aplikasi | Satu akun, satu peran, atau satu penugasan peran | Rancangan belum ditetapkan |
| Pengaturan dasbor | Penyimpanan aplikasi | Satu pengaturan interval pembaruan per dasbor | Rancangan belum ditetapkan |

## Format referensi per objek

Setelah ada konfirmasi pengguna untuk mendokumentasikan objek, gunakan satu bagian per tabel atau view. Gunakan nama persis dari metadata Oracle. Jika informasi belum tersedia, tandai sebagai **belum terverifikasi**.

| Atribut | Informasi yang dicatat |
| --- | --- |
| Identitas | Sistem sumber, pemilik skema, nama objek, dan jenis objek seperti tabel atau view |
| Fungsi | Tujuan penggunaan, arti satu baris, modul dan indikator terkait |
| Kunci dan relasi | Primary key atau kunci logis, foreign key, kolom penghubung, dan kardinalitas |
| Waktu dan status | Kolom tanggal acuan, aturan periode, pembatalan, dan koreksi |
| Akses | Jenis akses, batasan unit, sensitivitas kolom, dan kebutuhan penyamaran |
| Bukti verifikasi | Referensi DDL atau kamus data yang diizinkan, tanggal verifikasi, dan status |

### Format kamus kolom

| Nama kolom | Tipe Oracle dan ukuran | Boleh NULL | Peran kunci | Arti bisnis | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `<nama_kolom>` | `<tipe>` | Ya / Tidak | PK / FK / lainnya | Definisi dan satuan | Klasifikasi akses |

### Format relasi

| Objek dan kolom asal | Objek dan kolom tujuan | Kardinalitas | Aturan penggabungan | Risiko duplikasi |
| --- | --- | --- | --- | --- |
| `<asal.kolom>` | `<tujuan.kolom>` | 1:1 / 1:N / N:M | Kondisi dan filter yang berlaku | Pengaruh ke hasil agregasi |

## Pemeriksaan sebelum memakai data

1. Konfirmasi nama objek, tipe kolom, dan relasi dengan metadata yang diizinkan. Bedakan kunci yang didefinisikan database dari kunci logis hasil analisis.
2. Periksa arti satu baris sebelum menghitung indikator. Misalnya, satu kunjungan dengan tiga tindakan dapat menghasilkan tiga baris setelah penggabungan. Hitung kunjungan menggunakan identitas kunjungan yang sudah diverifikasi.
3. Cocokkan hasil agregasi dengan laporan pembanding untuk unit dan periode yang sama. Catat aturan pembatalan dan koreksi.
4. Gunakan metadata serta contoh sintetis. Jangan menyalin rekam medis, nama pasien, kredensial, atau hasil kueri produksi ke dokumentasi.

Lihat [rencana analitik](../analytics/hospital-bi.md) dan [aturan konfirmasi](../../AGENTS.md) sebelum memperluas referensi ini.
