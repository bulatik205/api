<?php
if (!isset($data["a"]) || !is_numeric($data["a"]) || !isset($data["b"]) || !is_numeric($data["b"]) || !isset($data["c"]) || !is_numeric($data["c"])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'The json file does not contain the required variables, or they are not numbers'
    ]);
    exit;
}

$a = $data["a"];
$b = $data["b"];
$c = $data["c"];

if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid triangle',
        'error_message' => 'Triangle with these sides cannot exist'
    ]);
    exit;
}

if ($a < 0 || $b < 0 || $c < 0) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON',
        'error_message' => 'T. GERON: variables must be greater than zero'
    ]);
    exit;
} else {
    $per = ($a + $b + $c) / 2;
    $geron = sqrt($per * (($per - $a) * ($per - $b) * ($per - $c)));
    $geron_formated = number_format($geron, 2, '.', '');
}

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $geron_formated,
    'a' => $data["a"],
    'b' => $data["b"],
    'c' => $data["c"]
]);
