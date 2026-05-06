<?php
/* =========================================================================
 * Regions gallery (معرض المناطق)
 * ========================================================================= */

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/models.php';

/* ---------- Load data ---------- */
$regions       = get_all_regions($pdo);
$totalRegions  = count($regions);
$footerRegions = $regions;

// Build the list of areas that actually have regions, in display order.
$areaOrder   = ['وسطى', 'غربية', 'شرقية', 'شمالية', 'جنوبية'];
$areasInUse  = array_unique(array_column($regions, 'area'));
$visibleAreas = array_values(array_intersect($areaOrder, $areasInUse));

/* ---------- Page settings ---------- */
$pageTitle  = 'اكتشف السعودية - معرض المناطق';
$activePage = 'regions';
$extraCss   = ['css/regions.css'];
$extraJs    = ['js/regions.js'];

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

        <!-- Page hero -->
        <section class="page-hero">
            <h1>معرض <span>المناطق</span></h1>
            <p>استكشف مناطق المملكة العربية السعودية المتنوعة وتعرّف على ما يميز كل منطقة</p>

            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="ابحث عن منطقة...">
                <span class="search-icon">&#128269;</span>
            </div>
        </section>

        <!-- Gallery -->
        <section class="gallery-section">
            <div class="container">
                <div class="filter-bar" id="filterBar">
                    <button class="filter-btn active" data-filter="all">جميع المناطق</button>
                    <?php foreach ($visibleAreas as $area): ?>
                        <button class="filter-btn" data-filter="<?= e($area) ?>">المنطقة <?= e($area) ?></button>
                    <?php endforeach; ?>
                </div>

                <p class="gallery-count" id="galleryCount">عرض <span><?= $totalRegions ?></span> منطقة</p>

                <div class="gallery-grid" id="galleryGrid">
                    <?php if ($totalRegions === 0): ?>
                        <p style="text-align:center; padding: 3rem 0;">لا توجد مناطق مضافة حالياً.</p>
                    <?php else: ?>
                        <?php foreach ($regions as $region): ?>
                            <?php require __DIR__ . '/includes/region-card.php'; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="no-results" id="noResults">
                    <div class="no-results-icon">&#128269;</div>
                    <p>لم يتم العثور على نتائج</p>
                </div>
            </div>
        </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
