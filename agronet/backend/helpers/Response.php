<?php

class Response
{
    public static function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success($data = null, $status = 200)
    {
        self::json(array('success' => true, 'data' => $data), $status);
    }

    public static function error($message, $status = 400, $errors = null)
    {
        $payload = array('success' => false, 'message' => $message);
        if ($errors !== null) {
            $payload['errors'] = $errors;
        }
        self::json($payload, $status);
    }
}
