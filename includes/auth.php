<?php
/* =========================================================================
 * Session + admin authentication helpers.
 * Always require this BEFORE any HTML output.
 * ========================================================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

/**
 * Block the page if the visitor is not logged in as admin.
 * Pass the relative path to the login page (default works from /admin pages).
 */
function require_admin(string $loginPath = 'login.php'): void {
    if (!is_admin_logged_in()) {
        header('Location: ' . $loginPath);
        exit;
    }
}

function current_admin_username(): ?string {
    return $_SESSION['admin_username'] ?? null;
}

/**
 * Verify a username/password against the admins table.
 * Returns the admin row on success, null otherwise.
 */
function login_admin(PDO $pdo, string $username, string $password): ?array {
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']       = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        return $admin;
    }
    return null;
}

/**
 * Destroy the current admin session.
 */
function logout_admin(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * On first run we make sure a default admin account exists so the user
 * can log in straight after importing the schema (admin / admin123).
 */
function ensure_default_admin_exists(PDO $pdo): void {
    $count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($count === 0) {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES ('admin', :h)")
            ->execute([':h' => $hash]);
    }
}
