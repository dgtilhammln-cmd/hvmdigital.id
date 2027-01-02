<?php

namespace App\Services;

use App\Models\AdminPushSubscription;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

/**
 * Pure-PHP Web Push sender (RFC 8291 aes128gcm + RFC 8292 VAPID ES256).
 * Zero external Composer packages required: uses native PHP OpenSSL + cURL.
 */
class AdminWebPushService
{
    public const SETTING_PUB = 'admin_vapid_public_key';
    public const SETTING_PRIV = 'admin_vapid_private_pem';

    public static function getVapidKeys(): array
    {
        $pub = trim((string) Setting::get(self::SETTING_PUB, ''));
        $priv = (string) Setting::get(self::SETTING_PRIV, '');

        if ($pub !== '' && $priv !== '') {
            return ['public' => $pub, 'private_pem' => $priv];
        }

        // Auto-generate P-256 EC keypair once and store in settings
        $res = openssl_pkey_new([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);

        if (!$res) {
            throw new \RuntimeException('Gagal membuat kunci VAPID OpenSSL prime256v1.');
        }

        openssl_pkey_export($res, $privPem);
        $details = openssl_pkey_get_details($res);
        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $rawPub = "\x04" . $x . $y;
        $pubB64 = self::base64UrlEncode($rawPub);

        Setting::set(self::SETTING_PUB, $pubB64);
        Setting::set(self::SETTING_PRIV, $privPem);

        return ['public' => $pubB64, 'private_pem' => $privPem];
    }

    public static function getPublicKey(): string
    {
        return self::getVapidKeys()['public'];
    }

    /**
     * Send push payload to all subscribed admin PWA devices.
     */
    public static function broadcast(array $payload): array
    {
        try {
            AdminPushSubscription::ensureSchema();
            $subs = AdminPushSubscription::all();
            if ($subs->isEmpty()) {
                return ['sent' => 0, 'failed' => 0, 'removed' => 0];
            }

            $keys = self::getVapidKeys();
            $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $sent = 0;
            $failed = 0;
            $removed = 0;

            foreach ($subs as $sub) {
                $code = self::sendOne($sub, $jsonPayload, $keys);
                if ($code >= 200 && $code < 300) {
                    $sent++;
                    $sub->forceFill(['last_used_at' => now()])->save();
                } elseif (in_array($code, [404, 410], true)) {
                    $sub->delete();
                    $removed++;
                } else {
                    $failed++;
                    Log::warning('Admin Web Push failed', [
                        'sub_id' => $sub->id,
                        'status' => $code,
                    ]);
                }
            }

            return compact('sent', 'failed', 'removed');
        } catch (\Throwable $e) {
            Log::warning('AdminWebPushService broadcast error: ' . $e->getMessage());
            return ['sent' => 0, 'failed' => 1, 'removed' => 0, 'error' => $e->getMessage()];
        }
    }

    private static function sendOne(AdminPushSubscription $sub, string $payload, array $vapid): int
    {
        $endpoint = $sub->endpoint;
        $parts = parse_url($endpoint);
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return 400;
        }
        $audience = $parts['scheme'] . '://' . $parts['host'];

        $encrypted = self::encryptAes128Gcm(
            $payload,
            self::base64UrlDecode($sub->public_key),
            self::base64UrlDecode($sub->auth_token)
        );
        if ($encrypted === null) {
            return 500;
        }

        $jwt = self::createVapidJwt($audience, $vapid['private_pem']);
        $headers = [
            'Content-Type: application/octet-stream',
            'Content-Encoding: aes128gcm',
            'TTL: 86400',
            'Urgency: high',
            'Authorization: vapid t=' . $jwt . ', k=' . $vapid['public'],
        ];

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $encrypted,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_CONNECTTIMEOUT => 6,
        ]);
        curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $status;
    }

    /**
     * RFC 8291 aes128gcm payload encryption.
     */
    private static function encryptAes128Gcm(string $plaintext, string $userPubRaw, string $userAuth): ?string
    {
        if (strlen($userPubRaw) !== 65 || $userPubRaw[0] !== "\x04" || strlen($userAuth) < 16) {
            return null;
        }

        // 1. Ephemeral server EC P-256 keypair
        $localKey = openssl_pkey_new([
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ]);
        if (!$localKey) {
            return null;
        }
        $localDetails = openssl_pkey_get_details($localKey);
        $localPubRaw = "\x04"
            . str_pad($localDetails['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($localDetails['ec']['y'], 32, "\x00", STR_PAD_LEFT);

        // 2. Convert subscriber uncompressed public key to PEM (SubjectPublicKeyInfo DER header for prime256v1)
        $spkiHeader = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
        $peerPem = "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode($spkiHeader . $userPubRaw), 64, "\n")
            . "-----END PUBLIC KEY-----\n";
        $peerKey = openssl_pkey_get_public($peerPem);
        if (!$peerKey) {
            return null;
        }

        // 3. ECDH shared secret
        $sharedSecret = openssl_pkey_derive($peerKey, $localKey, 32);
        if ($sharedSecret === false) {
            return null;
        }

        $salt = random_bytes(16);

        // 4. RFC 8291 key schedule (HKDF-SHA256)
        $ikmInfo = "WebPush: info\x00" . $userPubRaw . $localPubRaw;
        $prkKey = hash_hkdf('sha256', $sharedSecret, 32, $ikmInfo, $userAuth);

        $cek = hash_hkdf('sha256', $prkKey, 16, "Content-Encoding: aes128gcm\x00", $salt);
        $nonce = hash_hkdf('sha256', $prkKey, 12, "Content-Encoding: nonce\x00", $salt);

        // 5. Pad with delimiter 0x02 (last record) and encrypt with AES-128-GCM
        $padded = $plaintext . "\x02";
        $tag = '';
        $ciphertext = openssl_encrypt($padded, 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag, '', 16);
        if ($ciphertext === false) {
            return null;
        }

        // 6. RFC 8188 aes128gcm header: salt(16) + rs(4 big-endian) + idlen(1) + keyid(65)
        $header = $salt . pack('N', 4096) . pack('C', strlen($localPubRaw)) . $localPubRaw;
        return $header . $ciphertext . $tag;
    }

    /**
     * RFC 8292 VAPID ES256 JWT.
     */
    private static function createVapidJwt(string $audience, string $privatePem): string
    {
        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $claims = self::base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => time() + 43200,
            'sub' => 'mailto:bisnis@hvm-digital.id',
        ], JSON_UNESCAPED_SLASHES));

        $signingInput = $header . '.' . $claims;
        $derSig = '';
        openssl_sign($signingInput, $derSig, $privatePem, OPENSSL_ALGO_SHA256);

        return $signingInput . '.' . self::base64UrlEncode(self::derToRawSignature($derSig));
    }

    /**
     * Convert ASN.1 DER ECDSA signature into raw 64-byte (R||S) format required by JWS ES256.
     */
    private static function derToRawSignature(string $der): string
    {
        $offset = 2;
        if (ord($der[1]) & 0x80) {
            $offset += ord($der[1]) & 0x7f;
        }
        $rLen = ord($der[$offset + 1]);
        $r = substr($der, $offset + 2, $rLen);
        $offset += 2 + $rLen;

        $sLen = ord($der[$offset + 1]);
        $s = substr($der, $offset + 2, $sLen);

        $r = ltrim($r, "\x00");
        $s = ltrim($s, "\x00");

        return str_pad($r, 32, "\x00", STR_PAD_LEFT) . str_pad($s, 32, "\x00", STR_PAD_LEFT);
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        $pad = strlen($data) % 4;
        if ($pad) {
            $data .= str_repeat('=', 4 - $pad);
        }
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
