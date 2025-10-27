<?php
if (!isset($data["a"]) || !is_numeric($data["a"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'JSON is don`t have `a` OR `a` don`t number'
    ]);
    exit;
}

$a = (int)$data['a'];

if ($data['a'] < 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'A negative number',
        'error_message' => '`a` must is positive in factorial'
    ]);
    exit;
}

if ($a > 100) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Number too large',
        'error_message' => 'Take a smaller number'
    ]);
    exit;
}

$result = 1;
for ($i = 2; $i <= $a; $i++) {
    $result *= $i;
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $result,
    'a' => $a
]);
?>