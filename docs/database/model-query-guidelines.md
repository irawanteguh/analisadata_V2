# Aturan model AnalisaData

[Kembali ke indeks](../README.md)

Aturan ini melengkapi [panduan utama](../../AGENTS.md) dan berlaku untuk model bersama maupun model di `app/Modules/<NamaModul>/Models/` melalui rujukan panduan utama. Tetap gunakan PHP 7.4 dan CI4.

## Penulisan query model

Dashboard memiliki pengecualian yang diminta pengguna untuk mengambil row dan melakukan agregasi di JavaScript bersama. Untuk volume tahunan, method getIgdRows, getRiRows, dan getRjRows mengembalikan Generator dengan getUnbufferedRow('array'), serta freeResult dalam finally. Pertahankan kontrak streaming pada controller. Aturan hasil array atau objek di bawah tetap berlaku untuk model biasa. Lihat [alur data Dashboard](../analytics/dashboard-data-flow.md).

- Satu method memiliki satu tujuan pengambilan data, parameter eksplisit, dan SQL utuh dalam variabel `$query`. Jangan menambahkan pembentuk SQL generik untuk operasi sederhana.
- Tulis keyword SQL dengan huruf kapital dan susun SELECT, FROM, JOIN, ON, WHERE, ORDER BY pada baris terpisah. Kolom SELECT ditulis satu per baris. Gunakan alias tabel A, B, C sesuai kebutuhan dan alias hasil yang jelas.
- Tulis relasi JOIN secara eksplisit. Pilih INNER JOIN atau LEFT JOIN sesuai kebutuhan data HMVC. Larangan LEFT JOIN khusus SATUSEHAT tidak diperluas ke HMVC.
- Gunakan binding `?` atau named binding untuk nilai parameter. Jangan menggabungkan input pengguna ke string SQL. Jangan menyalin query lama yang rentan SQL injection.
- Jalankan `$recordset = $this->db->query($query, $bindings);` lalu kembalikan hasil CI4 dengan `getResult()` untuk objek atau `getResultArray()` untuk array, sesuai kontrak pemanggil. Jangan memakai `result()` atau `row()` CI3. Jangan mengubah bentuk hasil yang sudah dipakai tanpa memperbarui pemanggil.
- Pertahankan filter bisnis, kardinalitas, dan pengurutan. Normalisasi tampilan, penyaringan presentasi, atau pemetaan nama boleh ditempatkan di controller. Perhitungan dan agregasi data besar dilakukan di SQL atau model.
- Model tidak membaca request, menghasilkan HTML, atau mengembalikan respons HTTP. Agen tetap hanya boleh mengeksekusi operasi baca database. Pelaksanaan pengujian menunggu perintah eksplisit pengguna sesuai panduan utama.

## Contoh format

Contoh berikut menunjukkan kontrak katalog menu. Filter dan pengurutan pada method lain tetap mengikuti kebutuhan bisnisnya. Jangan menghapus filter aktif pada query menu aktif hanya karena contoh katalog ini tidak memakainya.

```php
public function getDatacatalog(string $location, string $source): array
{
    $query = <<<'SQL'
        SELECT
            A.MODULES_ID,
            A.MODULES_NAME,
            A.MODULES_HEADER_ID,
            A.PARENT,
            A.PACKAGE,
            A.DEF_CONTROLLER,
            A.ICON,
            A.AKTIF
        FROM SR01_GEN_MODULES_MS A
        WHERE A.LOKASI_ID = ?
            AND A.SOURCECODE = ?
        ORDER BY A.URUT, A.MODULES_ID
        SQL;

    $recordset = $this->db->query($query, [$location, $source]);
    if ($recordset === false) {
        throw new \RuntimeException('Query katalog menu gagal.');
    }

    return $recordset->getResultArray();
}
```
