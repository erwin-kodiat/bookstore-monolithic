<?php
/**
 * includes/bootstrap.php
 *
 * THE single entry point required by every page (first line, always).
 * Handles: session, config constants, class autoloader, global helpers.
 *
 * Usage from public pages:      require_once __DIR__ . '/../includes/bootstrap.php';
 * Usage from public/admin pages: require_once __DIR__ . '/../../includes/bootstrap.php';
 */

declare(strict_types=1);

// ── 1. Session ────────────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── 2. Config (from Docker env vars defined in docker-compose.yml) ────────────
define('DB_HOST',        getenv('DB_HOST')  ?: 'db');
define('DB_PORT',        getenv('DB_PORT')  ?: '3306');
define('DB_NAME',        getenv('DB_NAME')  ?: 'bookstore');
define('DB_USER',        getenv('DB_USER')  ?: 'bookstore');
define('DB_PASS',        getenv('DB_PASS')  ?: 'secret');
define('BOOKS_PER_PAGE', 8);
define('BASE_URL',       '/');   // Absolute root — works from any page depth

// ── 3. Autoloader (ClassName → src/ClassName.php) ────────────────────────────
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/../src/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ── 4. Global helper functions ────────────────────────────────────────────────

/**
 * HTTP redirect using BASE_URL as root. Terminates request.
 */
function redirect(string $path): never
{
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}

/**
 * Safe HTML output (prevents XSS). Use on every user-supplied value in templates.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Flash message helper (one-time session messages).
 *   flash('success', 'Saved!')  — sets a message
 *   flash('success')            — reads and clears the message; returns null if none
 */
function flash(string $key, string $message = ''): ?string
{
    if ($message !== '') {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

/**
 * Format a price as currency string.
 */
function money(float $amount): string
{
    return '$' . number_format($amount, 2);
}
