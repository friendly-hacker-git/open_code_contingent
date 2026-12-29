<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

const OCK_CRYPTO_PREFIX = 'OCK1';
const OCK_CRYPTO_NONCE_BYTES = 16;
const OCK_CRYPTO_TAG_BYTES = 32;
const OCK_CRYPTO_KEY_BYTES = 32;

function ock_key_path(): string
{
    return ock_data_dir() . '/key.bin';
}

function ock_key(): string
{
    $path = ock_key_path();
    if (!is_file($path)) {
        file_put_contents($path, random_bytes(OCK_CRYPTO_KEY_BYTES), LOCK_EX);
        chmod($path, 0600);
    }
    $key = (string) file_get_contents($path);
    if (strlen($key) !== OCK_CRYPTO_KEY_BYTES) {
        throw new RuntimeException('invalid key');
    }
    return $key;
}

function ock_crypto_keys(string $key): array
{
    return [
        hash_hmac('sha256', 'ock-encryption-key', $key, true),
        hash_hmac('sha256', 'ock-authentication-key', $key, true),
    ];
}

function ock_keystream(string $encKey, string $nonce, int $length): string
{
    $stream = '';
    for ($counter = 0; strlen($stream) < $length; $counter++) {
        $stream .= hash_hmac('sha256', $nonce . pack('N', $counter), $encKey, true);
    }
    return substr($stream, 0, $length);
}

function ock_encrypt(string $plain): string
{
    [$encKey, $macKey] = ock_crypto_keys(ock_key());
    $nonce = random_bytes(OCK_CRYPTO_NONCE_BYTES);
    $cipher = $plain ^ ock_keystream($encKey, $nonce, strlen($plain));
    $payload = OCK_CRYPTO_PREFIX . $nonce . $cipher;
    $tag = hash_hmac('sha256', $payload, $macKey, true);
    return base64_encode($payload . $tag);
}

function ock_decrypt_legacy(string $raw): string
{
    if (!function_exists('sodium_crypto_secretbox_open') || !defined('SODIUM_CRYPTO_SECRETBOX_NONCEBYTES')) {
        return '';
    }
    $nonceBytes = (int) SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
    if (strlen($raw) < $nonceBytes + 16) {
        return '';
    }
    $nonce = substr($raw, 0, $nonceBytes);
    $cipher = substr($raw, $nonceBytes);
    $plain = sodium_crypto_secretbox_open($cipher, $nonce, ock_key());
    return is_string($plain) ? $plain : '';
}

function ock_decrypt(string $blob): string
{
    $raw = base64_decode($blob, true);
    if ($raw === false) {
        return '';
    }
    $prefixLength = strlen(OCK_CRYPTO_PREFIX);
    $minimum = $prefixLength + OCK_CRYPTO_NONCE_BYTES + OCK_CRYPTO_TAG_BYTES;
    if (strlen($raw) >= $minimum && substr($raw, 0, $prefixLength) === OCK_CRYPTO_PREFIX) {
        $payload = substr($raw, 0, -OCK_CRYPTO_TAG_BYTES);
        $tag = substr($raw, -OCK_CRYPTO_TAG_BYTES);
        [$encKey, $macKey] = ock_crypto_keys(ock_key());
        $expected = hash_hmac('sha256', $payload, $macKey, true);
        if (!hash_equals($expected, $tag)) {
            return '';
        }
        $nonce = substr($raw, $prefixLength, OCK_CRYPTO_NONCE_BYTES);
        $cipher = substr($payload, $prefixLength + OCK_CRYPTO_NONCE_BYTES);
        return $cipher ^ ock_keystream($encKey, $nonce, strlen($cipher));
    }
    return ock_decrypt_legacy($raw);
}
