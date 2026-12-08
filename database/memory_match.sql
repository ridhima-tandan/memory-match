CREATE DATABASE IF NOT EXISTS memory_match
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE memory_match;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(24) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS game_scores (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL,
    moves SMALLINT UNSIGNED NOT NULL,
    duration_seconds SMALLINT UNSIGNED NOT NULL,
    score INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_scores_leaderboard (score, duration_seconds, created_at),
    KEY idx_scores_user_history (user_id, created_at),
    CONSTRAINT fk_game_scores_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
