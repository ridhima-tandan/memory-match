<?php
require_once __DIR__ . '/includes/bootstrap.php';

$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A colorful memory matching game. Flip cards, find pairs, and climb the leaderboard.">
    <title>Mindflip — Memory Match</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Mindflip home"><span class="brand-mark">✦</span> mindflip</a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link active" href="index.php">Play</a>
            <a class="nav-link" href="leaderboard.php">Leaderboard</a>
            <?php if ($user): ?>
                <a class="nav-link" href="history.php">My games</a>
                <span class="nav-user">Hi, <?= h($user['username']) ?></span>
                <form class="nav-form" action="logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <button class="nav-link nav-button" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a class="nav-link" href="login.php">Log in</a>
                <a class="button button-small button-outline" href="register.php">Sign up</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="page-shell">
        <section class="hero" id="welcome-panel">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> A little challenge for your brain</div>
                <h1>Make a match.<br><span>Make it count.</span></h1>
                <p>Flip the cards, find the pairs, and see how sharp your memory really is.</p>
                <button class="button button-primary button-large" id="start-button" type="button">Start a game <span aria-hidden="true">→</span></button>
                <div class="hero-note"><span aria-hidden="true">✦</span> Pick your level. Beat your best.</div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="glow glow-one"></div>
                <div class="glow glow-two"></div>
                <div class="float-card float-card-one"><span>🌙</span></div>
                <div class="float-card float-card-two"><span>🪐</span></div>
                <div class="float-card float-card-three"><span>✨</span></div>
                <div class="float-card float-card-four"><span>?</span></div>
                <div class="art-spark spark-one">✦</div>
                <div class="art-spark spark-two">✧</div>
            </div>
        </section>

        <section class="game-panel" id="game-panel" hidden>
            <div class="game-topline">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot"></span> Memory match</div>
                    <h2>Find all the pairs</h2>
                </div>
                <button class="button button-quiet" id="new-game-button" type="button"><span>Start game</span></button>
            </div>
            <div class="game-toolbar">
                <div class="difficulty-picker" role="group" aria-label="Choose difficulty">
                    <button class="difficulty-button selected" type="button" data-level="easy" aria-pressed="true">Easy</button>
                    <button class="difficulty-button" type="button" data-level="medium" aria-pressed="false">Medium</button>
                    <button class="difficulty-button" type="button" data-level="hard" aria-pressed="false">Hard</button>
                </div>
                <div class="game-stats" aria-live="polite">
                    <div class="stat"><span class="stat-icon">◷</span><span class="stat-label">Time</span><strong id="timer">00:00</strong></div>
                    <div class="stat"><span class="stat-icon">↗</span><span class="stat-label">Moves</span><strong id="moves">0</strong></div>
                    <div class="stat"><span class="stat-icon">✦</span><span class="stat-label">Pairs</span><strong id="pairs">0 / 8</strong></div>
                </div>
            </div>
            <div class="board-wrap">
                <div class="game-board" id="game-board" aria-label="Memory cards"></div>
            </div>
            <p class="game-hint">Find two cards with the same symbol to make a pair.</p>
        </section>

        <section class="feature-strip" aria-label="Game features">
            <article class="feature-card"><span class="feature-icon feature-purple">◷</span><div><h3>Beat the clock</h3><p>Every second is a chance to improve.</p></div></article>
            <article class="feature-card"><span class="feature-icon feature-pink">✦</span><div><h3>Train your brain</h3><p>Quick rounds, satisfying little wins.</p></div></article>
            <article class="feature-card"><span class="feature-icon feature-blue">♛</span><div><h3>Climb the ranks</h3><p>Save your score and top the board.</p></div></article>
        </section>

        <section class="developer-section" aria-labelledby="developer-title">
            <article class="developer-about">
                <div class="eyebrow"><span class="eyebrow-dot"></span> Behind the game</div>
                <h2 id="developer-title">About the developer</h2>
                <p>Mindflip was developed as an Internet and Web Technology assignment using HTML, CSS, JavaScript, PHP and MySQL. It brings together an interactive game experience and a full-stack web application.</p>
            </article>
            <aside class="developer-details" aria-label="Developer and project details">
                <div class="eyebrow"><span class="eyebrow-dot"></span> Project credits</div>
                <dl class="credit-list">
                    <div class="credit-row"><dt>Developed By</dt><dd>Ridhima Tandan</dd></div>
                    <div class="credit-row"><dt>Course</dt><dd>B.Tech – Computer Science &amp; Engineering</dd></div>
                    <div class="credit-row"><dt>Project</dt><dd>Internet and Web Technology Assignment</dd></div>
                </dl>
            </aside>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <a class="brand" href="index.php"><span class="brand-mark">✦</span> mindflip</a>
                <p>Memory Match</p>
            </div>
            <dl class="footer-credits">
                <div><dt>Developed By</dt><dd>Ridhima Tandan</dd></div>
                <div><dt>Course</dt><dd>B.Tech – Computer Science &amp; Engineering</dd></div>
                <div><dt>Project</dt><dd>Internet and Web Technology Assignment</dd></div>
            </dl>
        </div>
    </footer>

    <div class="modal-backdrop" id="win-modal" hidden>
        <section class="win-dialog" role="dialog" aria-modal="true" aria-labelledby="win-title">
            <button class="modal-close" id="close-win" type="button" aria-label="Close">×</button>
            <div class="win-emoji">🎉</div>
            <div class="eyebrow"><span class="eyebrow-dot"></span> Brilliantly done</div>
            <h2 id="win-title">You found them all!</h2>
            <p class="win-subtitle">A lovely little victory. Ready to beat that score?</p>
            <div class="win-stats">
                <div><span>Time</span><strong id="final-time">00:00</strong></div>
                <div><span>Moves</span><strong id="final-moves">0</strong></div>
                <div><span>Score</span><strong id="final-score">0</strong></div>
            </div>
            <p class="save-message" id="save-message" aria-live="polite"></p>
            <div class="win-actions">
                <button class="button button-primary" id="play-again-button" type="button">Play again <span aria-hidden="true">→</span></button>
                <?php if (!$user): ?>
                    <a class="button button-outline" href="login.php">Log in</a>
                <?php else: ?>
                    <a class="button button-outline" href="history.php">View my games</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <script>
        window.MINDFlIP = {
            csrfToken: <?= json_encode(csrf_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            isLoggedIn: <?= $user ? 'true' : 'false' ?>
        };
    </script>
    <script src="assets/js/game.js" defer></script>
</body>
</html>
