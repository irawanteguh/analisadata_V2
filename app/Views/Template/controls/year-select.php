<?php
// Pass a unique id and optional field name or selected year when including this partial.
$yearSelectOptions = $yearSelect ?? [];
$currentYear = (int) (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('Y');
$yearSelectId = (string) ($yearSelectOptions['id'] ?? 'period-year');
$yearSelectName = (string) ($yearSelectOptions['name'] ?? 'year');
$selectedYear = (int) ($yearSelectOptions['selected'] ?? $currentYear);
if ($selectedYear < 2015 || $selectedYear > $currentYear) {
    $selectedYear = $currentYear;
}
$yearSelectEscape = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<div class="app-toolbar-period" role="group" aria-label="Pemilihan tahun">
    <label for="<?= $yearSelectEscape($yearSelectId) ?>"><i class="bi bi-calendar3" aria-hidden="true"></i><span>Period</span></label>
    <select id="<?= $yearSelectEscape($yearSelectId) ?>" name="<?= $yearSelectEscape($yearSelectName) ?>" class="form-select form-select-sm form-select-solid" data-control="select2" data-hide-search="true" aria-label="Tahun periode">
        <?php for ($year = $currentYear; $year >= 2015; $year--): ?>
            <option value="<?= $year ?>"<?= $year === $selectedYear ? ' selected' : '' ?>><?= $year ?></option>
        <?php endfor; ?>
    </select>
</div>
