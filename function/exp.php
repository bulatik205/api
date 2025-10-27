<?php
if (!isset($data["a"]) || !is_numeric($data["a"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'JSON is don`t have a OR a don`t numbers'
    ]);
    exit;
}

$number = $data['a'];
$base = M_E;

$result = $base ** $number;

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $result,
    'a' => $number,
    'base' => $base
]);
?>