<?php
if (!isset($data["a"]) || !is_numeric($data["a"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'JSON is don`t have a OR a don`t number'
    ]);
    exit;
}

if (isset($data['degree'])) {
    if (!is_numeric($data['degree'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON',
            'error_message' => 'You degree is not number'
        ]);
        exit;
    }
    
    if ($data['degree'] <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON', 
            'error_message' => 'Degree must be positive number'
        ]);
        exit;
    }
    
    $degree = $data['degree'];
} else {
    $degree = 2;
}

$result = $data["a"] ** $degree;

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $result,
    'a' => $data['a'],
    'degree' => $degree
]);
?>