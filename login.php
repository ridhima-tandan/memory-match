<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $statement = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = :username');
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int) $user['id'], 'username' => $user['username']];
            header('Location: index.php');
            exit;
        }
        $error = 'The username or password is incorrect.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — Mindflip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span class="brand-mark">✦</span> mindflip</a>
        <nav class="main-nav" aria-label="Main navigation"><a class="nav-link" href="index.php">Play</a><a class="nav-link" href="leaderboard.php">Leaderboard</a><a class="button button-small button-outline" href="register.php">Sign up</a></nav>
    </header>
    <main class="auth-shell">
        <section class="auth-card">
            <div class="eyebrow"><span class="eyebrow-dot"></span> Welcome back</div>
            <h1>Good to see you.</h1>
            <p class="auth-intro">Log in to save your scores and keep your winning streak going.</p>
            <?php if ($error !== ''): ?><div class="form-error" role="alert"><?= h($error) ?></div><?php endif; ?>
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="form-field"><label for="username">Username</label><input id="username" name="username" type="text" autocomplete="username" maxlength="24" required value="<?= h(trim((string) ($_POST['username'] ?? ''))) ?>"></div>
                <div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                <button class="button button-primary" type="submit">Log in <span aria-hidden="true">→</span></button>
            </form>
            <p class="auth-switch">New to Mindflip? <a href="register.php">Create an account</a></p>
        </section>
    </main>
</body>
</html>
