<?php
/* =========================================================================
 * Public site footer (shared layout).
 *
 * Optional variables:
 *   $footerRegions — array of [id, name] used in the "المناطق" footer column
 *   $extraJs       — array of extra <script> srcs to append before </body>
 * ========================================================================= */
$footerRegions = $footerRegions ?? [];
$extraJs       = $extraJs       ?? [];
?>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-about">
                    <div class="logo">
                        <div class="logo-icon">&#9733;</div>
                        <div class="logo-text">اكتشف <span>السعودية</span></div>
                    </div>
                    <p>موقع تفاعلي يهدف إلى التعريف بالمملكة العربية السعودية ومناطقها وثقافتها ومعالمها التاريخية.</p>
                </div>

                <div class="footer-links-section">
                    <h3 class="footer-heading">روابط سريعة</h3>
                    <div class="footer-links">
                        <a href="index.php">الصفحة الرئيسية</a>
                        <a href="regions.php">معرض المناطق</a>
                        <a href="admin/login.php">لوحة التحكم</a>
                    </div>
                </div>

                <div class="footer-links-section">
                    <h3 class="footer-heading">المناطق</h3>
                    <div class="footer-links">
                        <?php foreach (array_slice($footerRegions, 0, 3) as $r): ?>
                            <a href="details.php?id=<?= (int)$r['id'] ?>"><?= e($r['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>جميع الحقوق محفوظة &copy; 2026 اكتشف السعودية</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <?php foreach ($extraJs as $src): ?>
    <script src="<?= e($src) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
