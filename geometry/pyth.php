<?php
if (!isset($data["a"]) || !is_numeric($data["a"]) || !isset($data["b"]) || !is_numeric($data["b"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'The json file does not contain the required variables, or they are not numbers'
    ]);
    exit;
}

if ($data["a"] < 0 || $data["b"] < 0) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'T. PIFAGOR: variables must be greater than zero'
    ]);
    exit;
} else {
    $gip = sqrt(($data["a"] ** 2) + ($data["b"] ** 2));
    $gip_rounded = number_format($gip, 2, '.', '');
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $gip_rounded,
    'a' => $data["a"],
    'b' => $data["b"]
]);
