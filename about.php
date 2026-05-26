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
    <title>Cozy Crafts – About</title>
    <link rel="stylesheet" href="css/about.css">    
</head>
<body>
    <header>
        <h1>Cozy Crafts – About</h1>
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
        <h2>About Our Store</h2>
        <p>We are <strong>Cozy Crafts</strong>, a small handmade shop based in Quezon City. Everything in our shop is lovingly crafted by hand and designed to bring warmth and comfort to your everyday life.</p>
        <p>Our story began as a passion project turning simple raw materials into cute, meaningful gifts. Today, we ship handmade items across the Philippines and hope to inspire more people to cherish handmade over mass‑produced objects.</p>
    </main>

    <footer>
        <p>&copy; INF244 | Guevarra, Rica M. | Handmade Items Online Shop</p>
    </footer>
</body>
</html>