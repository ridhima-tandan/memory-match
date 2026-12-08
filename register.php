<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,24}$/', $username)) {
        $error = 'Choose a username with 3–24 letters, numbers, or underscores.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Your password must be between 8 and 72 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'The passwords do not match.';
    } else {
        $statement = db()->prepare('SELECT id FROM users WHERE username = :username');
        $statement->execute(['username' => $username]);
        if ($statement->fetch()) {
            $error = 'That username is already taken. Please choose another.';
        } else {
            $statement = db()->prepare('INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)');
            $statement->execute([
                'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int) db()->lastInsertId(), 'username' => $username];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an account — Mindflip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php"><span class="brand-mark">✦</span> mindflip</a>
        <nav class="main-nav" aria-label="Main navigation"><a class="nav-link" href="index.php">Play</a><a class="nav-link" href="leaderboard.php">Leaderboard</a><a class="button button-small button-outline" href="login.php">Log in</a></nav>
    </header>
    <main class="auth-shell">
        <section class="auth-card">
            <div class="eyebrow"><span class="eyebrow-dot"></span> Join the game</div>
            <h1>Make it official.</h1>
            <p class="auth-intro">Create an account to save your game history and compete for the top score.</p>
            <?php if ($error !== ''): ?><div class="form-error" role="alert"><?= h($error) ?></div><?php endif; ?>
            <form method="post" action="register.php">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <div class="form-field"><label for="username">Username</label><input id="username" name="username" type="text" autocomplete="username" minlength="3" maxlength="24" pattern="[A-Za-z0-9_]{3,24}" required value="<?= h(trim((string) ($_POST['username'] ?? ''))) ?>" aria-describedby="username-hint"><small id="username-hint" class="auth-intro" style="margin:0">3–24 letters, numbers, or underscores.</small></div>
                <div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required></div>
                <div class="form-field"><label for="confirm-password">Confirm password</label><input id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required></div>
                <button class="button button-primary" type="submit">Create account <span aria-hidden="true">→</span></button>
            </form>
            <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
        </section>
    </main>
</body>
</html>
