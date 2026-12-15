<?php
/** @var array $content */
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="index.php#top" aria-label="QuickPOS home">
                <span class="brand-mark" aria-hidden="true">Q</span>
                <span class="brand-name">Quick<strong>POS</strong></span>
            </a>
            <p>The point of sale that keeps the queue moving.</p>
            <ul class="socials" aria-label="Social media">
                <?php foreach ($content['socials'] as $social): ?>
                    <li>
                        <a href="<?= e($social['href']) ?>" aria-label="QuickPOS on <?= e($social['label']) ?> (placeholder)">
                            <?= icon($social['icon']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php foreach ($content['footer_links'] as $heading => $links): ?>
            <div class="footer-col">
                <h3><?= e($heading) ?></h3>
                <ul>
                    <?php foreach ($links as $link): ?>
                        <li><a href="index.php<?= e($link['href']) ?>"><?= e($link['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> QuickPOS. All rights reserved.</p>
        <p>A CS4002 Software Project Management semester project. QuickPOS is a fictional product.</p>
    </div>
</footer>

<script src="assets/js/main.js" defer></script>
</body>
</html>
