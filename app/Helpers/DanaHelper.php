<?php

namespace App\Helpers;

use Carbon\Carbon;

class DanaHelper
{
  public static function timestamp(): string
  {
    return Carbon::now('Asia/Jakarta')->format('Y-m-d\TH:i:sP');
  }

  public static function generateSignature(string $method, string $relativePath, string $bodyJson, string $timestamp, string $privateKeyPkcs8): string
  {
    // 1. Minify JSON (hilangkan spasi)
    $minifiedBody = preg_replace('/\\s+/', '', $bodyJson);

    // 2. SHA256 hash → hex lowercase
    $hash = hash('sha256', $minifiedBody);
    $hashLower = strtolower($hash);

    // 3. Buat string to sign
    $stringToSign = "{$method}:{$relativePath}:{$hashLower}:{$timestamp}";

    // 4. Load PKCS#8 private key
    $privateKey = openssl_pkey_get_private($privateKeyPkcs8);

    if (!$privateKey) {
      throw new \Exception("Invalid PKCS#8 private key");
    }

    // 5. Generate signature
    openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);

    return base64_encode($signature);
  }


  public static function getPrivateKey()
  {

    $privateKeyPath = app()->environment('local')
      ? storage_path(env('DANA_PRIVATE_KEY'))
      : storage_path(env('DANA_PRIVATE_KEY_PROD'));


    if (!file_exists($privateKeyPath)) {
      throw new \Exception("Private key tidak ditemukan: " . $privateKeyPath);
    }
    $privateKey = file_get_contents($privateKeyPath);
    $privateKey = str_replace("\r\n", "\n", $privateKey);
    // // Normalisasi line ending
    // if (app()->environment('production'));


    return $privateKey;
  }
}
