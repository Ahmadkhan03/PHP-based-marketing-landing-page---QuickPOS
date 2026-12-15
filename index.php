<?php

declare(strict_types=1);

require __DIR__ . '/src/helpers.php';
require __DIR__ . '/src/icons.php';

$content = require __DIR__ . '/src/content.php';

$pageTitle = 'QuickPOS: Point of Sale for Modern Retail';

require __DIR__ . '/includes/layout-top.php';
?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">Point of sale, minus the wait</p>
            <h1 id="hero-title">Ring up sales in seconds. <span class="hl">Know your shop</span> by close.</h1>
            <p class="lede">
                QuickPOS brings checkout, stock and customer records into one fast till that
                runs on the tablet you already own, for shops, cafes and growing chains.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="#pricing">Get Started <?= icon('arrow') ?></a>
                <a class="btn btn-ghost" href="#features">See features</a>
            </div>
            <ul class="hero-proof">
                <li><strong>14-day</strong> free trial</li>
                <li><strong>No</strong> card needed</li>
                <li><strong>Works</strong> offline</li>
            </ul>
        </div>

    </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
