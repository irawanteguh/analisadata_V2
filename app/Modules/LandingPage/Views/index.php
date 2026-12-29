<?php
$menus = require __DIR__ . '/../Config/public-menu.php';
$asset = static function ($file) {
    $path = 'assets/' . $file;
    return htmlspecialchars(function_exists('base_url') ? base_url($path) : $path, ENT_QUOTES, 'UTF-8');
};
// Link only to an existing GET route. During setup the page still works on its own.
$loginUrl = $loginUrl ?? '';
if (!$loginUrl && function_exists('service')) {
    $getRoutes = service('routes')->getRoutes('GET');
    foreach (['login', 'auth/login', 'signin', 'sign-in'] as $candidate) {
        if (isset($getRoutes[$candidate])) {
            $loginUrl = site_url($candidate);
            break;
        }
    }
}
$access = $loginUrl ? 'href="' . htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') . '"' :
    'href="#access" data-access aria-haspopup="dialog"';
$journey = [
    ['database', 'Data', 'Hanya angka jika tidak dimanfaatkan.'],
    ['chart', 'Informasi', 'Data yang ditampilkan menjadi informasi.'],
    ['insight', 'Wawasan', 'Data yang dianalisis menjadi wawasan.'],
    ['target', 'Keputusan, Perbaikan, dan Perubahan Nyata', 'Data yang ditampilkan, dianalisis, dan ditindaklanjuti.'],
];
$values = [
    ['data', 'Integrated Data', 'Multiple hospital sources.'],
    ['chart', 'Comprehensive Analytics', 'Clinical, operational, and financial.'],
    ['bulb', 'Actionable Insights', 'Meaningful insights for informed action.'],
    ['heart', 'Better Decisions', 'For higher quality healthcare.'],
];
$capabilities = [
    ['heart', 'Healthcare & Clinical Analytics', 'Explore patterns in visits, inpatient care and diagnoses.', 'M0 33h24l9-9 9 9h14L68 4l15 56 10-27h46'],
    ['pulse', 'Operational Intelligence', 'Follow patient flow, waiting times and workloads.', 'M0 48h18V30h21V17h21v20h21V24h23V9h22'],
    ['money', 'Financial & Claim Analytics', 'Examine billing and claims across care settings.', 'M0 57l20-8 19 3 31-23 19 5 35-25'],
    ['pill', 'Pharmacy & Diagnostic Analytics', 'Review pharmacy, radiology and laboratory activity.', 'M0 39Q24 1 49 33T98 31T141 26'],
    ['shield', 'Quality & Performance', 'Track quality indicators and compare performance over time.', 'M0 49h26l17-18 20 6 20-19 18 6 31-15'],
    ['network', 'Predictive & Data Intelligence', 'Explore trends and forecasts for hospital planning.', 'M0 51Q20 47 32 36T62 32T97 23T138 6'],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= $asset('media/favicon/favicon.png') ?>" type="image/png">
    <title>AnalisaData | Hospital Data Intelligence</title>
    <meta name="description" content="Connecting healthcare data and revealing meaningful insights for smarter hospital management.">
    <link rel="preload" href="<?= $asset('media/landingpage/fonts/plus-jakarta-sans.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= $asset('css/root/style.bundle.css') ?>">
    <link rel="stylesheet" href="<?= $asset('css/landingpage/landing.css') ?>">
    <script type="module" src="<?= $asset('js/landingpage/landing.js') ?>"></script>
</head>
<body class="lp" id="home">
<?php require __DIR__ . '/icons.php'; ?>
<?php $identity = '<img class="lp-brand-logo" src="' . $asset('media/logos/rsudpasarminggu.png') . '" alt="RSUD Pasar Minggu"><span>Analisa<span>Data</span></span>'; ?>
<a class="lp-skip" href="#intro">Skip to content</a>
<header class="lp-header">
    <div class="lp-shell lp-nav">
        <a class="lp-branding" href="#home"><?= $identity ?></a>
        <nav id="lp-links" aria-label="Main navigation">
            <a href="#home" aria-current="location">Home</a>
            <a href="#capabilities">Capabilities</a>
            <a href="#overview">Overview</a>
        </nav>
        <a class="lp-action lp-sign" <?= $access ?>>Sign In <?= $icon('enter') ?></a>
        <button type="button" class="lp-toggle" aria-controls="lp-links" aria-expanded="false" aria-label="Toggle menu"><?= $icon('menu') . $icon('close') ?></button>
    </div>
</header>
<main id="intro">
    <section class="lp-hero" aria-labelledby="lp-title">
        <div class="lp-shell lp-split">
            <div class="lp-copy">
                <div class="lp-kicker">From data to decisions</div>
                <h1 id="lp-title">The Intelligence<br>Behind <span>Better<br>Decisions.</span></h1>
                <p>Connecting healthcare data, transforming information, and revealing meaningful insights for smarter hospital management.</p>
                <div class="lp-actions">
                    <a class="lp-action" <?= $access ?>>Access Platform <?= $icon('arrow') ?></a>
                    <a class="lp-action lp-secondary" href="#capabilities">Explore Capabilities</a>
                </div>
            </div>
            <?php require __DIR__ . '/visual.php'; ?>
        </div>
        <div class="lp-shell lp-hero-foot">
            <a class="lp-scroll" href="#overview"><?= $icon('arrow') ?> Scroll to explore</a>
            <div class="lp-tools">
                <button class="lp-motion" type="button" aria-label="Pause motion" title="Pause motion" hidden><?= $icon('pause') . $icon('play') ?></button>
                <details class="lp-catalog">
                    <summary aria-label="Explore service names" title="Explore service names"><?= $icon('data') ?></summary>
                    <ul>
                        <?php foreach ($menus as $menu => $glyph): ?>
                        <li data-glyph="<?= $glyph ?>"><?= htmlspecialchars($menu, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            </div>
        </div>
    </section>
    <section id="overview" class="lp-shell lp-overview" lang="id" aria-label="Dari data menuju keputusan">
        <p class="lp-statement" data-reveal>
            Data yang tidak dimanfaatkan hanyalah <strong>angka.</strong> Data yang ditampilkan menjadi <strong>informasi.</strong>
            Data yang dianalisis menjadi <strong>wawasan.</strong> Namun, data yang ditampilkan, dianalisis, dan
            ditindaklanjuti akan menjadi <strong>keputusan, perbaikan, dan perubahan nyata.</strong>
        </p>
        <ol class="lp-journey" data-reveal>
            <?php foreach ($journey as $i => [$glyph, $title, $description]): ?>
            <li style="--order:<?= $i ?>">
                <span class="lp-step-icon"><?= $icon($glyph) ?></span>
                <div><h2><?= $title ?></h2><p><?= $description ?></p></div>
                <?php if ($i < 3): ?><span class="lp-connector"><?= $icon('arrow') ?></span><?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <section class="lp-shell lp-values" aria-label="Platform benefits" data-reveal>
        <?php foreach ($values as [$glyph, $title, $description]): ?>
        <div><?= $icon($glyph) ?><div><h3><?= $title ?></h3><p><?= $description ?></p></div></div>
        <?php endforeach; ?>
    </section>
    <section class="lp-shell lp-caps" id="capabilities" aria-labelledby="lp-caps-title">
        <div class="lp-kicker">Platform capabilities</div>
        <h2 id="lp-caps-title">Intelligence Across <span>Healthcare</span></h2>
        <div class="lp-grid" data-reveal>
            <?php foreach ($capabilities as $i => [$glyph, $title, $description, $line]): ?>
            <article style="--order:<?= $i ?>">
                <?= $icon($glyph) ?>
                <svg class="lp-spark" viewBox="0 0 145 65" aria-hidden="true"><path d="<?= $line ?>"/></svg>
                <h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= $description ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="lp-close" data-reveal>
        <h2>Better Data. <span>Better Decisions.</span></h2>
        <p>Transform healthcare data into meaningful insights and meaningful change.</p>
        <a class="lp-action" <?= $access ?>>Access Platform <?= $icon('arrow') ?></a>
    </section>
</main>
<footer class="lp-shell lp-footer">
    <a class="lp-branding" href="#home"><?= $identity ?></a>
    <span>Hospital Data Intelligence</span>
</footer>
<?php if (!$loginUrl): ?>
<dialog id="access" aria-labelledby="lp-access-title" lang="id">
    <h2 id="lp-access-title">Akses AnalisaData</h2>
    <p>Halaman masuk belum tersedia. Silakan hubungi pengelola AnalisaData untuk informasi akses.</p>
    <form method="dialog"><button class="lp-action">Tutup</button></form>
</dialog>
<?php endif; ?>
</body>
</html>
