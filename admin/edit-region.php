<?php
/* =========================================================================
 * Update an existing region (صفحة تحديث المحتوى)
 * Expects ?id=<region id> in the URL.
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/models.php';

require_admin();

/* ---------- Read & validate input ---------- */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('dashboard.php');
}

$region = get_region_by_id($pdo, $id);
if (!$region) {
    flash_set('error', 'المنطقة غير موجودة.');
    redirect('dashboard.php');
}

/* ---------- Pre-fill form values from the database ---------- */
$values = [
    'name'              => $region['name'],
    'area'              => $region['area'],
    'badge_label'       => $region['badge_label']       ?? '',
    'short_description' => $region['short_description'] ?? '',
    'icon'              => $region['icon']              ?? '',
    'location_text'     => $region['location_text']     ?? '',
    'highlight_icon'    => $region['highlight_icon']    ?? '',
    'highlight_text'    => $region['highlight_text']    ?? '',
    'history'           => $region['history']           ?? '',
    'culture'           => $region['culture']           ?? '',
    'capital'           => $region['capital']           ?? '',
    'population'        => $region['population']        ?? '',
    'area_km2'          => $region['area_km2']          ?? '',
    'climate'           => $region['climate']           ?? '',
    'location_full'     => $region['location_full']     ?? '',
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
        update_region($pdo, $id, $values);
        flash_set('success', 'تم تحديث منطقة "' . $values['name'] . '" بنجاح.');
        redirect('dashboard.php');
    }
}

/* ---------- Page settings ---------- */
$pageTitle  = 'تحديث منطقة - لوحة التحكم';
$activePage = '';

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>تحديث المنطقة</h1>
        <p>تعديل بيانات منطقة "<?= e($region['name']) ?>".</p>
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
        <button type="submit" class="admin-btn admin-btn-primary">حفظ التغييرات</button>
        <a href="dashboard.php" class="admin-btn admin-btn-ghost">إلغاء</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
