<?php

namespace App\Helpers;

use Symfony\Component\HttpFoundation\Response;

class ResponseHelper
{
    public static array $response = [
        'status' => null,
        'code' => null,
        'message' => null,
        'data' => null
    ];

    public static function success(mixed $data, string $message, int $status = Response::HTTP_OK)
    {
        self::$response['status'] = 'success';
        self::$response['code'] = $status;
        self::$response['message'] = $message;
        self::$response['data'] = $data;

        return response()->json(self::$response, $status);
    }

    public static function error(mixed $data, string $message, int $status = Response::HTTP_BAD_REQUEST)
    {
        self::$response['status'] = 'error';
        self::$response['code'] = $status;
        self::$response['message'] = $message;
        self::$response['data'] = $data;

        return response()->json(self::$response, $status);
    }
}
