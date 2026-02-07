<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>For Muganthi ❤️</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Great+Vibes&family=Montserrat:wght@300;500&display=swap');

        :root {
            --primary: #ff0055;
            --gold: #ffd700;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --text: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #050505;
            color: var(--text);
            font-family: 'Montserrat', sans-serif;
            overflow: hidden;
            height: 100vh;
            width: 100vw;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- BACKGROUND CANVAS --- */
        #starfield {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* --- UI LAYERS --- */
        .layer {
            position: absolute;
            z-index: 10;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            transition: opacity 1s ease, transform 1s ease;
            pointer-events: none; /* Let clicks pass through initially */
        }

        .active-layer {
            opacity: 1;
            pointer-events: all;
        }

        .hidden-layer {
            opacity: 0;
            transform: scale(1.1);
            pointer-events: none;
        }

        /* --- SCENE 1: INTRO --- */
        .intro-container {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            max-width: 90%;
            box-shadow: 0 0 30px rgba(255, 0, 85, 0.2);
        }

        .cinematic-text {
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            letter-spacing: 2px;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeIn 2s forwards;
        }

        .name-glow {
            font-family: 'Great Vibes', cursive;
            font-size: 4rem;
            color: var(--primary);
            text-shadow: 0 0 10px var(--primary), 0 0 20px var(--primary);
            margin: 10px 0;
            display: block;
            opacity: 0;
            animation: fadeIn 2s forwards 1s; /* Delay */
        }

        .sender {
            font-size: 0.9rem;
            color: #aaa;
            margin-top: 10px;
            opacity: 0;
            animation: fadeIn 2s forwards 2s;
        }

        .start-btn {
            margin-top: 30px;
            background: linear-gradient(45deg, var(--primary), #ff5e62);
            border: none;
            padding: 15px 40px;
            color: white;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 0 20px rgba(255, 0, 85, 0.4);
            transition: transform 0.2s, box-shadow 0.2s;
            opacity: 0;
            animation: fadeIn 1s forwards 3s;
        }

        .start-btn:active { transform: scale(0.95); }

        /* --- SCENE 2: GAME --- */
        .game-ui {
            position: absolute;
            top: 20px;
            width: 100%;
            text-align: center;
        }

        .mission-text {
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        .progress-ring {
            width: 100px;
            height: 4px;
            background: #333;
            margin: 10px auto;
            border-radius: 2px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            width: 0%;
            background: var(--gold);
            box-shadow: 0 0 10px var(--gold);
            transition: width 0.3s ease-out;
        }

        /* --- SCENE 3: REVEAL (3D ROSE) --- */
        .rose-container {
            perspective: 1000px;
            width: 200px;
            height: 350px; /* Taller for stem */
            position: relative;
            margin-bottom: 20px;
        }

        .flower {
            position: relative;
            width: 100%;
            height: 200px;
            transform-style: preserve-3d;
            animation: rotateFlower 10s infinite linear;
        }

        .petal-3d {
            position: absolute;
            width: 60px;
            height: 80px;
            background: linear-gradient(to bottom, #ff0055, #a30036);
            border-radius: 50% 50% 0 50%;
            top: 50px;
            left: 70px;
            transform-origin: bottom center;
            box-shadow: 0 0 10px rgba(255,0,85,0.5);
            opacity: 0.9;
        }

        /* Petal positioning */
        .p1 { transform: rotateY(0deg) rotateX(30deg) translateZ(20px); }
        .p2 { transform: rotateY(72deg) rotateX(30deg) translateZ(20px); }
        .p3 { transform: rotateY(144deg) rotateX(30deg) translateZ(20px); }
        .p4 { transform: rotateY(216deg) rotateX(30deg) translateZ(20px); }
        .p5 { transform: rotateY(288deg) rotateX(30deg) translateZ(20px); }

        .p6 { transform: rotateY(36deg) rotateX(50deg) translateZ(35px) scale(1.1); opacity: 0.8; }
        .p7 { transform: rotateY(108deg) rotateX(50deg) translateZ(35px) scale(1.1); opacity: 0.8; }
        .p8 { transform: rotateY(180deg) rotateX(50deg) translateZ(35px) scale(1.1); opacity: 0.8; }
        .p9 { transform: rotateY(252deg) rotateX(50deg) translateZ(35px) scale(1.1); opacity: 0.8; }
        .p10 { transform: rotateY(324deg) rotateX(50deg) translateZ(35px) scale(1.1); opacity: 0.8; }

        .center-bud {
            position: absolute;
            width: 40px;
            height: 50px;
            background: #80002a;
            border-radius: 20px;
            top: 70px;
            left: 80px;
            transform: translateZ(10px);
        }

        /* Message Styling */
        .final-msg {
            font-family: 'Great Vibes', cursive;
            font-size: 3.5rem;
            color: var(--primary);
            text-shadow: 0 0 20px rgba(255,0,85,0.8);
            margin-bottom: 10px;
            animation: slideUp 1s forwards;
        }

        .quote {
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            max-width: 80%;
            line-height: 1.6;
            color: #ddd;
            margin: 0 auto;
        }

        /* --- ANIMATIONS --- */
        @keyframes fadeIn { to { opacity: 1; } }
        @keyframes rotateFlower {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* --- PARTICLES CANVAS FOR GAME --- */
        #gameCanvas {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 5;
            cursor: crosshair;
        }

    </style>
</head>
<body>

    <canvas id="starfield"></canvas>

    <div id="scene-intro" class="layer active-layer">
        <div class="intro-container">
            <div class="cinematic-text">Identity Verified</div>
            <span class="name-glow">Muganthi</span>
            <div class="cinematic-text" style="margin-top:20px; font-size: 1rem;">Encrypted Surprise from <br><strong style="color:var(--gold)">Poovarasan</strong></div>
            <button class="start-btn" onclick="startGame()">Decrypt Surprise</button>
        </div>
    </div>

    <div id="scene-game" class="layer hidden-layer">
        <div class="game-ui">
            <div class="mission-text">Catch 5 Golden Fireflies</div>
            <div class="progress-ring"><div class="progress-fill" id="progressFill"></div></div>
        </div>
        <canvas id="gameCanvas"></canvas>
    </div>

    <div id="scene-reveal" class="layer hidden-layer">
        <div class="rose-container">
            <div class="flower">
                <div class="center-bud"></div>
                <div class="petal-3d p1"></div>
                <div class="petal-3d p2"></div>
                <div class="petal-3d p3"></div>
                <div class="petal-3d p4"></div>
                <div class="petal-3d p5"></div>
                <div class="petal-3d p6"></div>
                <div class="petal-3d p7"></div>
                <div class="petal-3d p8"></div>
                <div class="petal-3d p9"></div>
                <div class="petal-3d p10"></div>
            </div>
        </div>
        <h1 class="final-msg">Happy Rose Day!</h1>
        <p class="quote">"In a universe full of stars, my eyes always search for you."<br><br>- Forever yours, Poovarasan</p>
    </div>

    <script>
        /* --- STATE MANAGEMENT --- */
        let gameState = 'intro'; // intro, game, reveal
        let score = 0;
        const maxScore = 5;

        // Transitions
        function startGame() {
            gameState = 'game';
            transition('scene-intro', 'scene-game');
            initGame();
        }

        function winGame() {
            gameState = 'reveal';
            // Explosion effect
            createExplosion();

            setTimeout(() => {
                transition('scene-game', 'scene-reveal');
            }, 1000);
        }

        function transition(hideId, showId) {
            document.getElementById(hideId).classList.remove('active-layer');
            document.getElementById(hideId).classList.add('hidden-layer');

            setTimeout(() => {
                document.getElementById(showId).classList.remove('hidden-layer');
                document.getElementById(showId).classList.add('active-layer');
            }, 500);
        }

        /* --- BACKGROUND STARFIELD --- */
        const starCanvas = document.getElementById('starfield');
        const sCtx = starCanvas.getContext('2d');
        let width, height;

        function resize() {
            width = starCanvas.width = window.innerWidth;
            height = starCanvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        const stars = Array.from({ length: 100 }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            size: Math.random() * 2,
            speed: Math.random() * 0.5 + 0.1
        }));

        function animateStars() {
            sCtx.clearRect(0, 0, width, height);
            sCtx.fillStyle = "white";
            stars.forEach(star => {
                sCtx.beginPath();
                sCtx.arc(star.x, star.y, star.size, 0, Math.PI * 2);
                sCtx.fill();
                star.y -= star.speed;
                if (star.y < 0) star.y = height;
            });
            requestAnimationFrame(animateStars);
        }
        animateStars();


        /* --- GAME LOGIC (FIREFLIES) --- */
        const gameCanvas = document.getElementById('gameCanvas');
        const gCtx = gameCanvas.getContext('2d');
        let fireflies = [];
        let animationId;

        function initGame() {
            gameCanvas.width = window.innerWidth;
            gameCanvas.height = window.innerHeight;

            // Spawn fireflies periodically
            setInterval(() => {
                if(gameState === 'game' && fireflies.length < 15) spawnFirefly();
            }, 500);

            animateGame();

            // Touch/Click interaction
            gameCanvas.addEventListener('mousedown', handleTap);
            gameCanvas.addEventListener('touchstart', (e) => {
                handleTap(e.touches[0]);
                e.preventDefault();
            }, {passive: false});
        }

        function spawnFirefly() {
            const isGolden = Math.random() > 0.6; // 40% chance of golden target
            fireflies.push({
                x: Math.random() * width,
                y: height + 20,
                radius: isGolden ? 15 : 8,
                color: isGolden ? '#ffd700' : '#ff0055', // Gold or Red
                speedY: Math.random() * 2 + 1,
                speedX: (Math.random() - 0.5) * 2,
                isTarget: isGolden,
                life: 100
            });
        }

        function animateGame() {
            if(gameState !== 'game') return;
            gCtx.clearRect(0, 0, width, height);

            for (let i = fireflies.length - 1; i >= 0; i--) {
                let f = fireflies[i];

                // Move
                f.y -= f.speedY;
                f.x += f.speedX + Math.sin(f.y * 0.05) * 2; // Wavy movement

                // Draw Glow
                const gradient = gCtx.createRadialGradient(f.x, f.y, 0, f.x, f.y, f.radius * 2);
                gradient.addColorStop(0, f.color);
                gradient.addColorStop(1, 'rgba(0,0,0,0)');
                gCtx.fillStyle = gradient;
                gCtx.beginPath();
                gCtx.arc(f.x, f.y, f.radius * 2, 0, Math.PI * 2);
                gCtx.fill();

                // Core
                gCtx.fillStyle = '#fff';
                gCtx.beginPath();
                gCtx.arc(f.x, f.y, f.radius * 0.3, 0, Math.PI * 2);
                gCtx.fill();

                // Remove off-screen
                if (f.y < -50) fireflies.splice(i, 1);
            }
            requestAnimationFrame(animateGame);
        }

        function handleTap(e) {
            if(gameState !== 'game') return;

            const rect = gameCanvas.getBoundingClientRect();
            const tapX = e.clientX - rect.left;
            const tapY = e.clientY - rect.top;

            for (let i = fireflies.length - 1; i >= 0; i--) {
                let f = fireflies[i];
                const dist = Math.hypot(tapX - f.x, tapY - f.y);

                // Hit detection (lenient)
                if (dist < f.radius * 3) {
                    if (f.isTarget) {
                        score++;
                        document.getElementById('progressFill').style.width = (score / maxScore * 100) + '%';

                        // Particle Burst
                        createBurst(f.x, f.y, f.color);

                        if (score >= maxScore) {
                            winGame();
                        }
                    }
                    fireflies.splice(i, 1);
                    break; // One per tap
                }
            }
        }

        function createBurst(x, y, color) {
            // Simple visual feedback burst (optional enhancement could go here)
            // For now, we rely on the removal of the dot and the progress bar
        }

        function createExplosion() {
            // A final white flash
            const flash = document.createElement('div');
            flash.style.position = 'absolute';
            flash.style.top = '0';
            flash.style.left = '0';
            flash.style.width = '100vw';
            flash.style.height = '100vh';
            flash.style.background = 'white';
            flash.style.zIndex = '100';
            flash.style.transition = 'opacity 1s';
            document.body.appendChild(flash);

            setTimeout(() => {
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 1000);
            }, 100);
        }

    </script>
</body>
</html>
