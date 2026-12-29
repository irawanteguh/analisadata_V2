<div class="lp-visual" role="group" aria-label="Data Intelligence. Select a point or explore the list of services.">
    <div class="lp-space" aria-hidden="true">
        <canvas class="lp-fallback" width="1200" height="870"></canvas>
        <canvas class="lp-scene"></canvas>
        <noscript>
            <svg viewBox="0 0 800 580" fill="none" stroke="#009699">
                <?php for ($i = 0; $i < 36; $i++): ?>
                <path d="M0 <?= 232+$i*6 ?> C310 <?= 795-$i*11 ?> 410 <?= -220+$i*9 ?> 812 <?= 352-$i ?>" stroke-dasharray="0 6" stroke-linecap="round" stroke-width="2" opacity=".5"/>
                <?php endfor; ?>
                <path d="M45 349 192 160 332 284 539 102 721 159 642 377 332 284 280 458 45 349M192 160 539 102 642 377 280 458" opacity=".5"/>
                <?php foreach ([[45,349],[192,160],[332,284],[539,102],[721,159],[642,377],[280,458]] as [$x,$y]): ?>
                <circle cx="<?= $x ?>" cy="<?= $y ?>" r="6" fill="#00b7b9"/>
                <?php endforeach; ?>
            </svg>
        </noscript>
    </div>
    <svg class="lp-wires" viewBox="0 0 800 580" preserveAspectRatio="none" aria-hidden="true"></svg>
    <?php $i = 0; foreach (array_slice($menus, 0, 4, true) as $menu => $glyph): ?>
    <button type="button" class="lp-node lp-node-<?= $i ?>" style="--i:<?= $i++ ?>" aria-pressed="false">
        <?= $icon($glyph) ?><span><?= htmlspecialchars($menu, ENT_QUOTES, 'UTF-8') ?></span>
    </button>
    <?php endforeach; ?>
    <div class="lp-tip" role="tooltip" hidden></div>
</div>
