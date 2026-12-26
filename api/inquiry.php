<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = [];
if (is_string($raw) && $raw !== '' && str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $data = $decoded;
    }
} else {
    $data = $_POST;
}

$name = trim((string) ($data['name'] ?? ''));
$phone = trim((string) ($data['phone'] ?? ''));
$message = trim((string) ($data['message'] ?? ''));

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Please enter your name and phone / WhatsApp number.',
    ]);
    exit;
}

if (mb_strlen($name) > 120 || mb_strlen($phone) > 40 || mb_strlen($message) > 2000) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'One or more fields exceed the allowed length.',
    ]);
    exit;
}

$storageDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true) && !is_dir($storageDir)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Could not save inquiry at this time.']);
    exit;
}

$file = $storageDir . DIRECTORY_SEPARATOR . 'inquiries.json';
$entry = [
    'id' => bin2hex(random_bytes(8)),
    'created_at' => gmdate('c'),
    'name' => $name,
    'phone' => $phone,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
];

$handle = @fopen($file, 'c+');
if ($handle === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Unable to open inquiry log.']);
    exit;
}

try {
    flock($handle, LOCK_EX);
    $contents = stream_get_contents($handle);
    $items = [];
    if (is_string($contents) && trim($contents) !== '') {
        $parsed = json_decode($contents, true);
        if (is_array($parsed)) {
            $items = $parsed;
        }
    }
    $items[] = $entry;
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($handle);
    flock($handle, LOCK_UN);
} finally {
    fclose($handle);
}

echo json_encode([
    'ok' => true,
    'message' => 'Thank you! Your inquiry has been received by Farlex Animal Health.',
    'id' => $entry['id'],
]);
