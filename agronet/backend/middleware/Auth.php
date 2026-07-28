<?php

class Auth
{
    public static function user()
    {
        $header = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '';
        if (!preg_match('/^Bearer\\s+(.+)$/i', $header, $matches)) {
            return null;
        }
        return JWT::verify($matches[1]);
    }

    public static function requireUser()
    {
        $user = self::user();
        if ($user === null) {
            Response::error('Authentification requise.', 401);
        }
        return $user;
    }
}
