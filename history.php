<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$user = current_user();
$statement = db()->prepare(
    'SELECT difficulty, moves, duration_seconds, score, created_at
     FROM game_scores
     WHERE user_id = :user_id
     ORDER BY created_at DESC
     LIMIT 100'
);
$statement->execute(['user_id' => $user['id']]);
$games = $statement->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My games — Mindflip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span class="brand-mark">✦</span> mindflip</a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link" href="index.php">Play</a><a class="nav-link" href="leaderboard.php">Leaderboard</a><a class="nav-link active" href="history.php">My games</a>
            <form class="nav-form" action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="nav-link nav-button" type="submit">Log out</button></form>
        </nav>
    </header>
    <main class="page-shell content-page">
        <div class="page-heading"><div class="eyebrow"><span class="eyebrow-dot"></span> Your personal bests</div><h1>Game history</h1><p>Welcome back, <?= h($user['username']) ?>. Here are your latest 100 games.</p></div>
        <div class="table-wrap">
            <?php if ($games): ?>
                <table class="data-table">
                    <thead><tr><th>Date</th><th>Difficulty</th><th>Moves</th><th>Time</th><th>Score</th></tr></thead>
                    <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr><td><?= h(date('M j, Y · g:i a', strtotime($game['created_at']))) ?></td><td><span class="level-badge"><?= h($game['difficulty']) ?></span></td><td><?= (int) $game['moves'] ?></td><td><?= format_duration((int) $game['duration_seconds']) ?></td><td class="score-value"><?= number_format((int) $game['score']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">No saved games yet. <a href="index.php">Play a round</a> and your results will appear here.</div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
