<?php
/* =========================================================================
 * Region details page (صفحة التفاصيل)
 * Expects ?id=<region id> in the URL.
 * ========================================================================= */

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/models.php';

/* ---------- Read & validate input ---------- */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    redirect('regions.php');
}

/* ---------- Load data ---------- */
$region = get_region_by_id($pdo, $id);

if (!$region) {
    http_response_code(404);
    $pageTitle  = 'منطقة غير موجودة';
    $activePage = 'regions';
    $extraCss   = ['css/details.css'];
    require __DIR__ . '/includes/header.php';
    echo '<section class="details-content"><div class="container" style="text-align:center; padding: 4rem 0;">'
       . '<h1>المنطقة غير موجودة</h1>'
       . '<p>المنطقة المطلوبة غير متوفرة. <a href="regions.php">العودة إلى معرض المناطق</a></p>'
       . '</div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$landmarks       = get_landmarks_for_region($pdo, $id);
$relatedRegions  = get_random_other_regions($pdo, $id, 3);
$footerRegions   = get_featured_regions($pdo, 3);

// Split history & culture into paragraphs for nicer rendering.
$historyParas = preg_split('/\r\n|\r|\n/', (string)$region['history']);
$cultureParas = preg_split('/\r\n|\r|\n/', (string)$region['culture']);

/* ---------- Page settings ---------- */
$pageTitle  = 'اكتشف السعودية - ' . $region['name'];
$activePage = 'regions';
$extraCss   = ['css/details.css'];

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

        <!-- Hero -->
        <section class="details-hero">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.php">الرئيسية</a>
                    <span class="separator">/</span>
                    <a href="regions.php">معرض المناطق</a>
                    <span class="separator">/</span>
                    <span><?= e($region['name']) ?></span>
                </div>

                <div class="details-hero-content">
                    <div class="details-hero-text">
                        <span class="region-badge">&#128205; المنطقة <?= e($region['area']) ?></span>
                        <h1><?= e($region['name']) ?></h1>
                        <p><?= e($region['short_description']) ?></p>
                    </div>
                    <div class="details-hero-image">
                        <div class="image-placeholder">
                            <span class="placeholder-icon"><?= e($region['icon']) ?: '&#127963;' ?></span>
                            <span class="placeholder-text">صورة <?= e($region['name']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Body -->
        <section class="details-content">
            <div class="container">
                <div class="details-layout">

                    <div class="details-main">
                        <?php if (!empty($region['history'])): ?>
                            <div class="content-block">
                                <h2>نبذة تاريخية</h2>
                                <div class="accent-line"></div>
                                <?php foreach ($historyParas as $para): if (trim($para) === '') continue; ?>
                                    <p><?= e($para) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($region['culture'])): ?>
                            <div class="content-block">
                                <h3>الثقافة والتراث</h3>
                                <?php foreach ($cultureParas as $para): if (trim($para) === '') continue; ?>
                                    <p><?= e($para) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($landmarks)): ?>
                            <div class="content-block">
                                <h3>أبرز المعالم</h3>
                                <div class="landmarks-grid">
                                    <?php foreach ($landmarks as $landmark): ?>
                                        <div class="landmark-card">
                                            <div class="image-placeholder">
                                                <span class="placeholder-icon"><?= e($landmark['icon']) ?: '&#127963;' ?></span>
                                                <span class="placeholder-text"><?= e($landmark['name']) ?></span>
                                            </div>
                                            <div class="landmark-info">
                                                <h4><?= e($landmark['name']) ?></h4>
                                                <p><?= e($landmark['description']) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <aside class="details-sidebar">
                        <div class="sidebar-card">
                            <h3>معلومات سريعة</h3>
                            <div class="info-list">
                                <?php
                                $quickInfo = [
                                    ['&#127963;', 'العاصمة',     $region['capital']],
                                    ['&#128200;', 'عدد السكان',  $region['population']],
                                    ['&#128207;', 'المساحة',     $region['area_km2']],
                                    ['&#127777;', 'المناخ',      $region['climate']],
                                    ['&#128205;', 'الموقع',      $region['location_full']],
                                ];
                                foreach ($quickInfo as [$icon, $label, $value]):
                                    if (empty($value)) continue;
                                ?>
                                    <div class="info-item">
                                        <div class="info-icon"><?= $icon ?></div>
                                        <div class="info-text">
                                            <span class="info-label"><?= e($label) ?></span>
                                            <span class="info-value"><?= e($value) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php if (!empty($relatedRegions)): ?>
                            <div class="sidebar-card">
                                <h3>مناطق أخرى</h3>
                                <div class="related-list">
                                    <?php foreach ($relatedRegions as $other): ?>
                                        <a href="details.php?id=<?= (int)$other['id'] ?>" class="related-item">
                                            <div class="image-placeholder">
                                                <span class="placeholder-icon"><?= e($other['icon']) ?: '&#127963;' ?></span>
                                            </div>
                                            <div>
                                                <h4><?= e($other['name']) ?></h4>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </aside>

                </div>
            </div>
        </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
