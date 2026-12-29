<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/autotranslate/i18n.php';

function ock_request(string $url, string $key, string $cookie = ''): array
{
    $ch = curl_init($url);
    $headers = [
        'Authorization: Bearer ' . $key,
        'Accept: application/json',
        'User-Agent: Open-Code-Contingent/' . OCK_APP_VERSION,
    ];
    if ($cookie !== '') {
        $headers[] = 'Cookie: auth=' . $cookie;
    }
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if (!is_string($body)) {
        return ['status' => $status, 'data' => null, 'error' => $error];
    }
    return ['status' => $status, 'data' => json_decode($body, true), 'error' => ''];
}

function ock_number($value): float
{
    return is_numeric($value) ? (float) $value : 0.0;
}

function ock_money($micro): float
{
    return ock_number($micro) / 100000000;
}

function ock_fetch_quota(): array
{
    $credentials = ock_load_credentials();
    $key = isset($credentials['api_key']) ? (string) $credentials['api_key'] : '';
    $cookie = isset($credentials['cookie']) ? (string) $credentials['cookie'] : '';
    $result = [
        'ready' => false,
        'api_ok' => false,
        'model_count' => 0,
        'go' => [],
        'go_note' => t('quota.go.none'),
        'month' => ['cost' => 0.0, 'requests' => 0, 'tokens' => 0],
        'total' => ['cost' => 0.0, 'requests' => 0],
        'balance' => null,
        'balance_note' => t('quota.balance.note'),
        'warnings' => [],
        'updated' => date('Y-m-d H:i:s'),
    ];
    if ($key === '') {
        $result['warnings'][] = t('quota.warn.apikey');
        return $result;
    }
    $result['ready'] = true;

    $models = ock_request('https://opencode.ai/zen/v1/models', $key);
    if ($models['status'] === 200 && is_array($models['data']) && isset($models['data']['data']) && is_array($models['data']['data'])) {
        $result['api_ok'] = true;
        $result['model_count'] = count($models['data']['data']);
    } else {
        $result['warnings'][] = 'API key could not be checked (' . $models['status'] . ').';
    }

    $go = ock_request('https://opencode.ai/zen/go/v1/usage', $key);
    if ($go['status'] === 200 && isset($go['data']['usage']) && is_array($go['data']['usage'])) {
        foreach (['rolling' => t('quota.go.rolling'), 'weekly' => t('quota.go.weekly'), 'monthly' => t('quota.go.monthly')] as $name => $label) {
            $entry = $go['data']['usage'][$name] ?? [];
            $result['go'][] = [
                'label' => $label,
                'percent' => (int) round(ock_number($entry['percent'] ?? 0)),
                'status' => isset($entry['status']) ? (string) $entry['status'] : 'unknown',
                'resets' => isset($entry['resetsAt']) ? (string) $entry['resetsAt'] : '',
            ];
        }
        $result['go_note'] = t('quota.go.active');
    } elseif ($go['status'] === 403) {
        $result['go_note'] = t('quota.go.inactive');
    } else {
        $result['go_note'] = str_replace('%status%', (string) $go['status'], t('quota.go.unavailable'));
    }

    $summary = ock_request('https://opencode.ai/console/api/usage/summary', $key);
    if ($summary['status'] === 200 && is_array($summary['data'])) {
        $result['total']['cost'] = ock_money($summary['data']['totalCostMicroCents'] ?? 0);
        $result['total']['requests'] = (int) ock_number($summary['data']['totalRequests'] ?? 0);
    }

    $daily = ock_request('https://opencode.ai/console/api/usage/cost-by-day', $key);
    if ($daily['status'] === 200 && is_array($daily['data'])) {
        $month = gmdate('Y-m');
        foreach ($daily['data'] as $day) {
            if (!is_array($day) || !isset($day['date']) || strpos((string) $day['date'], $month) !== 0) {
                continue;
            }
            $result['month']['cost'] += ock_money($day['totalCostMicroCents'] ?? 0);
            $result['month']['requests'] += (int) ock_number($day['totalRequests'] ?? 0);
            $result['month']['tokens'] += (int) ock_number($day['totalTokens'] ?? 0);
        }
    } else {
        $result['warnings'][] = str_replace('%status%', (string) $daily['status'], t('quota.warn.usage'));
    }

    if ($cookie !== '') {
        $billing = ock_request('https://opencode.ai/console/api/billing/status', $key, $cookie);
        if ($billing['status'] === 200 && is_array($billing['data'])) {
            $result['balance'] = ock_money($billing['data']['balanceMicroCents'] ?? 0);
            $result['balance_note'] = 'Balance from the console session.';
        } else {
            $result['balance_note'] = 'Console session expired or invalid (' . $billing['status'] . ').';
        }
    }

    return $result;
}
