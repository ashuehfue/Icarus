<?php
session_start();
$isAdmin   = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$isLoggedIn = isset($_SESSION['username']);
$username   = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/home.css">
    <title>Cozy Crafts - Handmade Delights</title>
</head>
<body>
    <header>
        <h1>Cozy Crafts - Handmade Delights ✨</h1>
        <div class="login-box" id="loginContainer">
            <?php if ($isLoggedIn): ?>
                <span class="user-info">
                    👤 <?= htmlspecialchars($username) ?>
                    <?php if ($isAdmin): ?>
                        <span style="background:#db72b0;color:#fff;font-size:11px;padding:1px 7px;border-radius:20px;margin-left:4px;">ADMIN</span>
                    <?php endif; ?>
                </span>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            <?php else: ?>
                <a href="#" onclick="showLoginModal()">🔐 Login</a>
                <a href="register.php">📝 Sign Up</a>
            <?php endif; ?>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li class="dropdown">
                <a href="products.php">Products ▼</a>
                <div class="dropdown-content">
                    <a href="products.php">Products</a>
                    <a href="#">Flower Bouquets</a>
                    <a href="#">Crocheted Items</a>
                </div>
            </li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="main-container">
        <!-- BESTSELLER LEFT -->
        <section class="hero featured-item">
            <img src="https://i.pinimg.com/736x/9d/8d/25/9d8d25632e3dc97e1fd785952319cbb5.jpg" alt="Featured: Handmade Flower Bouquet" loading="lazy">
            <h2>🌟 #1 BESTSELLER</h2>
            <div class="out-of-stock">🔥 OUT OF STOCK</div>
            <p><strong>Handmade Flower Bouquet</strong><br>Our most popular item!</p>
            <button class="preorder-btn" onclick="preOrderAlert()">📝 PRE-ORDER NOW</button>
        </section>

        <!-- DAILY DEAL RIGHT -->
        <section class="daily-deal-section">
            <div class="feature-card">
                <h3>🎁 Daily Deal</h3>
                <img src="https://i.pinimg.com/736x/2a/52/dc/2a52dc729e96c75878ba3a7f101dde71.jpg" alt="Daily Deal" style="width:100%; border-radius:10px;">
                <h4>Crocheted Coaster Set</h4>
                <p><strong>$6.99</strong> <span style="text-decoration:line-through; color:#999;">$12.99</span></p>
                <button class="grab-btn" onclick="goToProducts()">🛒 GRAB NOW!</button>
            </div>
        </section>
    </div>

    <!-- FEATURES GRID -->
    <div class="features-grid">
        <!-- CLICKER GAME -->
        <div class="feature-card clicker-game" onclick="playClicker()">
            <div id="clicker-score">0</div>
            <button id="clicker-btn">💖</button>
            <h3>Craft Points</h3>
            <div class="stats">
                <div class="stat-item">👆 <span id="clicks">0</span></div>
                <div class="stat-item">⭐ <span id="multiplier">1x</span></div>
            </div>
        </div>

        <!-- MUSIC PLAYER -->
        <div class="feature-card">
            <h3>🎵 Cozy Tunes</h3>
            <div class="music-player">
                <button class="music-btn" onclick="playSound('lofi')">🌸</button>
                <button class="music-btn" onclick="playSound('rain')">🌧️</button>
                <button class="music-btn" onclick="playSound('birds')">🐦</button>
                <p id="music-status">Click for sounds!</p>
            </div>
        </div>

        <!-- SHOP STATS -->
        <div class="feature-card">
            <h3>✨ Shop Stats</h3>
            <div class="stats">
                <div class="stat-item">🛒 1,247<br>sold</div>
                <div class="stat-item">⭐ 4.9<br>rating</div>
                <div class="stat-item">🌟 528<br>reviews</div>
            </div>
        </div>
    </div>

    <!-- MAP -->
    <div class="expanded-map">
        <h3>📍 Visit Our Store!</h3>
        <p><strong>Greater Lagro, Quezon City</strong><br>Tue–Sun, 7AM–4PM</p>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3863.949228661614!2d121.074306!3d14.71194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c9b5a0f1b3f5%3A0x4b0b0b0b0b0b0b0b!2sLa%20Mesa%20Ecopark%2C%20Quezon%20City!5e0!3m2!1sen!2sph!4v1713900000000!5m2!1sen!2sph" allowfullscreen="" loading="lazy"></iframe>
    </div>

    <footer>
        <p>&copy; INF244 | Guevarra, Rica M. | Handmade Items Online Shop ✨</p>
    </footer>

    <?php if (!$isLoggedIn): ?>
    <!-- Login Modal — only shown to guests -->
    <div id="loginModal" class="login-modal" style="display:none;">
        <div class="login-content">
            <span class="close-login" onclick="hideLoginModal()">&times;</span>
            <h2>🔐 Member Login</h2>
            <form id="loginForm" method="POST" action="login.php">
                <label>Username</label>
                <input type="text" name="username" id="loginEmail" placeholder="Enter username" required>

                <label>Password</label>
                <input type="password" name="password" id="loginPassword" placeholder="Enter password" required>

                <div class="checkbox-row">
                    <input type="checkbox" id="rememberMe">
                    <label for="rememberMe">Remember me</label>
                </div>

                <button type="submit" class="login-btn">Login</button>
                <p style="text-align:center;margin-top:10px;font-size:12px;color:#aaa;">
                    Default: <strong>admin</strong> / <strong>admin123</strong>
                </p>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // 🎮 CLICKER GAME
        let clickCount = 0;
        let multiplier = 1;

        function playClicker() {
            clickCount++;
            document.getElementById('clicks').textContent = clickCount;
            document.getElementById('clicker-score').textContent = clickCount * multiplier;
            createHeart();
            createSparkles();
            if (clickCount % 50 === 0) {
                multiplier++;
                document.getElementById('multiplier').textContent = multiplier + 'x';
            }
        }

        function createHeart() {
            const heart = document.createElement('div');
            heart.innerHTML = '💖';
            heart.className = 'heart';
            heart.style.left = Math.random() * 90 + '%';
            heart.style.top = '100%';
            document.body.appendChild(heart);
            setTimeout(() => heart.remove(), 1000);
        }

        function createSparkles() {
            const clickerBtn = document.getElementById('clicker-btn');
            const rect = clickerBtn.getBoundingClientRect();
            for (let i = 0; i < 5; i++) {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = (rect.left + Math.random() * rect.width) + 'px';
                sparkle.style.top  = (rect.top  + Math.random() * rect.height) + 'px';
                sparkle.style.animationDelay = Math.random() * 0.5 + 's';
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 1500);
            }
        }

        // 🎵 MUSIC PLAYER
        let audioContext;
        function playSound(type) {
            if (!audioContext) audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode   = audioContext.createGain();
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            if      (type === 'lofi')  { oscillator.frequency.value = 440; oscillator.type = 'sine'; }
            else if (type === 'rain')  { oscillator.frequency.value = 220; oscillator.type = 'triangle'; }
            else if (type === 'birds') { oscillator.frequency.value = 880; oscillator.type = 'square'; }
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 1);
            document.getElementById('music-status').textContent = `Playing ${type} sounds! 🎶`;
        }

        function goToProducts()  { window.location.href = 'products.php'; }

        function preOrderAlert() {
            alert('📝 Pre-order placed! We\'ll notify you when restocked!\n\nGo to Products page to see all items →');
            window.location.href = 'products.php';
        }

        // Login modal helpers
        function showLoginModal() { document.getElementById('loginModal').style.display = 'block'; }
        function hideLoginModal() { document.getElementById('loginModal').style.display = 'none'; }

        window.addEventListener('click', e => {
            if (e.target === document.getElementById('loginModal')) hideLoginModal();
        });

        // 🐾 MOUSE TRAIL
        document.addEventListener('mousemove', (e) => {
            if (Math.random() < 0.1) {
                const sparkle = document.createElement('div');
                sparkle.textContent = '✨';
                sparkle.style.cssText = `position:fixed;left:${e.clientX}px;top:${e.clientY}px;pointer-events:none;font-size:12px;z-index:9999;`;
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 500);
            }
        });

        // ── Wallpaper slideshow ───────────────────────────────────
        const wallpapers = [
            'https://i.pinimg.com/736x/df/92/41/df92419cbd099edd261fcf37688633bc.jpg',
            'https://i.pinimg.com/736x/a7/48/62/a7486203a0b11b00c56cb61787c9085b.jpg',
            'https://i.pinimg.com/1200x/ac/c1/49/acc149785c2532c30c06a2bdb0a2129a.jpg',
            'https://i.pinimg.com/736x/df/92/41/df92419cbd099edd261fcf37688633bc.jpg',
            'https://i.pinimg.com/736x/c4/3c/48/c43c487ac1c5a3fa2c0eccbb7e902b8e.jpg'
        ];
        let wallpaperIndex = 0;
        const bg = document.createElement('div');
        bg.style.cssText = `position:fixed;inset:0;z-index:-1;background-size:cover;background-position:center;background-repeat:no-repeat;transition:opacity 0.8s ease-in-out;`;
        document.body.appendChild(bg);
        function changeWallpaper() {
            wallpaperIndex = (wallpaperIndex + 1) % wallpapers.length;
            bg.style.opacity = '0';
            setTimeout(() => { bg.style.backgroundImage = `url('${wallpapers[wallpaperIndex]}')`; bg.style.opacity = '1'; }, 800);
        }
        bg.style.backgroundImage = `url('${wallpapers[0]}')`;
        bg.style.opacity = '1';
        setInterval(changeWallpaper, 3000);
    </script>
</body>
</html>
