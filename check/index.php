<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

function getFile($type)
{
    return $type . '.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON. Error code: ' . json_last_error(),
            'error_message' => json_last_error_msg()
        ]);
        exit;
    }

    if (!isset($data['type'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON',
            'error_message' => 'JSON is don`t have type operation'
        ]);
        exit;
    }

    $requestPath = null;

    switch ($data['type']) {
        case 'composite':
            $requestPath = getFile('composite');
            break;

        case 'even':
            $requestPath = getFile('even');
            break;

        case 'float':
            $requestPath = getFile('float');
            break;

        case 'natural':
            $requestPath = getFile('natural');
            break;

        case 'plain':
            $requestPath = getFile('plain');
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Invalid JSON',
                'error_message' => 'In JSON: type don`t valid'
            ]);
            exit;
    }

    if (!file_exists($requestPath)) {
        $log = "Error: file don`t exists. Time: " . date('l jS \of F Y h:i:s A') . ". Error init: " . $data['type'];
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Server error. Please send log as admin',
            'error_message' => $log
        ]);
        exit;
    }

    require_once $requestPath;
}
