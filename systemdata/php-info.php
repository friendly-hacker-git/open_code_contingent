<?php
/* Made with Open Code (AI) for the world */
$cli = PHP_SAPI === 'cli';
require_once __DIR__ . '/../Contingent/scripts/config.php';
$s = ock_load_settings();

$rows = [
    'PHP version' => PHP_VERSION,
    'Server API' => PHP_SAPI,
    'Configuration file' => php_ini_loaded_file() ?: '(none)',
    'curl' => extension_loaded('curl') ? 'available' : 'missing',
    'Encryption' => 'HMAC-SHA256 (without sodium)',
    'sodium (only for old data)' => extension_loaded('sodium') ? 'available' : 'not needed',
    'Data folder' => ock_data_dir(),
    'Web port' => (string) $s['port'],
    'Web access' => $s['security'] === 'local' ? 'local only' : 'network',
];

if (!$cli) {
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>PHP diagnostics</title>';
    echo '<style>body{background:#0c0c0c;color:#fafafa;font:14px Inter,Arial,sans-serif;margin:0;padding:32px}';
    echo 'h1{font:13px monospace;text-transform:uppercase;color:#8d9bc4}table{border-collapse:collapse;width:100%;max-width:720px}';
    echo 'td{padding:10px;border-bottom:1px solid #2e2e2e}td:first-child{color:#aeaeae;width:38%}</style></head><body>';
    echo '<h1>Open Code Contingent / PHP diagnostics</h1><table>';
    foreach ($rows as $k => $v) {
        echo '<tr><td>' . ock_h($k) . '</td><td>' . ock_h($v) . '</td></tr>';
    }
    echo '</table></body></html>';
    exit;
}

foreach ($rows as $k => $v) {
    echo str_pad($k . ':', 24) . $v . PHP_EOL;
}
