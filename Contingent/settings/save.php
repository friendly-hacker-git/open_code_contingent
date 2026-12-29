<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/../scripts/auth.php';
require_once __DIR__ . '/../scripts/config.php';
require_once __DIR__ . '/../scripts/autotranslate/i18n.php';

ock_require_login();

$token = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
if ($token === '' || !hash_equals((string) ($_SESSION['ock_csrf'] ?? ''), $token)) {
    http_response_code(403);
    echo 'Invalid form.';
    exit;
}

$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
if ($action === 'clear') {
    $path = ock_credentials_path();
    if (is_file($path)) {
        unlink($path);
    }
    unset($_SESSION['ock_csrf']);
    header('Location: index.php?saved=1');
    exit;
}

/* ---- Translation settings (family standard) ---- */
$actionTranslation = isset($_POST['translation_engine']) && is_string($_POST['translation_engine']);
if ($actionTranslation) {
    $engine = $_POST['translation_engine'];
    if (!in_array($engine, ['auto', 'none', 'mymemory', 'libretranslate', 'google'], true)) {
        $engine = 'auto';
    }
    $url = isset($_POST['libretranslate_url']) && is_string($_POST['libretranslate_url'])
        ? trim($_POST['libretranslate_url']) : '';
    if ($engine === 'libretranslate' && $url === '') {
        $url = i18n_default_lt_url();
    }
    if ($url !== '' && stripos($url, '://') === false) {
        $url = 'http://' . $url;
    }
    $file = ock_translation_config_path();
    $out  = "<?php\n";
    $out .= "/* Made with Open Code (AI) for the world */\n";
    $out .= "/* TRANSLATION ENGINE CONFIG - written by the settings page */\n\n";
    $out .= '$TRANSLATION_ENGINE = ' . var_export($engine, true) . ";\n\n";
    $out .= '$LIBRETRANSLATE_URL = ' . var_export($url, true) . ";\n";
    file_put_contents($file, $out, LOCK_EX);
}

$settings = ock_load_settings();
$port = isset($_POST['port']) && is_numeric($_POST['port']) ? (int) $_POST['port'] : (int) $settings['port'];
if ($port >= 1024 && $port <= 65535) {
    $settings['port'] = $port;
}
$security = isset($_POST['security']) && is_string($_POST['security']) ? $_POST['security'] : '';
if (in_array($security, ['local', 'public'], true)) {
    $settings['security'] = $security;
}
/* Login shown / bypassed (Security tab). Only written when the radio
   was posted; default stays false (login active). */
if (isset($_POST['login_mode']) && is_string($_POST['login_mode'])) {
    $settings['login_bypass'] = ($_POST['login_mode'] === 'bypass');
}
$webUser = isset($_POST['web_user']) && is_string($_POST['web_user']) ? trim($_POST['web_user']) : '';
if ($webUser !== '') {
    $settings['user'] = $webUser;
}
$webPass = isset($_POST['web_pass']) && is_string($_POST['web_pass']) ? $_POST['web_pass'] : '';
if ($webPass !== '') {
    $settings['password_hash'] = password_hash($webPass, PASSWORD_DEFAULT);
}
ock_save_settings($settings);

$credentials = ock_load_credentials();
foreach (['api_key', 'username', 'password', 'cookie'] as $field) {
    if (isset($_POST[$field]) && is_string($_POST[$field]) && $_POST[$field] !== '') {
        $credentials[$field] = $_POST[$field];
    }
}
ock_save_credentials($credentials);
unset($_SESSION['ock_csrf']);
header('Location: index.php?saved=1');
exit;
