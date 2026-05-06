<?php
/* =========================================================================
 * Delete a region or a landmark, then go back to the dashboard with a flash
 * message. Only POST requests are accepted (so refresh-to-delete is impossible).
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/models.php';

require_admin();

/* ---------- Only accept POST ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

/* ---------- Read & validate input ---------- */
$type = $_POST['type'] ?? '';
$id   = (int)($_POST['id'] ?? 0);

if ($id <= 0 || !in_array($type, ['region', 'landmark'], true)) {
    flash_set('error', 'طلب الحذف غير صالح.');
    redirect('dashboard.php');
}

/* ---------- Perform deletion ---------- */
if ($type === 'region') {
    $row = get_region_by_id($pdo, $id);
    if (!$row) {
        flash_set('error', 'المنطقة غير موجودة.');
        redirect('dashboard.php');
    }
    delete_region($pdo, $id);
    flash_set('success', 'تم حذف منطقة "' . $row['name'] . '" بنجاح.');
} else {
    $row = get_landmark_by_id($pdo, $id);
    if (!$row) {
        flash_set('error', 'المعلم غير موجود.');
        redirect('dashboard.php');
    }
    delete_landmark($pdo, $id);
    flash_set('success', 'تم حذف معلم "' . $row['name'] . '" بنجاح.');
}

redirect('dashboard.php');
