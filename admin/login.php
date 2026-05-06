<?php
/* =========================================================================
 * Admin login page (تسجيل دخول المشرف)
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';

/* ---------- Already logged in? skip ---------- */
if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

/* ---------- Make sure a default admin exists on first run ---------- */
ensure_default_admin_exists($pdo);

/* ---------- Handle form submission ---------- */
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']      ?? '';

    if ($username === '' || $password === '') {
        $error = 'الرجاء إدخال اسم المستخدم وكلمة المرور.';
    } elseif (login_admin($pdo, $username, $password)) {
        redirect('dashboard.php');
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}

/* ---------- Render template (no admin header here, this is the entry point) ---------- */
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المشرف - اكتشف السعودية</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/variables.css">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-login-body">

    <div class="login-shell">
        <div class="login-card">
            <div class="login-brand">
                <span class="login-brand-icon">&#9733;</span>
                <h1>اكتشف السعودية</h1>
                <p>تسجيل دخول المشرف</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" class="login-form" autocomplete="off">
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="username" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="admin-btn admin-btn-primary admin-btn-block">دخول</button>
            </form>

            <p class="login-hint">
                الحساب الافتراضي عند أول تشغيل: <strong>admin</strong> / <strong>admin123</strong>
            </p>

            <a href="../index.php" class="login-back">&rarr; العودة إلى الموقع</a>
        </div>
    </div>

</body>
</html>
