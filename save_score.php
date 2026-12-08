<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed.'], 405);
}
if (!verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    json_response(['error' => 'Your session expired. Refresh the page and try again.'], 403);
}

$user = current_user();
if (!$user) {
    json_response(['error' => 'Log in to save your score.'], 401);
}

$data = read_json_request();
$activeGame = $_SESSION['active_game'] ?? null;
$token = $data['game_token'] ?? null;
$level = $data['level'] ?? null;
$moves = filter_var($data['moves'] ?? null, FILTER_VALIDATE_INT);
$seconds = filter_var($data['seconds'] ?? null, FILTER_VALIDATE_INT);
$pairsByLevel = ['easy' => 8, 'medium' => 10, 'hard' => 15];

if (!is_array($activeGame)
    || !is_string($token)
    || !hash_equals($activeGame['token'], $token)
    || !is_string($level)
    || $level !== $activeGame['level']
    || !isset($pairsByLevel[$level])
    || $moves === false
    || $seconds === false
    || $moves < $pairsByLevel[$level]
    || $moves > 1000
    || $seconds < 0
    || $seconds > 7200) {
    json_response(['error' => 'This game result is invalid. Start a new game and try again.'], 422);
}

$elapsed = time() - (int) $activeGame['started_at'];
if ($elapsed < 0 || $seconds > $elapsed + 5 || $elapsed > 7200) {
    json_response(['error' => 'The game duration could not be verified. Please try a new game.'], 422);
}

$levelMultiplier = ['easy' => 1, 'medium' => 1.5, 'hard' => 2];
$score = (int) round(max(1000 - $moves * 12 - $seconds * 4, 100) * $levelMultiplier[$level]);
$statement = db()->prepare(
    'INSERT INTO game_scores (user_id, difficulty, moves, duration_seconds, score)
     VALUES (:user_id, :difficulty, :moves, :duration_seconds, :score)'
);
$statement->execute([
    'user_id' => $user['id'],
    'difficulty' => $level,
    'moves' => $moves,
    'duration_seconds' => $seconds,
    'score' => $score,
]);

unset($_SESSION['active_game']);
json_response(['score' => $score, 'message' => 'Score saved.']);
