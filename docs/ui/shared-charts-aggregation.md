# Grafik dan agregasi bersama

[Kembali ke indeks](../README.md)

Template/script.php memuat js/root/aggregate.js dan js/root/charts.js sekali sebelum JavaScript modul. Pustaka ApexCharts berasal dari plugin global yang dimuat template.

## Agregasi

AppAggregate.create menerima groupBy, metrics, dan where. Hasilnya menyediakan add(rows), result(), dan clear(). AppAggregate.aggregate menyediakan agregasi langsung. Operasi yang tersedia adalah count, sum, avg, min, max, dan distinct. groupBy serta field metric dapat memakai nama kolom atau fungsi. Hasil disimpan per kelompok, sehingga Dashboard tidak menyimpan salinan semua row tahunan.

JavaScript modul menentukan filter bisnis, pivot bulan, urutan label, dan total. Perubahan definisi executive harus dinilai terhadap model dan seluruh pemanggil.

## Chart area

AppCharts.area(target, config) menerima values, categories, name, unit, height, colors, min, max, average, averageLabel, dataLabels, dan ariaLabel. Fungsi mengembalikan instance ApexCharts untuk dihancurkan sebelum render ulang.

Tinggi default 400px dengan padding atas grid 10px. Garis teal memakai kurva smooth dan area gradasi. Label data berlatar teal dan teks putih. Rentang sumbu mengikuti nilai terendah dikurangi 10% nilai absolutnya dan tertinggi ditambah 10% nilai absolutnya. Data konstan memakai padding minimal satu. min dan max eksplisit dapat mengganti rentang.

Anotasi rata-rata memakai garis merah #DC3545 setebal 3px dengan label merah dan teks putih. Perhitungan memasukkan nol dan mengabaikan null. Dashboard menggunakan dua belas bulan. Pembulatan hanya untuk tampilan, bukan mengubah nilai sumber atau rata-rata.

## Chart donut

AppCharts.donut(target, config) menerima values, labels, totalLabel, unit, height, colors, dataLabels, dan ariaLabel. Nilai negatif atau tidak valid diperlakukan nol. Donut menampilkan total di tengah serta legenda HTML di samping. Jumlah dan persentase ditempatkan sejajar untuk menghemat ruang.

Layout app-donut-layout, plot, legend, dan figures berada di css/root/theme.css. Legenda tetap mencantumkan kategori bernilai nol. Format angka menggunakan id-ID dengan maximumFractionDigits nol, termasuk label persentase.

Pengujian browser belum dijalankan untuk mencocokkan seluruh konfigurasi visual terbaru.
