<?php
// Single stroke family for the landing page. The same symbols serve the orbit and cards.
$paths = [
    'arrow' => 'M4 12h16m-6-6 6 6-6 6',
    'enter' => 'M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5M3 12h13m-5-5 5 5-5 5',
    'menu' => 'M3 6h18M3 12h18M3 18h18',
    'close' => 'M5 5l14 14M19 5 5 19',
    'pause' => 'M8 5v14M16 5v14',
    'play' => 'M6 4v16l13-8Z',
    'database' => 'M3 6a9 3.5 0 1 0 18 0 9 3.5 0 1 0-18 0v12c0 4.6 18 4.6 18 0V6M3 12c0 4.6 18 4.6 18 0',
    'chart' => 'M3 3v16a2 2 0 0 0 2 2h16M8 16V9m5 7V4m5 12v-6',
    'insight' => 'M18.5 10.5a8 8 0 1 1-16 0 8 8 0 1 1 16 0Zm-2.3 5.7 5.3 5.3M6 13l3.3-3.5 2.6 2 3-4',
    'target' => 'M20.7 9.7A9 9 0 1 1 14.3 3M16.6 11a5 5 0 1 1-4-4M12 12l7-7m-3 3 .5-4L20 1v3l3 .4L20 8Z',
    'patient' => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM3 21v-2a6 6 0 0 1 6-6h6a6 6 0 0 1 6 6v2M12 16v5m-2.5-2.5h5',
    'file' => 'M8 4H5a1 1 0 0 0-1 1v16h16V5a1 1 0 0 0-1-1h-3M8 2h8v4H8zM8 16h2l2-5 2 6 1-3h2',
    'pulse' => 'M2 12h5l3-9 4 18 3-9h5',
    'scan' => 'M3 8V4a1 1 0 0 1 1-1h4m8 0h4a1 1 0 0 1 1 1v4m0 8v4a1 1 0 0 1-1 1h-4m-8 0H4a1 1 0 0 1-1-1v-4M2 12h20M8 9a5 5 0 0 1 8 0M8 15a5 5 0 0 0 8 0',
    'pill' => 'M4 12 12 4a5.65 5.65 0 0 1 8 8l-8 8a5.65 5.65 0 0 1-8-8ZM8 8l8 8',
    'shield' => 'M12 2c3 2 5 3 9 3v6c0 6-5 9-9 11-4-2-9-5-9-11V5c4 0 6-1 9-3ZM8 12l3 3 5-6',
    'bed' => 'M2 5v15m20-2v2M2 16h20v-4a3 3 0 0 0-3-3h-7v7M9 10a2.3 2.3 0 1 1-4.6 0A2.3 2.3 0 0 1 9 10Z',
    'trend' => 'M3 18l7-7 4 4 7-9m-6 0h6v6',
    'clock' => 'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0ZM12 6v6l4 2',
    'lab' => 'M8 3h8m-6 0v7L4 19q-1 2 2 2h12q3 0 2-2l-6-9V3M7 15h10',
    'data' => 'M12 3l10 5-10 5L2 8zM2 12l10 5 10-5M2 16l10 5 10-5',
    'bulb' => 'M9 18v-2a7 7 0 1 1 6 0v2ZM10 21h4m-2-4v-6l2-2m-2 2-2-2',
    'heart' => 'M3 10C1 4 8 1 12 6c4-5 11-2 9 4M4 15l8 7 8-7M2 13h6l2-4 3 8 2-4h7',
    'money' => 'M5 2h14v20l-3.5-2L12 22l-3.5-2L5 22ZM15 7h-4a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4H9m3-10v2m0 8v2',
    'network' => 'M14 5a2 2 0 1 1-4 0 2 2 0 1 1 4 0ZM7 18a2 2 0 1 1-4 0 2 2 0 1 1 4 0Zm14 0a2 2 0 1 1-4 0 2 2 0 1 1 4 0ZM6 16l5-9m2 0 5 9M7 18h10M12 12v1',
];
$icon = static function ($name) {
    return '<svg class="lp-icon" aria-hidden="true" viewBox="0 0 24 24"><use href="#lp-' . $name . '"/></svg>';
};
?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <?php foreach ($paths as $name => $path): ?>
            <path id="lp-<?= $name ?>" d="<?= $path ?>"/>
        <?php endforeach; ?>
        <symbol id="lp-brand" viewBox="0 0 44 44">
            <path fill="#009b9c" d="M17 2h10a3 3 0 0 1 3 3v9h9a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-9v9a3 3 0 0 1-3 3H17a3 3 0 0 1-3-3v-9H5a3 3 0 0 1-3-3V17a3 3 0 0 1 3-3h9V5a3 3 0 0 1 3-3Z"/>
            <path d="M14 30H5a3 3 0 0 1-3-3V17a3 3 0 0 1 3-3h9V5a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v9Z" fill="#0bc3bc"/>
            <path d="M7 23h7l4-7 5 13 5-10 3 4h6" stroke="white" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
        </symbol>
    </defs>
</svg>
