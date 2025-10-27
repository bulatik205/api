<?php
# Простое число?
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

function isPrime($n) {
    if (!is_numeric($n) || $n < 2 || (int)$n != $n) {
        return false;
    }
    
    $n = (int)$n;
    if ($n == 2) return true;
    if ($n % 2 == 0) return false;
    
    for ($i = 3; $i <= sqrt($n); $i += 2) {
        if ($n % $i == 0) return false;
    }
    return true;
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => isPrime($number),
    'a' => $data["a"]
]);
?>