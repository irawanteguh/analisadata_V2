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
$templateModuleAssets = ['css' => [], 'js' => []];
$templateController = ltrim((string) service('router')->controllerName(), '\\');
if (strcasecmp($templateController, 'App\\Modules\\WelcomePage\\Controllers\\Welcomepage') === 0) {
    $templateModuleAssets['css'] = ['css/welcomepage/welcome.css', 'css/root/banner.css'];
    $templateModuleAssets['js'] = ['js/welcomepage/welcome.js'];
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
<link rel="stylesheet" href="<?= $templateAsset('plugins/global/bootstrap-icons/bootstrap-icons.min.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('plugins/global/fontawesome-6.5.1/css/all.min.css') ?>" />
<link rel="stylesheet" href="<?= $templateAsset('css/root/navigation-menu.css') ?>" />
<?php foreach ($templateModuleAssets['css'] as $templateCss): ?>
<link rel="stylesheet" href="<?= $templateAsset($templateCss) ?>" />
<?php endforeach; ?>
