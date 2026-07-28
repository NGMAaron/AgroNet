<?php

class JWT
{
    public static function issue($payload, $ttl)
    {
        $header = self::encode(array('alg' => 'HS256', 'typ' => 'JWT'));
        $payload['iat'] = time();
        $payload['exp'] = time() + $ttl;
        $body = self::encode($payload);
        $signature = self::base64UrlEncode(hash_hmac('sha256', $header . '.' . $body, JWT_SECRET, true));
        return $header . '.' . $body . '.' . $signature;
    }

    public static function verify($token)
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        $expected = self::base64UrlEncode(hash_hmac('sha256', $parts[0] . '.' . $parts[1], JWT_SECRET, true));
        if (!hash_equals($expected, $parts[2])) {
            return null;
        }
        $payload = json_decode(self::base64UrlDecode($parts[1]), true);
        if (!is_array($payload) || empty($payload['exp']) || $payload['exp'] < time()) {
            return null;
        }
        return $payload;
    }

    private static function encode($value)
    {
        return self::base64UrlEncode(json_encode($value));
    }

    private static function base64UrlEncode($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($value)
    {
        return base64_decode(strtr($value, '-_', '+/'));
    }
}
