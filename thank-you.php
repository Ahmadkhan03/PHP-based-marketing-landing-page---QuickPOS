<?php

declare(strict_types=1);

require __DIR__ . '/src/helpers.php';
require __DIR__ . '/src/icons.php';

$content = require __DIR__ . '/src/content.php';

$sent = flash_pull('contact_sent');

// Reached directly, without submitting the form.
if (!is_array($sent)) {
    redirect('index.php#contact');
}

$pageTitle = 'Thank you | QuickPOS';

require __DIR__ . '/includes/layout-top.php';
?>

<section class="section thanks" aria-labelledby="thanks-title">
    <div class="container">
        <div class="thanks-card">
            <span class="thanks-icon"><?= icon('check') ?></span>
            <h1 id="thanks-title">Thanks, <?= e($sent['name']) ?>!</h1>
            <p>Your message is in. Someone from the QuickPOS team will reply within one working day.</p>
            <p class="form-note">This is a demo: no email was sent and nothing was stored.</p>
            <a class="btn btn-primary" href="index.php">Back to QuickPOS <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
