<?php
/* =========================================================================
 * Shared region form fields — used by both add-region.php and edit-region.php.
 * Expects a $values associative array with all the region fields in scope.
 * ========================================================================= */
?>
<fieldset class="form-section">
    <legend>المعلومات الأساسية</legend>

    <div class="form-grid two-cols">
        <div class="form-group">
            <label for="name">اسم المنطقة *</label>
            <input type="text" id="name" name="name" required value="<?= e($values['name']) ?>">
        </div>

        <div class="form-group">
            <label for="area">المنطقة الجغرافية *</label>
            <select id="area" name="area" required>
                <?php foreach (['وسطى', 'غربية', 'شرقية', 'شمالية', 'جنوبية'] as $opt): ?>
                    <option value="<?= e($opt) ?>" <?= $values['area'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="icon">أيقونة (إيموجي)</label>
            <input type="text" id="icon" name="icon" maxlength="10" placeholder="مثال: 🏛" value="<?= e($values['icon']) ?>">
        </div>

        <div class="form-group">
            <label for="badge_label">شارة المنطقة</label>
            <input type="text" id="badge_label" name="badge_label" placeholder="مثال: العاصمة، مقدسة" value="<?= e($values['badge_label']) ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="short_description">وصف مختصر *</label>
        <textarea id="short_description" name="short_description" rows="3" required><?= e($values['short_description']) ?></textarea>
        <small>يظهر في بطاقة المنطقة على صفحة المعرض.</small>
    </div>
</fieldset>

<fieldset class="form-section">
    <legend>معلومات البطاقة</legend>

    <div class="form-grid two-cols">
        <div class="form-group">
            <label for="location_text">نص الموقع</label>
            <input type="text" id="location_text" name="location_text" placeholder="مثال: وسط المملكة" value="<?= e($values['location_text']) ?>">
        </div>

        <div class="form-group">
            <label for="highlight_text">أبرز ما يميز المنطقة</label>
            <input type="text" id="highlight_text" name="highlight_text" placeholder="مثال: الدرعية التاريخية" value="<?= e($values['highlight_text']) ?>">
        </div>

        <div class="form-group">
            <label for="highlight_icon">أيقونة المميّز (إيموجي)</label>
            <input type="text" id="highlight_icon" name="highlight_icon" maxlength="10" value="<?= e($values['highlight_icon']) ?>">
        </div>
    </div>
</fieldset>

<fieldset class="form-section">
    <legend>صفحة التفاصيل</legend>

    <div class="form-group">
        <label for="history">نبذة تاريخية</label>
        <textarea id="history" name="history" rows="5"><?= e($values['history']) ?></textarea>
        <small>يمكن كتابة عدة فقرات (كل سطر فارغ يبدأ فقرة جديدة).</small>
    </div>

    <div class="form-group">
        <label for="culture">الثقافة والتراث</label>
        <textarea id="culture" name="culture" rows="5"><?= e($values['culture']) ?></textarea>
    </div>

    <div class="form-grid two-cols">
        <div class="form-group">
            <label for="capital">العاصمة</label>
            <input type="text" id="capital" name="capital" value="<?= e($values['capital']) ?>">
        </div>

        <div class="form-group">
            <label for="population">عدد السكان</label>
            <input type="text" id="population" name="population" placeholder="مثال: حوالي 8 مليون نسمة" value="<?= e($values['population']) ?>">
        </div>

        <div class="form-group">
            <label for="area_km2">المساحة</label>
            <input type="text" id="area_km2" name="area_km2" placeholder="مثال: 380,000 كم²" value="<?= e($values['area_km2']) ?>">
        </div>

        <div class="form-group">
            <label for="climate">المناخ</label>
            <input type="text" id="climate" name="climate" value="<?= e($values['climate']) ?>">
        </div>

        <div class="form-group span-2">
            <label for="location_full">الموقع التفصيلي</label>
            <input type="text" id="location_full" name="location_full" value="<?= e($values['location_full']) ?>">
        </div>
    </div>
</fieldset>
