<?php
$headerVisited = [];
$renderHeaderMenu = static function ($id, int $depth = 0) use (&$renderHeaderMenu, &$headerVisited, $menuRows, $children, $menuEscape, $templateBaseUrl, $activeMenus, $openMenus) {
    if (isset($headerVisited[$id])) {
        return;
    }
    $headerVisited[$id] = true;
    $row = $menuRows[$id];
    $items = $children[$id] ?? [];
    $name = $menuEscape($row['MODULES_NAME'] ?? '');
    $section = strtoupper(trim((string) ($row['PARENT'] ?? ''))) === 'C';
    if ($section && $depth > 0) {
        echo '<div class="menu-item"><div class="menu-content pb-2"><span class="menu-section text-muted text-uppercase fs-8 ls-1">' . $name . '</span></div></div>';
        foreach ($items as $child) {
            $renderHeaderMenu($child, $depth + 1);
        }
        return;
    }
    $path = trim(trim((string) ($row['PACKAGE'] ?? ''), '/') . '/' . trim((string) ($row['DEF_CONTROLLER'] ?? ''), '/'), '/');
    $href = !$section && $path !== '' && preg_match('~^[a-zA-Z0-9_/-]+$~D', $path) ? $menuEscape($templateBaseUrl . $path) : '';
    $active = isset($activeMenus[$id]) || isset($openMenus[$id]);
    $itemClass = $depth === 0 ? 'menu-item me-lg-1' : 'menu-item';
    if ($items) {
        $itemClass .= ' menu-lg-down-accordion';
    }
    $trigger = $depth === 0 ? 'click' : "{default:'click', lg: 'hover'}";
    $placement = $depth === 0 ? 'bottom-start' : 'right-start';
    echo '<div class="' . $itemClass . '"' . ($items ? ' data-kt-menu-trigger="' . $trigger . '" data-kt-menu-placement="' . $placement . '"' : '') . '>';
    $link = !$items && $href !== '';
    $linkClass = 'menu-link py-3' . ($active ? ' active' : '');
    echo $link ? '<a class="' . $linkClass . '" href="' . $href . '"' . (isset($activeMenus[$id]) ? ' aria-current="page"' : '') . '>' : '<span class="' . $linkClass . '"' . ($items ? ' tabindex="0"' : ' aria-disabled="true"') . '>';
    $icon = trim((string) ($row['ICON'] ?? ''));
    if ($depth > 0 && $icon !== '' && preg_match('/^[a-zA-Z0-9_ -]+$/D', $icon)) {
        echo '<span class="menu-icon"><i class="' . $menuEscape($icon) . ' fs-2" aria-hidden="true"></i></span>';
    }
    echo '<span class="menu-title">' . $name . '</span>';
    if ($items) {
        echo '<span class="menu-arrow' . ($depth === 0 ? ' d-lg-none' : '') . '"></span>';
    }
    echo $link ? '</a>' : '</span>';
    if ($items) {
        echo '<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown menu-rounded-0 py-lg-4 w-lg-225px">';
        foreach ($items as $child) {
            $renderHeaderMenu($child, $depth + 1);
        }
        echo '</div>';
    }
    echo '</div>';
};
?>
<div class="d-flex align-items-stretch" id="kt_header_nav">
    <div class="header-menu align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="300px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_header_menu_mobile_toggle" data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
        <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch" id="kt_header_menu" data-kt-menu="true">
            <?php if ($menuUnavailable): ?>
                <div class="menu-item"><span class="menu-content text-muted">Menu belum dapat dimuat.</span></div>
            <?php elseif (!$menuRows): ?>
                <div class="menu-item"><span class="menu-content text-muted">Belum ada menu aktif.</span></div>
            <?php else: ?>
                <?php
                foreach ($roots as $id) {
                    $renderHeaderMenu($id);
                }
                foreach (array_keys($menuRows) as $id) {
                    $renderHeaderMenu($id);
                }
                ?>
            <?php endif; ?>
        </div>
    </div>
</div>
