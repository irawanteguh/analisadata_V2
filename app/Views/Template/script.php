<script>
    var hostUrl = <?= json_encode(
        $templateBaseUrl . 'assets/',
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;
</script>
<!-- Load global plugins before the Metronic components. -->
<script src="<?= $templateAsset('plugins/global/plugins.bundle.js') ?>"></script>
<script defer src="<?= $templateAsset('plugins/global/fontawesome-6.5.1/js/all.min.js') ?>"></script>
<script src="<?= $templateAsset('js/root/scripts.bundle.js') ?>"></script>
<script defer src="<?= $templateAsset('plugins/custom/datatables/datatables.bundle.js') ?>"></script>
<script defer src="<?= $templateAsset('js/root/filterdatatables.js') ?>"></script>
<script defer src="<?= $templateAsset('js/root/empty-state.js') ?>"></script>
<script defer src="<?= $templateAsset('js/root/aggregate.js') ?>"></script>
<script defer src="<?= $templateAsset('js/root/downloadexcel.js') ?>"></script>
<script defer src="<?= $templateAsset('js/root/charts.js') ?>"></script>
<?php
$templateModuleJs = [];
foreach ($templateModuleCandidates as $templateJsModule) {
    $templateJsDirectory = FCPATH . 'assets/js/' . $templateJsModule;
    if (is_dir($templateJsDirectory)) {
        $templateModuleJs = glob($templateJsDirectory . '/*.js') ?: [];
        break;
    }
}
?>
<?php foreach ($templateModuleJs as $templateJs): ?>
<script defer src="<?= $templateAsset('js/' . $templateJsModule . '/' . basename($templateJs)) ?>"></script>
<?php endforeach; ?>
