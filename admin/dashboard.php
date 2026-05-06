<?php
/* =========================================================================
 * Admin dashboard (لوحة التحكم)
 * ========================================================================= */

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/models.php';

require_admin();

/* ---------- Load data ---------- */
$regions   = get_regions_for_dashboard($pdo);
$landmarks = get_landmarks_for_dashboard($pdo);
$flashes   = flash_pop();

/* ---------- Page settings ---------- */
$pageTitle  = 'لوحة التحكم - اكتشف السعودية';
$activePage = 'dashboard';

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

<?php foreach ($flashes as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endforeach; ?>

<div class="admin-page-header">
    <div>
        <h1>لوحة التحكم</h1>
        <p>إدارة المناطق والمعالم في الموقع</p>
    </div>
    <div class="admin-page-actions">
        <a href="add-region.php"   class="admin-btn admin-btn-primary">+ إضافة منطقة</a>
        <a href="add-landmark.php" class="admin-btn admin-btn-outline">+ إضافة معلم</a>
    </div>
</div>

<!-- Stats -->
<div class="admin-stats">
    <div class="admin-stat-card">
        <span class="admin-stat-label">المناطق</span>
        <span class="admin-stat-number"><?= count($regions) ?></span>
    </div>
    <div class="admin-stat-card">
        <span class="admin-stat-label">المعالم</span>
        <span class="admin-stat-number"><?= count($landmarks) ?></span>
    </div>
</div>

<!-- Regions -->
<section class="admin-section">
    <div class="admin-section-header">
        <h2>المناطق</h2>
    </div>

    <?php if (empty($regions)): ?>
        <p class="admin-empty">لا توجد مناطق مضافة. <a href="add-region.php">أضف أول منطقة</a></p>
    <?php else: ?>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الأيقونة</th>
                        <th>اسم المنطقة</th>
                        <th>المنطقة</th>
                        <th>الشارة</th>
                        <th>عدد المعالم</th>
                        <th>آخر تحديث</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($regions as $r): ?>
                        <tr>
                            <td><?= (int)$r['id'] ?></td>
                            <td class="cell-icon"><?= e($r['icon']) ?: '—' ?></td>
                            <td><strong><?= e($r['name']) ?></strong></td>
                            <td><?= e($r['area']) ?></td>
                            <td>
                                <?php if (!empty($r['badge_label'])): ?>
                                    <span class="admin-pill"><?= e($r['badge_label']) ?></span>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?= (int)$r['landmarks_count'] ?></td>
                            <td><?= e(substr($r['updated_at'] ?? '', 0, 10)) ?></td>
                            <td class="cell-actions">
                                <a href="../details.php?id=<?= (int)$r['id'] ?>" target="_blank"
                                   class="admin-btn admin-btn-ghost admin-btn-sm">عرض</a>
                                <a href="edit-region.php?id=<?= (int)$r['id'] ?>"
                                   class="admin-btn admin-btn-outline admin-btn-sm">تحديث</a>
                                <form method="post" action="delete.php" class="inline-form"
                                      onsubmit="return confirm('هل أنت متأكد من حذف منطقة \'<?= e($r['name']) ?>\'؟ سيتم حذف المعالم المرتبطة بها أيضاً.');">
                                    <input type="hidden" name="type" value="region">
                                    <input type="hidden" name="id"   value="<?= (int)$r['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<!-- Landmarks -->
<section class="admin-section">
    <div class="admin-section-header">
        <h2>المعالم</h2>
    </div>

    <?php if (empty($landmarks)): ?>
        <p class="admin-empty">لا توجد معالم مضافة. <a href="add-landmark.php">أضف أول معلم</a></p>
    <?php else: ?>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الأيقونة</th>
                        <th>اسم المعلم</th>
                        <th>المنطقة</th>
                        <th>الوصف</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($landmarks as $lm): ?>
                        <?php
                        $desc      = (string)($lm['description'] ?? '');
                        $shortDesc = mb_substr($desc, 0, 80) . (mb_strlen($desc) > 80 ? '…' : '');
                        ?>
                        <tr>
                            <td><?= (int)$lm['id'] ?></td>
                            <td class="cell-icon"><?= e($lm['icon']) ?: '—' ?></td>
                            <td><strong><?= e($lm['name']) ?></strong></td>
                            <td><?= e($lm['region_name']) ?></td>
                            <td class="cell-truncate"><?= e($shortDesc) ?></td>
                            <td class="cell-actions">
                                <a href="edit-landmark.php?id=<?= (int)$lm['id'] ?>"
                                   class="admin-btn admin-btn-outline admin-btn-sm">تحديث</a>
                                <form method="post" action="delete.php" class="inline-form"
                                      onsubmit="return confirm('هل أنت متأكد من حذف معلم \'<?= e($lm['name']) ?>\'؟');">
                                    <input type="hidden" name="type" value="landmark">
                                    <input type="hidden" name="id"   value="<?= (int)$lm['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
