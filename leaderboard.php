<?php
require_once __DIR__ . '/includes/bootstrap.php';

$statement = db()->query(
    'SELECT u.username, s.difficulty, s.moves, s.duration_seconds, s.score, s.created_at
     FROM game_scores s
     INNER JOIN users u ON u.id = s.user_id
     ORDER BY s.score DESC, s.duration_seconds ASC, s.created_at ASC
     LIMIT 25'
);
$scores = $statement->fetchAll();
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leaderboard — Mindflip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span class="brand-mark">✦</span> mindflip</a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link" href="index.php">Play</a><a class="nav-link active" href="leaderboard.php">Leaderboard</a>
            <?php if ($user): ?><a class="nav-link" href="history.php">My games</a><form class="nav-form" action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><button class="nav-link nav-button" type="submit">Log out</button></form>
            <?php else: ?><a class="nav-link" href="login.php">Log in</a><a class="button button-small button-outline" href="register.php">Sign up</a><?php endif; ?>
        </nav>
    </header>
    <main class="page-shell content-page">
        <div class="page-heading"><div class="eyebrow"><span class="eyebrow-dot"></span> The sharpest minds</div><h1>Leaderboard</h1><p>Top 25 scores from players in the Mindflip community.</p></div>
        <div class="table-wrap">
            <?php if ($scores): ?>
                <table class="data-table">
                    <thead><tr><th>Rank</th><th>Player</th><th>Difficulty</th><th>Moves</th><th>Time</th><th>Score</th></tr></thead>
                    <tbody>
                    <?php foreach ($scores as $index => $score): ?>
                        <tr><td class="rank">#<?= $index + 1 ?></td><td><?= h($score['username']) ?></td><td><span class="level-badge"><?= h($score['difficulty']) ?></span></td><td><?= (int) $score['moves'] ?></td><td><?= format_duration((int) $score['duration_seconds']) ?></td><td class="score-value"><?= number_format((int) $score['score']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">No scores yet. <a href="index.php">Play the first game!</a></div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
