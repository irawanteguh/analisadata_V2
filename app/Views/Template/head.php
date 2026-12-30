<?php
// Support both CI4 rendering and the local XAMPP preview.
$templateBaseUrl = function_exists('base_url')
    ? rtrim(base_url(), '/') . '/'
    : '/rsudpasarminggu/analisadata/';
$templateEscape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$templateAsset = static function ($path) use ($templateBaseUrl, $templateEscape) {
    return $templateEscape($templateBaseUrl . 'assets/' . ltrim($path, '/'));
};
$templateTitle = $pageTitle ?? 'AnalisaData | Hospital Data Intelligence';
$templateDescription = $pageDescription ?? 'Platform analisis data rumah sakit untuk mendukung pengambilan keputusan.';
$templateModuleCandidates = [];
$templateSegment = strtolower((string) service('uri')->getSegment(1, ''));
if (preg_match('/^[a-z0-9_-]+$/D', $templateSegment)) {
    $templateModuleCandidates[] = $templateSegment;
}
$templateControllerParts = explode('\\', ltrim((string) service('router')->controllerName(), '\\'));
if (($templateControllerParts[0] ?? '') === 'App' && ($templateControllerParts[1] ?? '') === 'Modules') {
    $templateModule = strtolower($templateControllerParts[2] ?? '');
    if (preg_match('/^[a-z0-9_-]+$/D', $templateModule)) {
        $templateModuleCandidates[] = $templateModule;
    }
}
$templateModuleCandidates = array_unique($templateModuleCandidates);
$templateModuleCss = [];
foreach ($templateModuleCandidates as $templateModule) {
    $templateCssDirectory = FCPATH . 'assets/css/' . $templateModule;
    if (is_dir($templateCssDirectory)) {
        $templateModuleCss = glob($templateCssDirectory . '/*.css') ?: [];
        break;
    }
}
?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<base href="<?= $templateEscape($templateBaseUrl) ?>" />
<title><?= $templateEscape($templateTitle) ?></title>
<meta name="description" content="<?= $templateEscape($templateDescription) ?>" />
<meta property="og:locale" content="id_ID" />
<meta property="og:type" content="website" />
<meta property="og:title" content="<?= $templateEscape($templateTitle) ?>" />
<meta property="og:description" content="<?= $templateEscape($templateDescription) ?>" />
<meta property="og:site_name" content="AnalisaData" />
<link rel="icon" href="<?= $templateAsset('media/favicon/favicon.png') ?>" type="image/png" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
<link rel="stylesheet" href="<?= $templateAsset('plugins/global/plugins.bundle.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/style.bundle.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('plugins/custom/datatables/datatables.bundle.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('plugins/global/bootstrap-icons/bootstrap-icons.min.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('plugins/global/fontawesome-6.5.1/css/all.min.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/navigation-menu.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/theme.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/table-theme.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/card-layout.css') ?>" />
<?php foreach ($templateModuleCss as $templateCss): ?>
<link rel="stylesheet" href="<?= $templateAsset('css/' . $templateModule . '/' . basename($templateCss)) ?>" />
<?php endforeach; ?>
<link rel="stylesheet" href="<?= $templateAsset('css/root/banner.css') ?>" />
