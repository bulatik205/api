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

$number = $data["a"] + 0;

# Это натуральное число?
function isNatural($n) { 
    return filter_var($n, FILTER_VALIDATE_INT) !== false && $n > 0;
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => isNatural($number),
    'a' => $data["a"]
]);
?>