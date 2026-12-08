# Mindflip — Memory Match

A responsive emoji memory game with three difficulty levels, player accounts, saved scores, a leaderboard, and personal game history. The app uses PHP sessions, PDO prepared statements, and MySQL.

## Requirements

- XAMPP with Apache, PHP 8.1 or later, and MySQL/MariaDB
- A modern browser

## Run with XAMPP (Windows)

1. Copy the complete `memory match` project folder into `C:\xampp\htdocs\` (for example, `C:\xampp\htdocs\memory-match`).
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/` in your browser.
4. Choose **Import**, select `database\memory_match.sql` from the project folder, and click **Import**. The script creates the `memory_match` database and its tables.
5. If your MySQL root account has a password, update the local database settings in `config\database.php` or set the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables. The defaults are `127.0.0.1`, `memory_match`, `root`, and an empty password, as in a fresh XAMPP installation.
 6. Visit `http://localhost/memory%20match/index.php`.
7. Create an account to save game scores, view your history, and appear on the leaderboard. You can also play without signing in.

## How to play

Choose Easy (8 pairs), Medium (10 pairs), or Hard (15 pairs), then select **Start a game**. Flip two cards per move and find every matching pair. The timer begins with your first flip. The score is based on moves, elapsed time, and difficulty. Sign in before playing if you want the completed score saved.

## Project structure

```text
memory-match/
├── assets/
│   ├── css/style.css
│   └── js/game.js
├── config/database.php
├── database/memory_match.sql
├── includes/
│   ├── bootstrap.php
│   └── functions.php
├── history.php
├── index.php
├── leaderboard.php
├── login.php
├── logout.php
├── register.php
├── save_score.php
└── start_game.php
```

`config/database.php` also accepts `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables for non-default local database settings.
