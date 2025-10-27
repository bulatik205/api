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

$n = (int)$data['a'];
$one = 0;
$two = 1;

for ($i = 2; $i < $n; $i++) {
    $next = (2 * $two) + $one;
    $one = $two;
    $two = $next; 
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $two,
    'a' => $n
]);
?>