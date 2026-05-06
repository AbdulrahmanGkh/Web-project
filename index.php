<?php
/* =========================================================================
 * Home page (الصفحة الرئيسية)
 * ========================================================================= */

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/models.php';

/* ---------- Load data ---------- */
$featuredRegions = get_featured_regions($pdo, 3);
$totalRegions    = get_total_regions($pdo);
$footerRegions   = $featuredRegions; // used by the footer template

/* ---------- Page settings ---------- */
$pageTitle  = 'اكتشف السعودية - الصفحة الرئيسية';
$activePage = 'home';
$extraCss   = ['css/home.css'];

/* ---------- Render template ---------- */
require __DIR__ . '/includes/header.php';
?>

        <!-- Hero -->
        <section class="hero">
            <div class="hero-bg"></div>
            <div class="hero-pattern"></div>
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h1>اكتشف جمال<br><span>المملكة العربية السعودية</span></h1>
                        <p>
                            رحلة عبر التاريخ والثقافة والحضارة. استكشف المناطق المتنوعة
                            والمعالم التاريخية التي تروي قصة أمة عريقة تمتد جذورها لآلاف السنين.
                        </p>
                        <div class="hero-actions">
                            <a href="regions.php" class="btn btn-accent">استكشف المناطق</a>
                            <a href="#about" class="btn btn-hero-outline">تعرّف أكثر</a>
                        </div>
                    </div>
                    <div class="hero-image">
                        <div class="image-placeholder">
                            <span class="placeholder-icon">&#9968;</span>
                            <span class="placeholder-text">صورة المملكة العربية السعودية</span>
                        </div>
                        <div class="hero-float-badge">&#9733; <?= $totalRegions ?> منطقة إدارية</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About -->
        <section class="section" id="about">
            <div class="container">
                <div class="about-grid">
                    <div class="about-image">
                        <div class="image-placeholder">
                            <span class="placeholder-icon">&#127963;</span>
                            <span class="placeholder-text">صورة تعريفية عن المملكة</span>
                        </div>
                    </div>
                    <div class="about-text">
                        <h2>عن الموقع</h2>
                        <div class="accent-line"></div>
                        <p>
                            يهدف هذا الموقع إلى تقديم تجربة تفاعلية فريدة للتعرف على المملكة العربية السعودية
                            بمناطقها المتنوعة وثقافتها الغنية ومعالمها التاريخية البارزة.
                        </p>
                        <p>
                            من خلال هذا الموقع، يمكنك استكشاف مختلف مناطق المملكة والتعرف على
                            تاريخها وحضارتها وأهم المعالم السياحية والثقافية في كل منطقة.
                        </p>
                        <a href="regions.php" class="btn btn-primary">ابدأ الاستكشاف</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="section features-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">ماذا ستجد هنا؟</h2>
                    <div class="section-divider"></div>
                    <p class="section-subtitle">نقدم لك تجربة شاملة لاستكشاف المملكة العربية السعودية</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">&#127758;</div>
                        <h3>المناطق الإدارية</h3>
                        <p>تعرّف على جميع مناطق المملكة الـ <?= $totalRegions ?> وخصائص كل منطقة وما يميزها</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">&#127963;</div>
                        <h3>المعالم التاريخية</h3>
                        <p>اكتشف المعالم والآثار التاريخية التي تحكي قصص الحضارات القديمة</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">&#127912;</div>
                        <h3>الثقافة والتراث</h3>
                        <p>تعمق في الثقافة السعودية الأصيلة وتراثها العريق المتنوع</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured regions preview -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">أبرز المناطق</h2>
                    <div class="section-divider"></div>
                    <p class="section-subtitle">لمحة سريعة عن بعض مناطق المملكة العربية السعودية</p>
                </div>

                <div class="regions-preview-grid">
                    <?php foreach ($featuredRegions as $region): ?>
                        <div class="card">
                            <div class="card-image">
                                <span class="placeholder-icon"><?= e($region['icon']) ?: '&#127963;' ?></span>
                            </div>
                            <div class="card-body">
                                <span class="badge badge-primary">المنطقة <?= e($region['area']) ?></span>
                                <h3 class="card-title"><?= e($region['name']) ?></h3>
                                <p class="card-text"><?= e($region['short_description']) ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="details.php?id=<?= (int)$region['id'] ?>" class="btn btn-outline btn-sm">اقرأ المزيد</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="regions-cta">
                    <a href="regions.php" class="btn btn-primary">عرض جميع المناطق</a>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="stats-section">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number" data-target="<?= $totalRegions ?>"><?= $totalRegions ?></div>
                        <div class="stat-label">منطقة إدارية</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="6">6</div>
                        <div class="stat-label">مواقع تراث عالمي</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="100">+100</div>
                        <div class="stat-label">معلم تاريخي</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="2149690">2M+</div>
                        <div class="stat-label">كم² مساحة المملكة</div>
                    </div>
                </div>
            </div>
        </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
