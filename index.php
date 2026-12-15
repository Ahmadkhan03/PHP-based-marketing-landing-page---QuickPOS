<?php

declare(strict_types=1);

require __DIR__ . '/src/helpers.php';
require __DIR__ . '/src/icons.php';
require __DIR__ . '/src/ContactValidator.php';

$content = require __DIR__ . '/src/content.php';

start_session();
$errors = flash_pull('contact_errors', []);
$old = flash_pull('contact_old', ['name' => '', 'email' => '', 'message' => '']);
$token = csrf_token();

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

        <div class="hero-visual" aria-label="QuickPOS register screen showing a cart and a printed receipt" role="img">
            <div class="device">
                <div class="device-screen">
                    <div class="pos-top">
                        <span class="pos-brand"><span class="dot"></span> QuickPOS · Till 01</span>
                        <span class="pos-time">10:42</span>
                    </div>
                    <div class="pos-body">
                        <div class="pos-products">
                            <div class="pos-cats">
                                <span class="on">All</span><span>Drinks</span><span>Bakery</span><span>Deli</span>
                            </div>
                            <div class="pos-tiles">
                                <div class="tile t1"><span>Latte</span><b>450</b></div>
                                <div class="tile t2"><span>Croissant</span><b>320</b></div>
                                <div class="tile t3"><span>Iced tea</span><b>280</b></div>
                                <div class="tile t4"><span>Sandwich</span><b>690</b></div>
                                <div class="tile t5"><span>Muffin</span><b>250</b></div>
                                <div class="tile t6"><span>Water</span><b>90</b></div>
                            </div>
                        </div>
                        <div class="pos-cart">
                            <p class="cart-title">Order #2031</p>
                            <ul>
                                <li><span>2 × Latte</span><b>900</b></li>
                                <li><span>1 × Croissant</span><b>320</b></li>
                                <li><span>1 × Sandwich</span><b>690</b></li>
                            </ul>
                            <div class="cart-total"><span>Total</span><b>Rs 1,910</b></div>
                            <div class="cart-pay">Charge</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="receipt" aria-hidden="true">
                <p class="r-head">QUICKPOS CAFE</p>
                <p class="r-line"><span>Latte ×2</span><span>900</span></p>
                <p class="r-line"><span>Croissant</span><span>320</span></p>
                <p class="r-line"><span>Sandwich</span><span>690</span></p>
                <p class="r-line r-total"><span>TOTAL</span><span>1,910</span></p>
                <p class="r-foot">Thank you!</p>
            </div>
            <div class="stat-chip" aria-hidden="true">
                <span class="chip-label">Today</span>
                <span class="chip-value">Rs 84,250</span>
                <span class="chip-up">▲ 12%</span>
            </div>
        </div>
    </div>
</section>

<!-- ============ FEATURES ============ -->
<section class="section features" id="features" aria-labelledby="features-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Features</p>
            <h2 id="features-title">Everything behind the counter, on one screen</h2>
            <p class="section-sub">Built with shop owners, so the things you do fifty times a day take one tap.</p>
        </div>
        <div class="feature-grid">
            <?php foreach ($content['features'] as $i => $feature): ?>
                <article class="feature-card">
                    <span class="feature-icon fi-<?= $i + 1 ?>"><?= icon($feature['icon']) ?></span>
                    <h3><?= e($feature['title']) ?></h3>
                    <p><?= e($feature['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ PRICING ============ -->
<section class="section pricing" id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Pricing</p>
            <h2 id="pricing-title">Simple plans, printed plainly</h2>
            <p class="section-sub">Prices in PKR. Every plan starts with a 14-day free trial; switch or cancel any time.</p>
        </div>
        <div class="plan-grid">
            <?php foreach ($content['plans'] as $plan): ?>
                <article class="plan<?= $plan['featured'] ? ' plan-featured' : '' ?>">
                    <?php if ($plan['featured']): ?>
                        <span class="plan-badge">Most popular</span>
                    <?php endif; ?>
                    <h3><?= e($plan['name']) ?></h3>
                    <p class="plan-tagline"><?= e($plan['tagline']) ?></p>
                    <p class="plan-price">
                        <?php if ($plan['period'] !== ''): ?><span class="cur">Rs</span><?php endif; ?>
                        <span class="amount"><?= e($plan['price']) ?></span>
                        <span class="period"><?= e($plan['period']) ?></span>
                    </p>
                    <ul class="plan-features">
                        <?php foreach ($plan['features'] as $item): ?>
                            <li><?= icon('check') ?><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn <?= $plan['featured'] ? 'btn-primary' : 'btn-outline' ?> btn-block"
                       href="#contact" data-plan="<?= e($plan['name']) ?>"><?= e($plan['cta']) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="section contact" id="contact" aria-labelledby="contact-title">
    <div class="container contact-grid">
        <div class="contact-copy">
            <p class="eyebrow">Contact</p>
            <h2 id="contact-title">Questions before you switch tills?</h2>
            <p class="section-sub">Tell us about your shop and we'll reply within one working day.</p>
            <ul class="contact-points">
                <li><?= icon('check') ?>Free help moving your product list</li>
                <li><?= icon('check') ?>Hardware advice for your counter</li>
                <li><?= icon('check') ?>Custom quotes for multi-branch stores</li>
            </ul>
        </div>

        <form class="contact-form" action="contact.php" method="post" novalidate>
            <?php if ($errors !== []): ?>
                <div class="form-alert" role="alert">
                    <strong>Please fix <?= count($errors) === 1 ? 'this' : 'these ' . count($errors) ?> to send your message:</strong>
                    <ul>
                        <?php foreach ($errors as $field => $message): ?>
                            <?php if ($field === 'form'): ?>
                                <li><?= e($message) ?></li>
                            <?php else: ?>
                                <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" maxlength="<?= CONTACT_NAME_MAX ?>"
                       value="<?= e($old['name'] ?? '') ?>"
                       <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>>
                <?php if (isset($errors['name'])): ?>
                    <p class="field-error" id="name-error"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" maxlength="<?= CONTACT_EMAIL_MAX ?>"
                       value="<?= e($old['email'] ?? '') ?>"
                       <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                <?php if (isset($errors['email'])): ?>
                    <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['message']) ? ' has-error' : '' ?>">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" maxlength="<?= CONTACT_MESSAGE_MAX ?>"
                          <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($old['message'] ?? '') ?></textarea>
                <?php if (isset($errors['message'])): ?>
                    <p class="field-error" id="message-error"><?= e($errors['message']) ?></p>
                <?php endif; ?>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Send message <?= icon('arrow') ?></button>
            <p class="form-note">We only use your details to reply. No spam, ever.</p>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
