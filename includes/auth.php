<?php
/**
 * Session protection for AirAsia Rewards HW4.
 */

function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Require an authenticated session. Redirects to login when missing.
 */
function require_login(): void
{
    start_app_session();

    if (empty($_SESSION['userId'])) {
        header('Location: login.php');
        exit;
    }
}

function is_logged_in(): bool
{
    start_app_session();
    return !empty($_SESSION['userId']);
}

function current_user_id(): ?int
{
    start_app_session();
    return isset($_SESSION['userId']) ? (int) $_SESSION['userId'] : null;
}

function current_username(): string
{
    start_app_session();
    return isset($_SESSION['userName']) ? (string) $_SESSION['userName'] : '';
}

function current_role(): string
{
    start_app_session();
    return isset($_SESSION['role']) ? (string) $_SESSION['role'] : '';
}

function logout_user(): void
{
    start_app_session();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'] ?? '',
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
