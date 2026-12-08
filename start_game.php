<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed.'], 405);
}

$data = read_json_request();
if (!verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    json_response(['error' => 'Your session expired. Refresh the page and try again.'], 403);
}

$levels = ['easy', 'medium', 'hard'];
$level = $data['level'] ?? null;
if (!is_string($level) || !in_array($level, $levels, true)) {
    json_response(['error' => 'Choose a valid difficulty level.'], 422);
}

$token = bin2hex(random_bytes(24));
$_SESSION['active_game'] = [
    'token' => $token,
    'level' => $level,
    'started_at' => time(),
];

json_response(['game_token' => $token]);
