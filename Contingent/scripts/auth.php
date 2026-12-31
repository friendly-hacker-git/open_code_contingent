<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function ock_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => false]);
        session_start();
    }
}

function ock_is_loopback(string $ip): bool
{
    return in_array($ip, ['127.0.0.1', '::1'], true);
}

function ock_login_url(): string
{
    /* Absolute address of login.php, derived from DOCUMENT_ROOT and
       this file's location. RELATIVE redirects ("Location: login.php")
       end in an infinite redirect loop under the built-in PHP server:
       nonexistent paths fall back to the nearest index.php, whose
       guard then redirects RELATIVELY again - every call of e.g.
       /settings/ while logged out (or any wrong path) spun forever
       (found in the 2026-12-31 test round). Under Apache in a
       subfolder the computed address stays correct as well. */
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) && is_string($_SERVER['DOCUMENT_ROOT'])
        ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/') : '';
    $fsHere  = str_replace('\\', '/', __DIR__);
    if ($docRoot !== '' && strpos($fsHere . '/', $docRoot . '/') === 0) {
        $web  = substr($fsHere, strlen($docRoot));        /* "/scripts" or "/Contingent/scripts" */
        $base = preg_replace('#/scripts$#', '', $web);   /* app base: "" or "/Contingent" */
        return ($base === '' ? '' : $base) . '/login.php';
    }
    return 'login.php'; /* last fallback: the old relative address */
}

function ock_enforce_security(): void
{
    $settings = ock_load_settings();
    if (($settings['security'] ?? 'local') !== 'local') {
        return;
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) && is_string($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    if (!ock_is_loopback($ip)) {
        http_response_code(403);
        echo 'Access from this computer only.';
        exit;
    }
}

function ock_require_login(): void
{
    ock_session();
    ock_enforce_security();
    /* Login shown (default) or bypassed ("Security" tab of the settings
       page): with bypass the whole page opens WITHOUT any login - only
       for a trusted home network. */
    $settings = ock_load_settings();
    if (!empty($settings['login_bypass'])) {
        return;
    }
    if (empty($_SESSION['ock_user'])) {
        header('Location: ' . ock_login_url());
        exit;
    }
}

function ock_try_login(string $user, string $password): bool
{
    ock_session();
    $settings = ock_load_settings();
    $now = time();
    $failed = isset($_SESSION['ock_failed']) ? (int) $_SESSION['ock_failed'] : 0;
    $last = isset($_SESSION['ock_last']) ? (int) $_SESSION['ock_last'] : 0;
    if ($failed >= 5 && $now - $last < 60) {
        return false;
    }
    $ok = hash_equals((string) ($settings['user'] ?? 'admin'), $user)
        && password_verify($password, (string) ($settings['password_hash'] ?? ''));
    if ($ok) {
        session_regenerate_id(true);
        $_SESSION['ock_user'] = $user;
        unset($_SESSION['ock_failed'], $_SESSION['ock_last']);
        return true;
    }
    $_SESSION['ock_failed'] = $failed + 1;
    $_SESSION['ock_last'] = $now;
    return false;
}

function ock_logout(): void
{
    ock_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
