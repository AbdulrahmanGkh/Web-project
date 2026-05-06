<?php
/* =========================================================================
 * Admin layout — header.
 * IMPORTANT: require_admin() must be called before this file is included.
 *
 * Variables:
 *   $pageTitle   — browser tab title
 *   $activePage  — 'dashboard' | 'add-region' | 'add-landmark'
 * ========================================================================= */
$pageTitle  = $pageTitle  ?? 'لوحة التحكم';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-body">

    <header class="admin-header">
        <div class="admin-header-inner">
            <a href="dashboard.php" class="admin-logo">
                <span class="admin-logo-icon">&#9733;</span>
                <span>لوحة التحكم</span>
            </a>

            <nav class="admin-nav">
                <a href="dashboard.php"     class="admin-nav-link <?= $activePage === 'dashboard'     ? 'active' : '' ?>">الرئيسية</a>
                <a href="add-region.php"    class="admin-nav-link <?= $activePage === 'add-region'    ? 'active' : '' ?>">إضافة منطقة</a>
                <a href="add-landmark.php"  class="admin-nav-link <?= $activePage === 'add-landmark'  ? 'active' : '' ?>">إضافة معلم</a>
                <a href="../index.php" target="_blank" class="admin-nav-link">عرض الموقع</a>
            </nav>

            <div class="admin-user">
                <span class="admin-user-name">مرحباً، <?= e(current_admin_username() ?? '') ?></span>
                <a href="logout.php" class="admin-btn admin-btn-ghost">تسجيل الخروج</a>
            </div>
        </div>
    </header>

    <main class="admin-main">
        <div class="admin-container">
