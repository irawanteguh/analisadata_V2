<section class="wp" aria-labelledby="wp-title">
<?php
$bannerNow = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta'));
$bannerHour = (int) $bannerNow->format('G');
$bannerGreeting = 'Selamat malam';
if ($bannerHour >= 5 && $bannerHour < 12) {
    $bannerGreeting = 'Selamat pagi';
} elseif ($bannerHour >= 12 && $bannerHour < 16) {
    $bannerGreeting = 'Selamat siang';
} elseif ($bannerHour >= 16 && $bannerHour < 19) {
    $bannerGreeting = 'Selamat sore';
}
$bannerDays = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$bannerMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$bannerName = trim((string) ($name ?? '')) ?: 'AnalisaData';
?>
    <section class="welcome-banner app-geometric-banner app-module-banner" aria-label="Selamat datang di AnalisaData">
        <div class="welcome-banner-content app-banner-heading">
            <span class="welcome-kicker"><span class="welcome-status-dot" aria-hidden="true"></span> ANALISADATA WORKSPACE</span>
            <span class="welcome-greeting d-block"><?= htmlspecialchars($bannerGreeting, ENT_QUOTES, 'UTF-8') ?>,</span>
            <h1 id="wp-title" class="welcome-title"><?= htmlspecialchars($bannerName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="welcome-subtitle">Selamat datang kembali. Mulai aktivitas Anda dan akses informasi yang dibutuhkan dalam satu ruang kerja.</p>
        </div>
        <aside class="welcome-date-panel" aria-label="Tanggal hari ini">
            <span class="welcome-calendar-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
            <span class="welcome-date-label">HARI INI</span>
            <p class="welcome-day"><?= $bannerDays[(int) $bannerNow->format('N')] ?></p>
            <p class="welcome-date"><?= $bannerNow->format('d') ?> <?= $bannerMonths[(int) $bannerNow->format('n')] ?> <?= $bannerNow->format('Y') ?></p>
            <span class="welcome-date-note">Semoga hari Anda produktif.</span>
        </aside>
    </section>
    <div class="wp-journey" aria-label="Alur pemanfaatan data">
        <?php foreach ([['01','database','Data','Mulai dari sumber yang tersedia.'],['02','bar-chart-line','Informasi','Pahami pola dan konteksnya.'],['03','lightbulb','Wawasan','Temukan makna di balik angka.'],['04','bullseye','Keputusan','Tentukan langkah selanjutnya.']] as [$number,$icon,$title,$description]): ?>
        <div class="wp-stage"><span class="wp-stage-icon"><i class="bi bi-<?= $icon ?>" aria-hidden="true"></i></span><div><small><?= $number ?></small><h2><?= $title ?></h2><p><?= $description ?></p></div></div>
        <?php endforeach; ?>
    </div>
    <section class="wp-modules" id="wp-modules" aria-labelledby="wp-modules-title">
        <div class="wp-section-head"><div><span class="wp-section-kicker">AKSES MODUL</span><h2 id="wp-modules-title">Ke mana Anda ingin mulai?</h2><p>Pilih modul dari navigasi aplikasi untuk melanjutkan pekerjaan Anda.</p></div><label class="wp-search" hidden><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Cari modul</span><input type="search" placeholder="Cari modul…" autocomplete="off"></label></div>
        <div class="wp-module-grid"></div>
        <p class="wp-empty">Gunakan menu di sidebar atau header untuk membuka modul yang tersedia.</p>
        <noscript><p class="wp-empty">Akses modul tersedia melalui navigasi utama aplikasi.</p></noscript>
    </section>
    <aside class="wp-note"><span class="wp-note-icon"><i class="bi bi-compass" aria-hidden="true"></i></span><div><h2>Dari data menuju perubahan nyata.</h2><p>Gunakan konteks yang tepat saat membaca informasi, lalu jadikan wawasan sebagai dasar tindak lanjut.</p></div><span class="wp-note-end">AnalisaData <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span></aside>
</section>
