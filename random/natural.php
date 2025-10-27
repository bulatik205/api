<?php
if (!isset($data["a"]) || !is_numeric($data["a"]) || !isset($data["b"]) || !is_numeric($data["b"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'JSON is don`t have `a` or `b` OR `a` or `b` don`t number'
    ]);
    exit;
}

$number = rand($data["a"], $data["b"]);

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $number,
    'a' => $data["a"],
    'b' => $data["b"]
]);
