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
$two = 0;
$three = 1;
$memory = 0;

for ($i = 3; $i < $n; $i++) {
    $next = $one + $two + $three;
    $one = $two;
    $two = $three;
    $three = $next;
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $three,
    'a' => $data["a"]
]);
?>