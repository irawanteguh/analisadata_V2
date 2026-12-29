<?php
// Fetch menu data for every page render, without session or persistent cache.
$menuRows = [];
$menuUnavailable = false;
try {
    if (class_exists(\App\Models\Modelrouting::class)) {
        foreach ((new \App\Models\Modelrouting())->getMenus('001', 'ANALISA', '1') as $row) {
            $row = array_change_key_case($row, CASE_UPPER);
            $menuRows[(string) $row['MODULES_ID']] = $row;
        }
    } else {
        $menuUnavailable = true;
    }
} catch (\Throwable $exception) {
    $menuUnavailable = true;
    if (function_exists('log_message')) {
        log_message('error', 'Sidebar database menu could not be loaded.');
    }
}
$menuEscape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$children = [];
$roots = [];
foreach ($menuRows as $id => $row) {
    $parent = trim((string) ($row['MODULES_HEADER_ID'] ?? ''));
    if ($parent !== (string) $id && isset($menuRows[$parent])) {
        $children[$parent][] = $id;
    } else {
        $roots[] = $id;
    }
}
$currentMenuPath = trim(rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)), '/');
$activeMenus = [];
$openMenus = [];
foreach ($menuRows as $id => $row) {
    if (!empty($children[$id]) || strtoupper(trim((string) ($row['PARENT'] ?? ''))) === 'C') {
        continue;
    }
    $path = trim(trim((string) ($row['PACKAGE'] ?? ''), '/') . '/' . trim((string) ($row['DEF_CONTROLLER'] ?? ''), '/'), '/');
    $target = trim(rawurldecode((string) parse_url($templateBaseUrl . $path, PHP_URL_PATH)), '/');
    if ($path === '' || !preg_match('~^[a-zA-Z0-9_/-]+$~D', $path) || $target !== $currentMenuPath) {
        continue;
    }
    $activeMenus[$id] = true;
    $parent = trim((string) ($row['MODULES_HEADER_ID'] ?? ''));
    $ancestors = [$id => true];
    while (isset($menuRows[$parent]) && !isset($ancestors[$parent])) {
        $ancestors[$parent] = true;
        $openMenus[$parent] = true;
        $parent = trim((string) ($menuRows[$parent]['MODULES_HEADER_ID'] ?? ''));
    }
}
$visited = [];
$renderMenu = static function ($id) use (&$renderMenu, &$visited, $menuRows, $children, $menuEscape, $templateBaseUrl, $activeMenus, $openMenus) {
    if (isset($visited[$id])) {
        return;
    }
    $visited[$id] = true;
    $row = $menuRows[$id];
    $items = $children[$id] ?? [];
    $name = $menuEscape($row['MODULES_NAME'] ?? '');
    if (strtoupper(trim((string) ($row['PARENT'] ?? ''))) === 'C') {
        echo '<div class="menu-item"><div class="menu-content pb-2"><span class="menu-section text-muted text-uppercase fs-8 ls-1 fw-bolder">' . $name . '</span></div></div>';
        foreach ($items as $child) {
            $renderMenu($child);
        }
        return;
    }
    $path = trim((string) ($row['PACKAGE'] ?? ''), '/') . '/' . trim((string) ($row['DEF_CONTROLLER'] ?? ''), '/');
    $path = trim($path, '/');
    $href = $path !== '' && preg_match('~^[a-zA-Z0-9_/-]+$~D', $path) ? $menuEscape($templateBaseUrl . $path) : '';
    $icon = trim((string) ($row['ICON'] ?? ''));
    if (!preg_match('/^[a-zA-Z0-9_ -]+$/D', $icon)) {
        $icon = '';
    }
    $active = isset($activeMenus[$id]);
    $open = isset($openMenus[$id]);
    echo '<div class="menu-item' . ($items ? ' menu-accordion' . ($open ? ' here show' : '') : '') . '"' . ($items ? ' data-kt-menu-trigger="click"' : '') . '>';
    $link = !$items && $href !== '';
    echo $link ? '<a class="menu-link' . ($active ? ' active' : '') . '" href="' . $href . '"' . ($active ? ' aria-current="page"' : '') . '>' : '<span class="menu-link"' . (!$items ? ' aria-disabled="true"' : '') . '>';
    echo $icon !== '' ? '<span class="menu-icon"><i class="' . $menuEscape($icon) . ' fs-2" aria-hidden="true"></i></span>' : '<span class="menu-bullet"><span class="bullet bullet-dot"></span></span>';
    echo '<span class="menu-title">' . $name . '</span>';
    if ($items) {
        echo '<span class="menu-arrow"></span>';
    }
    echo $link ? '</a>' : '</span>';
    if ($items) {
        echo '<div class="menu-sub menu-sub-accordion">';
        foreach ($items as $child) {
            $renderMenu($child);
        }
        echo '</div>';
    }
    echo '</div>';
};

$renderMenus = static function () use (&$visited, $menuUnavailable, $menuRows, $roots, $renderMenu) {
    $visited = [];
    if ($menuUnavailable) {
        echo '<div class="menu-item"><div class="menu-content text-muted">Menu belum dapat dimuat.</div></div>';
    } elseif (!$menuRows) {
        echo '<div class="menu-item"><div class="menu-content text-muted">Belum ada menu aktif.</div></div>';
    } else {
        foreach ($roots as $id) {
            $renderMenu($id);
        }
        foreach (array_keys($menuRows) as $id) {
            $renderMenu($id);
        }
    }
};
?>
<div class="aside-menu flex-column-fluid">
    <div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper"
         data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
         data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer"
         data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-arrow-gray-500"
             id="kt_aside_menu" data-kt-menu="true">
            <?php $renderMenus(); ?>
        </div>
    </div>
</div>
