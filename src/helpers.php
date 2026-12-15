<?php

declare(strict_types=1);

/**
 * Escape a value for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Start the session once, with safe cookie settings.
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }
}

/**
 * Return the CSRF token for this session, creating it if needed.
 */
function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Check a submitted CSRF token against the session's.
 */
function csrf_valid(mixed $submitted): bool
{
    start_session();

    return is_string($submitted)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submitted);
}

/**
 * Read a flash value from the session and remove it.
 */
function flash_pull(string $key, mixed $default = null): mixed
{
    start_session();
    $value = $_SESSION[$key] ?? $default;
    unset($_SESSION[$key]);

    return $value;
}

/**
 * Redirect and stop.
 */
function redirect(string $location): never
{
    header('Location: ' . $location, true, 303);
    exit;
}
