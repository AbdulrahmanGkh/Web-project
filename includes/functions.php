<?php
/* =========================================================================
 * Helper functions used across the whole project.
 * ========================================================================= */

/**
 * Escape a value for safe HTML output.
 * Use it whenever you echo data from the database into a page:
 *   <?= e($region['name']) ?>
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect the browser to another URL and stop execution.
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Save a one-time message to show on the next page load.
 * $type: 'success' | 'error'
 */
function flash_set(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Read and clear all flash messages.
 */
function flash_pop(): array {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}
