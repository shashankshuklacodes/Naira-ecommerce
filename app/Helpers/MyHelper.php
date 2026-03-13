<?php

use Carbon\Carbon;
use Vinkla\Hashids\Facades\Hashids;

function truncate_text($text, $length = 10, $symbol = null)
{
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . ($symbol == null ? '...' : $symbol);
    }
    return $text;
}

function obfuscateId($data)
{
    $encryption_key = 'your-secret-encryption-key'; // Must be 32 bytes for AES-256
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = openssl_random_pseudo_bytes($iv_length);

    $serializedData = serialize($data);

    $encryptedData = openssl_encrypt($serializedData, 'aes-256-cbc', $encryption_key, OPENSSL_RAW_DATA, $iv);

    // Combine IV + encrypted data
    $combined = $iv . $encryptedData;

    // Encode to base64 and make it URL-safe
    $base64 = base64_encode($combined);
    $urlSafe = rtrim(strtr($base64, '+/', '-_'), '=');

    return $urlSafe;
}

function deobfuscateId($encodedInput)
{
    $encryption_key = 'your-secret-encryption-key'; // Must be same as above
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');

    // Convert back to standard base64
    $base64 = strtr($encodedInput, '-_', '+/');
    // Pad base64 string if needed
    $padding = strlen($base64) % 4;
    if ($padding > 0) {
        $base64 .= str_repeat('=', 4 - $padding);
    }

    $combined = base64_decode($base64);

    if ($combined === false || strlen($combined) <= $iv_length) {
        return null; // Invalid input
    }

    $iv = substr($combined, 0, $iv_length);
    $encryptedData = substr($combined, $iv_length);

    $decryptedData = openssl_decrypt($encryptedData, 'aes-256-cbc', $encryption_key, OPENSSL_RAW_DATA, $iv);

    if ($decryptedData === false) {
        return null; // Decryption failed
    }

    return unserialize($decryptedData);
}

?>