<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

const OCK_APP_NAME = 'Open Code Contingent';
const OCK_APP_VERSION = '1.0.0';
const OCK_LOGIN_URL = 'https://opencode.ai/console/login';
const OCK_DEFAULT_PORT = 8094;

require_once __DIR__ . '/crypto.php';

function ock_data_dir(): string
{
    $base = getenv('XDG_CONFIG_HOME');
    if (!is_string($base) || $base === '') {
        $home = getenv('HOME');
        $base = is_string($home) && $home !== '' ? $home . '/.config' : sys_get_temp_dir();
    }
    $dir = $base . '/open-code-contingent';
    if (!is_dir($dir)) {
        mkdir($dir, 0700, true);
    }
    chmod($dir, 0700);
    return $dir;
}

function ock_settings_defaults(): array
{
    return [
        'port' => OCK_DEFAULT_PORT,
        'security' => 'local',
        'user' => 'admin',
        'password_hash' => password_hash('admin', PASSWORD_DEFAULT),
    ];
}

function ock_settings_path(): string
{
    return ock_data_dir() . '/settings.json';
}

function ock_translation_config_path(): string
{
    return ock_data_dir() . '/translation-config.php';
}

function ock_i18n_cache_dir(): string
{
    return ock_data_dir() . '/i18n-cache';
}

function ock_load_settings(): array
{
    $defaults = ock_settings_defaults();
    $path = ock_settings_path();
    if (!is_file($path)) {
        ock_save_settings($defaults);
        return $defaults;
    }
    $data = json_decode((string) file_get_contents($path), true);
    if (!is_array($data)) {
        return $defaults;
    }
    return array_merge($defaults, $data);
}

function ock_save_settings(array $settings): void
{
    $path = ock_settings_path();
    $tmp = $path . '.tmp';
    file_put_contents($tmp, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n", LOCK_EX);
    chmod($tmp, 0600);
    rename($tmp, $path);
}

function ock_credentials_path(): string
{
    return ock_data_dir() . '/credentials.bin';
}

function ock_load_credentials(): array
{
    $path = ock_credentials_path();
    if (!is_file($path)) {
        return [];
    }
    $plain = ock_decrypt((string) file_get_contents($path));
    if ($plain === '') {
        return [];
    }
    $data = json_decode($plain, true);
    return is_array($data) ? $data : [];
}

function ock_save_credentials(array $credentials): void
{
    $allowed = ['api_key', 'username', 'password', 'cookie'];
    $clean = [];
    foreach ($allowed as $field) {
        $clean[$field] = isset($credentials[$field]) && is_string($credentials[$field]) ? $credentials[$field] : '';
    }
    $path = ock_credentials_path();
    $tmp = $path . '.tmp';
    file_put_contents($tmp, ock_encrypt(json_encode($clean, JSON_UNESCAPED_SLASHES)), LOCK_EX);
    chmod($tmp, 0600);
    rename($tmp, $path);
}

function ock_masked(string $value): string
{
    return $value === '' ? '' : '****************';
}

function ock_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
