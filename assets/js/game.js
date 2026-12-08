(function () {
    'use strict';

    const levels = {
        easy: { pairs: 8, columns: 4 },
        medium: { pairs: 10, columns: 5 },
        hard: { pairs: 15, columns: 6 }
    };
    const symbols = ['🍓', '🚀', '🌙', '🦋', '🍉', '🎈', '🐸', '🌈', '🍩', '🪴', '🦊', '🎸', '🐳', '🍄', '⭐'];
    const welcomePanel = document.getElementById('welcome-panel');
    const gamePanel = document.getElementById('game-panel');
    const board = document.getElementById('game-board');
    const startButton = document.getElementById('start-button');
    const newGameButton = document.getElementById('new-game-button');
    const modal = document.getElementById('win-modal');
    const levelButtons = Array.from(document.querySelectorAll('.difficulty-button'));
    let level = 'easy';
    let firstCard = null;
    let lockBoard = false;
    let moves = 0;
    let matchedPairs = 0;
    let seconds = 0;
    let timerId = null;
    let gameStarted = false;
    let gameToken = null;

    function formatTime(value) {
        const minutes = Math.floor(value / 60).toString().padStart(2, '0');
        const remainingSeconds = (value % 60).toString().padStart(2, '0');
        return `${minutes}:${remainingSeconds}`;
    }

    function shuffle(items) {
        for (let index = items.length - 1; index > 0; index -= 1) {
            const swapIndex = Math.floor(Math.random() * (index + 1));
            [items[index], items[swapIndex]] = [items[swapIndex], items[index]];
        }
        return items;
    }

    function updateStats() {
        document.getElementById('timer').textContent = formatTime(seconds);
        document.getElementById('moves').textContent = String(moves);
        document.getElementById('pairs').textContent = `${matchedPairs} / ${levels[level].pairs}`;
    }

    function startTimer() {
        if (timerId !== null) return;
        timerId = window.setInterval(() => {
            seconds += 1;
            document.getElementById('timer').textContent = formatTime(seconds);
        }, 1000);
    }

    function stopTimer() {
        if (timerId !== null) {
            window.clearInterval(timerId);
            timerId = null;
        }
    }

    function makeCard(symbol, index) {
        const card = document.createElement('button');
        card.className = 'memory-card';
        card.type = 'button';
        card.dataset.symbol = symbol;
        card.setAttribute('aria-label', `Hidden card ${index + 1}`);
        card.innerHTML = `<span class="card-inner"><span class="card-face card-back" aria-hidden="true"><span>✦</span></span><span class="card-face card-front" aria-hidden="true">${symbol}</span></span>`;
        card.addEventListener('click', () => flipCard(card));
        return card;
    }

    function createBoard() {
        const cardSymbols = shuffle([...symbols.slice(0, levels[level].pairs), ...symbols.slice(0, levels[level].pairs)]);
        board.innerHTML = '';
        board.style.setProperty('--board-columns', String(levels[level].columns));
        board.classList.toggle('board-hard', level === 'hard');
        cardSymbols.forEach((symbol, index) => board.appendChild(makeCard(symbol, index)));
    }

    function resetGame() {
        stopTimer();
        firstCard = null;
        lockBoard = false;
        moves = 0;
        matchedPairs = 0;
        seconds = 0;
        gameStarted = false;
        gameToken = null;
        updateStats();
        createBoard();
        document.getElementById('save-message').textContent = '';
    }

    async function beginGame() {
        levelButtons.forEach((button) => {
            button.disabled = true;
        });
        startButton.disabled = true;
        newGameButton.disabled = true;
        try {
            const response = await fetch('start_game.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.MINDFlIP.csrfToken },
                body: JSON.stringify({ level })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Could not start the game.');
            resetGame();
            gameToken = result.game_token;
            gameStarted = true;
            newGameButton.innerHTML = '↻ <span>New game</span>';
            board.querySelector('.memory-card')?.focus();
            gamePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            window.alert(error.message);
        } finally {
            levelButtons.forEach((button) => { button.disabled = gameStarted; });
            startButton.disabled = false;
            newGameButton.disabled = false;
        }
    }

    function showGameSetup() {
        welcomePanel.hidden = true;
        gamePanel.hidden = false;
        resetGame();
        newGameButton.innerHTML = '<span>Start game</span>';
        gamePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        newGameButton.focus();
    }

    function flipCard(card) {
        if (!gameStarted || lockBoard || card === firstCard || card.classList.contains('matched')) return;
        startTimer();
        card.classList.add('flipped');
        card.setAttribute('aria-label', `Card ${card.dataset.symbol}`);

        if (!firstCard) {
            firstCard = card;
            return;
        }

        moves += 1;
        updateStats();
        if (firstCard.dataset.symbol === card.dataset.symbol) {
            firstCard.classList.add('matched');
            card.classList.add('matched');
            firstCard.disabled = true;
            card.disabled = true;
            firstCard = null;
            matchedPairs += 1;
            updateStats();
            if (matchedPairs === levels[level].pairs) finishGame();
            return;
        }

        lockBoard = true;
        const previousCard = firstCard;
        firstCard = null;
        window.setTimeout(() => {
            previousCard.classList.remove('flipped');
            card.classList.remove('flipped');
            previousCard.setAttribute('aria-label', 'Hidden card');
            card.setAttribute('aria-label', 'Hidden card');
            lockBoard = false;
        }, 850);
    }

    async function finishGame() {
        gameStarted = false;
        stopTimer();
        levelButtons.forEach((button) => { button.disabled = false; });
        const score = Math.max(100, Math.round(Math.max(1000 - moves * 12 - seconds * 4, 100) * ({ easy: 1, medium: 1.5, hard: 2 }[level])));
        document.getElementById('final-time').textContent = formatTime(seconds);
        document.getElementById('final-moves').textContent = String(moves);
        document.getElementById('final-score').textContent = String(score);
        modal.hidden = false;
        document.getElementById('close-win').focus();

        const saveMessage = document.getElementById('save-message');
        if (!window.MINDFlIP.isLoggedIn) {
            saveMessage.textContent = 'Guest rounds are not saved. Log in before your next game to keep a score.';
            return;
        }

        saveMessage.textContent = 'Saving your score…';
        try {
            const response = await fetch('save_score.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.MINDFlIP.csrfToken },
                body: JSON.stringify({ game_token: gameToken, level, moves, seconds })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Your score could not be saved.');
            saveMessage.textContent = `Score saved! You earned ${result.score} points.`;
        } catch (error) {
            saveMessage.textContent = error.message;
        }
    }

    function closeModal() {
        modal.hidden = true;
        newGameButton.focus();
    }

    levelButtons.forEach((button) => {
        button.addEventListener('click', () => {
            level = button.dataset.level;
            levelButtons.forEach((item) => {
                const selected = item === button;
                item.classList.toggle('selected', selected);
                item.setAttribute('aria-pressed', String(selected));
            });
            updateStats();
            createBoard();
        });
    });

    startButton.addEventListener('click', showGameSetup);
    newGameButton.addEventListener('click', beginGame);
    document.getElementById('play-again-button').addEventListener('click', () => {
        modal.hidden = true;
        resetGame();
        beginGame();
    });
    document.getElementById('close-win').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    createBoard();
    updateStats();
}());
