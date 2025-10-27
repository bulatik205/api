<?php
# Проверка на положительное число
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

function isComposite($n) {
    if (!is_numeric($n) || $n < 2 || (int)$n != $n) return false;
    if ($n == 1) return false;
    
    $n = (int)$n;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return true;
    }
    return false;
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => isComposite($number),
    'a' => $data["a"]
]);
?>