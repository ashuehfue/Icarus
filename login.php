<?php
session_start();
require_once __DIR__ . '/db.php';

// Already logged in? Redirect
if (isset($_SESSION['username'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: products.php');
    } else {
        header('Location: home.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Query database for user (by username OR email)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_id'] = $user['id'];
            
            $stmt->close();
            $conn->close();
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header('Location: products.php');
            } else {
                header('Location: home.php');
            }
            exit();
        } else {
            $error = 'Incorrect password.';
        }
    } else {
        $error = 'No account found with that username or email.';
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Crafts – Login</title>
    <style>
        :root {
            --pink: #db72b0;
            --pink-light: #fce4f3;
            --pink-dark: #b5508e;
            --bg: #fdf0f8;
            --card: #fff;
            --line: #f0c0e0;
            --shadow: 0 4px 24px rgba(219,114,176,0.15);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--line);
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo h1 {
            font-size: 24px;
            color: var(--pink);
            font-weight: 800;
        }

        .logo p {
            font-size: 13px;
            color: #999;
            margin-top: 4px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        input:focus {
            outline: none;
            border-color: var(--pink);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--pink);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 10px;
        }

        .btn-login:hover {
            background: var(--pink-dark);
        }

        .btn-signup {
            width: 100%;
            padding: 13px;
            background: #fff;
            color: var(--pink);
            border: 2px solid var(--pink);
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            display: block;
            text-decoration: none;
        }

        .btn-signup:hover {
            background: var(--pink-light);
        }

        .error {
            background: #fff5f5;
            color: #c53030;
            border: 1px solid #feb2b2;
            border-radius: 8px;
            padding: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            text-align: center;
        }

        .divider {
            text-align: center;
            color: #ccc;
            font-size: 12px;
            margin: 12px 0;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: var(--line);
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #bbb;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h1>🌸 Cozy Crafts</h1>
        <p>Welcome back!</p>
    </div>

    <?php if ($error): ?>
        <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username or Email</label>
        <input type="text" name="username" placeholder="Enter your username or email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit" class="btn-login">🔐 Login</button>
    </form>

    <div class="divider">or</div>

    <!-- ✅ THIS LINK MUST POINT TO register.php -->
    <a href="register.php" class="btn-signup">📝 Create an Account</a>

    <div class="footer-note">
        Demo admin: <strong>admin</strong> / <strong>admin123</strong>
    </div>
</div>
</body>
</html>