<?php
/* =========================================================================
 * Public site header (shared layout).
 *
 * Pages should set these variables BEFORE including this file:
 *   $pageTitle   — string, browser tab title
 *   $activePage  — 'home' | 'regions' (highlights the matching nav link)
 *   $extraCss    — array of extra CSS files to load (e.g. ['css/regions.css'])
 * ========================================================================= */
$pageTitle  = $pageTitle  ?? 'اكتشف السعودية';
$activePage = $activePage ?? '';
$extraCss   = $extraCss   ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <?php foreach ($extraCss as $href): ?>
    <link rel="stylesheet" href="<?= e($href) ?>">
    <?php endforeach; ?>
</head>
<body>

    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">
                <div class="logo-icon">&#9733;</div>
                <div class="logo-text">اكتشف <span>السعودية</span></div>
            </a>

            <nav>
                <ul class="nav-list" id="navList">
                    <li><a href="index.php"        class="nav-link <?= $activePage === 'home'    ? 'active' : '' ?>">الرئيسية</a></li>
                    <li><a href="regions.php"      class="nav-link <?= $activePage === 'regions' ? 'active' : '' ?>">معرض المناطق</a></li>
                    <li><a href="admin/login.php"  class="nav-link">لوحة التحكم</a></li>
                    <li>
                        <button class="dark-mode-toggle" id="darkModeToggle">
                            <span class="toggle-icon">&#9790;</span>
                            <span class="toggle-text">الوضع الليلي</span>
                        </button>
                    </li>
                </ul>
            </nav>

            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="فتح القائمة">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <main>
