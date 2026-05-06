<?php
/* =========================================================================
 * Add a new region (إضافة منطقة)
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/models.php';

require_admin();

/* ---------- Default form values ---------- */
$values = [
    'name' => '', 'area' => 'وسطى', 'badge_label' => '', 'short_description' => '',
    'icon' => '', 'location_text' => '', 'highlight_icon' => '', 'highlight_text' => '',
    'history' => '', 'culture' => '', 'capital' => '', 'population' => '',
    'area_km2' => '', 'climate' => '', 'location_full' => '',
];
$errors = [];

/* ---------- Handle form submission ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if ($values['name']              === '') $errors[] = 'اسم المنطقة مطلوب.';
    if ($values['area']              === '') $errors[] = 'تصنيف المنطقة مطلوب.';
    if ($values['short_description'] === '') $errors[] = 'الوصف المختصر مطلوب.';

    if (!$errors) {
        insert_region($pdo, $values);
        flash_set('success', 'تمت إضافة منطقة "' . $values['name'] . '" بنجاح.');
        redirect('dashboard.php');
    }
}

/* ---------- Page settings ---------- */
$pageTitle  = 'إضافة منطقة - لوحة التحكم';
$activePage = 'add-region';

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>إضافة منطقة جديدة</h1>
        <p>أدخل بيانات المنطقة. الحقول المعلّمة بـ * مطلوبة.</p>
    </div>
    <a href="dashboard.php" class="admin-btn admin-btn-ghost">&rarr; العودة</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <strong>تعذّر حفظ البيانات:</strong>
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="admin-form">
    <?php require __DIR__ . '/includes/region-form.php'; ?>

    <div class="form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">حفظ المنطقة</button>
        <a href="dashboard.php" class="admin-btn admin-btn-ghost">إلغاء</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
