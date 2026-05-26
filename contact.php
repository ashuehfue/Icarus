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
    <title>Cozy Crafts – Contact Us</title>
    <link rel="stylesheet" href="css/contact.css">
    
</head>
<body>
    <header>
        <h1>Cozy Crafts – Contact Us</h1>
    </header>

    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <main>
        <div class="contact-info">
            <h3>📞 Contact Information</h3>
            <p><strong>Hotline:</strong> +63 912 345 6789</p>
            <p><strong>Phone:</strong> +63 2 123 4567</p>
            <p><strong>Email:</strong> <a href="mailto:hello@cozycrafts.com">hello@cozycrafts.com</a></p>

            <h3>📍 Shop Location</h3>
            <p><strong>Official Store:</strong> Cozy Crafts at La Mesa Ecopark</p>
            <p>Greater Lagro, Quezon City, Metro Manila</p>
            <p><strong>Open Hours:</strong> Tuesday–Sunday, 7:00 AM – 4:00 PM</p>

            <h3>🌐 Social Media & Platforms</h3>
            <div class="social-links">
                <p>
                    <a href="https://www.facebook.com/cozycrafts" target="_blank">Facebook</a> |
                    <a href="https://www.instagram.com/cozycraftsofficial" target="_blank">Instagram</a> |
                    <a href="https://www.pinterest.com/cozycrafts" target="_blank">Pinterest</a> |
                    <a href="https://twitter.com/cozycraftsph" target="_blank">X (Twitter)</a> |
                    <a href="https://www.tiktok.com/@cozycraftsph" target="_blank">TikTok</a> |
                    <a href="https://shopee.ph/cozycrafts" target="_blank">Shopee</a> |
                    <a href="https://www.youtube.com/@cozycraftsofficial" target="_blank">YouTube</a> |
                    <a href="https://www.linkedin.com/company/cozycrafts" target="_blank">LinkedIn</a>
                </p>
            </div>

            <p><strong>Message us anytime</strong> and we’ll get back to you within 24 hours!</p>
        </div>
    </main>

    <footer>
        <p>&copy; INF244 | Guevarra, Rica M. | Handmade Items Online Shop</p>
    </footer>
</body>
</html>