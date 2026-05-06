<?php
/* =========================================================================
 * Add a new landmark (إضافة معلم)
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/models.php';

require_admin();

/* ---------- Load data needed for the form ---------- */
$regions = get_region_names($pdo);
if (empty($regions)) {
    flash_set('error', 'لا يمكن إضافة معلم قبل إضافة منطقة. الرجاء إضافة منطقة أولاً.');
    redirect('add-region.php');
}

/* ---------- Default form values ---------- */
$values = [
    'region_id'   => (int)($_GET['region_id'] ?? 0),
    'name'        => '',
    'description' => '',
    'icon'        => '',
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
        insert_landmark($pdo, $values);
        flash_set('success', 'تمت إضافة معلم "' . $values['name'] . '" بنجاح.');
        redirect('dashboard.php');
    }
}

/* ---------- Page settings ---------- */
$pageTitle  = 'إضافة معلم - لوحة التحكم';
$activePage = 'add-landmark';

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>إضافة معلم جديد</h1>
        <p>أضف معلماً سياحياً أو تاريخياً ضمن إحدى المناطق.</p>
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
                <input type="text" id="icon" name="icon" maxlength="10" placeholder="مثال: 🏛" value="<?= e($values['icon']) ?>">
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
        <button type="submit" class="admin-btn admin-btn-primary">حفظ المعلم</button>
        <a href="dashboard.php" class="admin-btn admin-btn-ghost">إلغاء</a>
    </div>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
