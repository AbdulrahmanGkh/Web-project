<?php
/* =========================================================================
 * Data access layer.
 *
 * Every query that touches the database lives here as a named function.
 * Page files NEVER write SQL directly — they just call these functions.
 * This keeps page files focused on layout, and SQL changes in one place.
 * ========================================================================= */


/* -------------------------------------------------------------------------
 *  Regions
 * ------------------------------------------------------------------------- */

function get_all_regions(PDO $pdo): array {
    return $pdo->query(
        "SELECT id, name, area, badge_label, short_description, icon,
                location_text, highlight_icon, highlight_text
         FROM regions
         ORDER BY id ASC"
    )->fetchAll();
}

function get_region_by_id(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM regions WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function get_featured_regions(PDO $pdo, int $limit = 3): array {
    $stmt = $pdo->prepare(
        "SELECT id, name, area, short_description, icon, badge_label
         FROM regions
         ORDER BY id ASC
         LIMIT :lim"
    );
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_region_names(PDO $pdo): array {
    return $pdo->query("SELECT id, name FROM regions ORDER BY name ASC")->fetchAll();
}

function get_total_regions(PDO $pdo): int {
    return (int)$pdo->query("SELECT COUNT(*) FROM regions")->fetchColumn();
}

function get_regions_for_dashboard(PDO $pdo): array {
    return $pdo->query(
        "SELECT r.id, r.name, r.area, r.badge_label, r.icon, r.updated_at,
                (SELECT COUNT(*) FROM landmarks l WHERE l.region_id = r.id) AS landmarks_count
         FROM regions r
         ORDER BY r.id ASC"
    )->fetchAll();
}

function get_random_other_regions(PDO $pdo, int $excludeId, int $limit = 3): array {
    $stmt = $pdo->prepare(
        "SELECT id, name, icon FROM regions WHERE id <> :id ORDER BY RAND() LIMIT :lim"
    );
    $stmt->bindValue(':id',  $excludeId, PDO::PARAM_INT);
    $stmt->bindValue(':lim', $limit,     PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function insert_region(PDO $pdo, array $data): int {
    $sql = "INSERT INTO regions
            (name, area, badge_label, short_description, icon, location_text,
             highlight_icon, highlight_text, history, culture, capital,
             population, area_km2, climate, location_full)
            VALUES
            (:name, :area, :badge_label, :short_description, :icon, :location_text,
             :highlight_icon, :highlight_text, :history, :culture, :capital,
             :population, :area_km2, :climate, :location_full)";
    $pdo->prepare($sql)->execute(region_params($data));
    return (int)$pdo->lastInsertId();
}

function update_region(PDO $pdo, int $id, array $data): void {
    $sql = "UPDATE regions SET
            name = :name, area = :area, badge_label = :badge_label,
            short_description = :short_description, icon = :icon,
            location_text = :location_text, highlight_icon = :highlight_icon,
            highlight_text = :highlight_text, history = :history,
            culture = :culture, capital = :capital, population = :population,
            area_km2 = :area_km2, climate = :climate, location_full = :location_full
            WHERE id = :id";
    $pdo->prepare($sql)->execute(region_params($data) + [':id' => $id]);
}

function delete_region(PDO $pdo, int $id): void {
    $pdo->prepare("DELETE FROM regions WHERE id = :id")->execute([':id' => $id]);
}

/**
 * Build the named-parameter array for region insert/update queries.
 * Empty strings are converted to NULL so the table stays clean.
 */
function region_params(array $data): array {
    $nullIfEmpty = function ($v) { return ($v === '' || $v === null) ? null : $v; };
    return [
        ':name'              => $data['name'],
        ':area'              => $data['area'],
        ':badge_label'       => $nullIfEmpty($data['badge_label']),
        ':short_description' => $data['short_description'],
        ':icon'              => $nullIfEmpty($data['icon']),
        ':location_text'     => $nullIfEmpty($data['location_text']),
        ':highlight_icon'    => $nullIfEmpty($data['highlight_icon']),
        ':highlight_text'    => $nullIfEmpty($data['highlight_text']),
        ':history'           => $nullIfEmpty($data['history']),
        ':culture'           => $nullIfEmpty($data['culture']),
        ':capital'           => $nullIfEmpty($data['capital']),
        ':population'        => $nullIfEmpty($data['population']),
        ':area_km2'          => $nullIfEmpty($data['area_km2']),
        ':climate'           => $nullIfEmpty($data['climate']),
        ':location_full'     => $nullIfEmpty($data['location_full']),
    ];
}


/* -------------------------------------------------------------------------
 *  Landmarks
 * ------------------------------------------------------------------------- */

function get_landmarks_for_region(PDO $pdo, int $regionId): array {
    $stmt = $pdo->prepare(
        "SELECT id, name, description, icon FROM landmarks
         WHERE region_id = :id ORDER BY id ASC"
    );
    $stmt->execute([':id' => $regionId]);
    return $stmt->fetchAll();
}

function get_landmark_by_id(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM landmarks WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function get_landmarks_for_dashboard(PDO $pdo): array {
    return $pdo->query(
        "SELECT l.id, l.name, l.icon, l.description, r.name AS region_name
         FROM landmarks l
         INNER JOIN regions r ON r.id = l.region_id
         ORDER BY l.id DESC"
    )->fetchAll();
}

function insert_landmark(PDO $pdo, array $data): int {
    $sql = "INSERT INTO landmarks (region_id, name, description, icon)
            VALUES (:region_id, :name, :description, :icon)";
    $pdo->prepare($sql)->execute(landmark_params($data));
    return (int)$pdo->lastInsertId();
}

function update_landmark(PDO $pdo, int $id, array $data): void {
    $sql = "UPDATE landmarks
            SET region_id = :region_id, name = :name,
                description = :description, icon = :icon
            WHERE id = :id";
    $pdo->prepare($sql)->execute(landmark_params($data) + [':id' => $id]);
}

function delete_landmark(PDO $pdo, int $id): void {
    $pdo->prepare("DELETE FROM landmarks WHERE id = :id")->execute([':id' => $id]);
}

function landmark_params(array $data): array {
    return [
        ':region_id'   => (int)$data['region_id'],
        ':name'        => $data['name'],
        ':description' => $data['description'] === '' ? null : $data['description'],
        ':icon'        => $data['icon']        === '' ? null : $data['icon'],
    ];
}
