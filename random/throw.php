<?php
$number = rand(0, 1);

echo json_encode([
    'success' => true,
    'message' => 'Success operation!',
    'result' => $number
]);
