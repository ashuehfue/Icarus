<?php
// ── db.php — Shared Database Connection ──────────────────────
// Include this file in any PHP page that needs DB access.
// Usage: require_once __DIR__ . '/db.php';

$host   = 'localhost';
$dbname = 'cozycraft';
$user   = 'root';
$pass   = '';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

$conn->set_charset('utf8');