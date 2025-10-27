<?php
if (!isset($data["a"]) || !is_numeric($data["a"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'JSON is don`t have a or b OR a or b don`t numbers'
    ]);
    exit;
}

$result = sqrt($data["a"]);

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $result,
    'a' => $data['a']
]);
?>