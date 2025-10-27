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

$number = $data['a'];
$base = isset($data['base']) ? (float)$data['base'] : M_E;

if (isset($data['base'])) {
    if ($data['base'] == 1 || $data['base'] <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid base in JSON',
            'error_message' => 'Base don`t equal 1 OR base is positive'
        ]);
        exit;
    }
}

$result = log($number, $base);

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $result,
    'a' => $number,
    'base' => $base
]);
?>