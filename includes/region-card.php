<?php
/* =========================================================================
 * One region card. Expects $region in scope. Used inside the gallery loop.
 * ========================================================================= */
?>
<div class="card region-card" data-category="<?= e($region['area']) ?>" data-name="<?= e($region['name']) ?>">
    <div class="card-image image-placeholder">
        <span class="placeholder-icon"><?= e($region['icon']) ?: '&#127963;' ?></span>
        <span class="placeholder-text">صورة <?= e($region['name']) ?></span>
    </div>

    <div class="card-body">
        <span class="badge badge-primary"><?= e($region['area']) ?></span>
        <h3 class="card-title"><?= e($region['name']) ?></h3>
        <p class="card-text"><?= e($region['short_description']) ?></p>

        <?php if (!empty($region['location_text']) || !empty($region['highlight_text'])): ?>
            <div class="card-meta">
                <?php if (!empty($region['location_text'])): ?>
                    <span>&#128205; <?= e($region['location_text']) ?></span>
                <?php endif; ?>
                <?php if (!empty($region['location_text']) && !empty($region['highlight_text'])): ?>
                    <span>&bull;</span>
                <?php endif; ?>
                <?php if (!empty($region['highlight_text'])): ?>
                    <span><?= e($region['highlight_icon']) ?: '&#127963;' ?> <?= e($region['highlight_text']) ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-footer">
        <?php if (!empty($region['badge_label'])): ?>
            <span class="badge badge-accent"><?= e($region['badge_label']) ?></span>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <a href="details.php?id=<?= (int)$region['id'] ?>" class="btn btn-primary btn-sm">التفاصيل</a>
    </div>
</div>
