<?php

class Response
{
    // Success response
    public static function done($data = [], $msg = "", $meta = [])
    {
        $payload = [
            'data' => $data,
            'status_code' => 200,
            'status_msg' => $msg
        ];

        if (is_array($meta) && !empty($meta)) {
            $payload = array_merge($payload, $meta);
        }

        echo json_encode($payload);
        exit;
    }

    // Error response
    public static function error($data = [], $msg = "")
    {
        echo json_encode([
            'data' => $data,
            'status_code' => 404,
            'status_msg' => $msg
        ]);
        exit;
    }
    // Info response (for no changes, duplicates, etc.)
    public static function info($data = [], $msg = "")
    {
        echo json_encode([
            'data' => $data,
            'status_code' => 100,
            'status_msg' => $msg
        ]);
        exit;
    }
}
