<?php
/* =========================================================================
 * Update an existing landmark.
 * Expects ?id=<landmark id> in the URL.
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

$landmark = get_landmark_by_id($pdo, $id);
if (!$landmark) {
    flash_set('error', 'المعلم غير موجود.');
    redirect('dashboard.php');
}

$regions = get_region_names($pdo);

/* ---------- Pre-fill form values ---------- */
$values = [
    'region_id'   => (int)$landmark['region_id'],
    'name'        => $landmark['name'],
    'description' => $landmark['description'] ?? '',
    'icon'        => $landmark['icon']        ?? '',
];
$errors = [];

/* ---------- Handle form submission ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['region_id']   = (int)($_POST['region_id']   ?? 0);
    $values['name']        = trim($_POST['name']         ?? '');
    $values['description'] = trim($_POST['description']  ?? '');
    $values['icon']        = trim($_POST['icon']         ?? '');

    if ($values['region_id'] <= 0) $errors[] = 'الرجاء اختيار المنطقة التابعة للمعلم.';
    if ($values['name']      === '') $errors[] = 'اسم المعلم مطلوب.';

    if (!$errors) {
        update_landmark($pdo, $id, $values);
        flash_set('success', 'تم تحديث معلم "' . $values['name'] . '" بنجاح.');
        redirect('dashboard.php');
    }
}

/* ---------- Page settings ---------- */
$pageTitle  = 'تحديث معلم - لوحة التحكم';
$activePage = '';

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>تحديث المعلم</h1>
        <p>تعديل بيانات معلم "<?= e($landmark['name']) ?>".</p>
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
    <fieldset class="form-section">
        <legend>بيانات المعلم</legend>

        <div class="form-grid two-cols">
            <div class="form-group">
                <label for="region_id">المنطقة *</label>
                <select id="region_id" name="region_id" required>
                    <option value="">— اختر المنطقة —</option>
                    <?php foreach ($regions as $r): ?>
                        <option value="<?= (int)$r['id'] ?>" <?= (int)$values['region_id'] === (int)$r['id'] ? 'selected' : '' ?>>
                            <?= e($r['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="icon">أيقونة (إيموجي)</label>
                <input type="text" id="icon" name="icon" maxlength="10" value="<?= e($values['icon']) ?>">
            </div>

            <div class="form-group span-2">
                <label for="name">اسم المعلم *</label>
                <input type="text" id="name" name="name" required value="<?= e($values['name']) ?>">
            </div>

            <div class="form-group span-2">
                <label for="description">الوصف</label>
                <textarea id="description" name="description" rows="4"><?= e($values['description']) ?></textarea>
            </div>
        </div>
    </fieldset>

    <div class="form-actions">
        <button type="submit" class="admin-btn admin-btn-primary">حفظ التغييرات</button>
        <a href="dashboard.php" class="admin-btn admin-btn-ghost">إلغاء</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
