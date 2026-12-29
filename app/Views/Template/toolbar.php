<?php
$topbarFiles = [];
$topbarPackage = '';
$topbarController = '';
$topbarClass = ltrim((string) service('router')->controllerName(), '\\');
$topbarParts = explode('\\', $topbarClass);
if (count($topbarParts) === 5 && $topbarParts[0] === 'App' && $topbarParts[1] === 'Modules' && $topbarParts[3] === 'Controllers') {
    $topbarPackage = $topbarParts[2];
    $topbarController = $topbarParts[4];
}
if (preg_match('/^[a-zA-Z0-9_]+$/D', $topbarPackage) && preg_match('/^[a-zA-Z0-9_]+$/D', $topbarController)) {
    foreach (['breadcrumb', 'progress', 'team', 'filter', 'toolbar'] as $topbarPart) {
        foreach (array_unique([ucfirst($topbarPart), $topbarPart, $topbarPart === 'toolbar' ? 'tollbar' : $topbarPart]) as $topbarFolder) {
            foreach (array_unique([$topbarController, strtolower($topbarController)]) as $topbarFilename) {
                $topbarCandidate = APPPATH . 'Modules/' . $topbarPackage . '/' . $topbarFolder . '/' . $topbarFilename . '.php';
                if (is_file($topbarCandidate)) {
                    $topbarFiles[$topbarPart] = $topbarCandidate;
                    break 2;
                }
            }
        }
    }
}
$filterHtml = '';
if (isset($topbarFiles['filter'])) {
    ob_start();
    require $topbarFiles['filter'];
    $filterHtml = ob_get_clean();
}
$showFilter = trim($filterHtml) !== '' && preg_match('/<[^>]+>/', $filterHtml);
?>
<?php if ($topbarFiles): ?><div class="toolbar" id="kt_toolbar"><div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
    <?php
    foreach (['breadcrumb', 'progress', 'team'] as $topbarPart) {
        if (isset($topbarFiles[$topbarPart])) {
            require $topbarFiles[$topbarPart];
        }
    }
    ?>
</div>
<div class="d-flex align-items-center flex-wrap gap-3 py-1<?= strtolower($topbarPackage) === 'inpatient' && strtolower($topbarController) === 'monpasienstunting' ? ' stunting-toolbar-host' : '' ?>">
    <?php if ($showFilter): ?>
        <button type="button" class="btn btn-sm btn-flex btn-light btn-active-primary fw-bolder" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
            <span class="svg-icon svg-icon-5 svg-icon-gray-500 me-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 8.5 15.1223 8.5 16.1819V19.5072C8.5 20.2189 9.2223 20.7028 9.8805 20.432L12.8805 19.1977C13.2553 19.0435 13.5 18.6783 13.5 18.273V13.8372C13.5 12.8089 13.8171 11.8056 14.408 10.964L18.8943 4.57465C19.3596 3.912 18.8856 3 18.0759 3Z" fill="black"/></svg></span>
            Filter
        </button>
        <div class="menu menu-sub menu-sub-dropdown w-250px w-md-400px" data-kt-menu="true" id="kt_module_filter_menu">
            <div class="px-7 py-5"><div class="fs-5 text-dark fw-bolder">Pilihan Filter</div></div>
            <div class="separator border-gray-200"></div>
            <form class="px-7 py-5" id="kt_module_filter_form">
                <?= $filterHtml ?>
                <div class="d-flex justify-content-end">
                    <button type="reset" class="btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true">Reset</button>
                    <button type="button" class="btn btn-sm btn-primary btn-apply" data-kt-menu-dismiss="true">Terapkan</button>
                </div>
            </form>
        </div>
    <?php endif; ?>
    <?php
    if (isset($topbarFiles['toolbar'])) {
        require $topbarFiles['toolbar'];
    }
    ?>
</div>
</div></div>
<?php endif; ?>
