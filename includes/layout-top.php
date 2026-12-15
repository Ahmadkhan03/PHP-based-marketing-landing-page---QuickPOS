<?php
/** @var string $pageTitle */
/** @var array $content */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="QuickPOS is a fast, simple point of sale system for shops, cafes and growing retail chains.">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body id="top">
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php#top" aria-label="QuickPOS home">
            <span class="brand-mark" aria-hidden="true">Q</span>
            <span class="brand-name">Quick<strong>POS</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span class="nav-toggle-open"><?= icon('menu') ?></span>
            <span class="nav-toggle-close"><?= icon('close') ?></span>
            <span class="sr-only">Menu</span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main">
            <ul>
                <?php foreach ($content['nav'] as $link): ?>
                    <li><a href="index.php<?= e($link['href']) ?>"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-primary btn-sm" href="index.php#pricing">Sign Up</a>
        </nav>
    </div>
</header>

<main id="main">
