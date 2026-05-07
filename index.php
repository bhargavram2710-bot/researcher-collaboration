<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BridgeResearch | Cross-Border Collaboration Hub</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f7fc; }
        header { background: #003366; color: white; padding: 20px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; }
        .hero { padding: 50px; text-align: center; background: #e6f0fa; }
        .btn { background: #ff6600; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        footer { text-align: center; padding: 15px; background: #003366; color: white; margin-top: 30px; }
    </style>
</head>
<body>
<header>
    <h1>🌍 BridgeResearch</h1>
    <nav>
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="research.php">Research</a>
            <a href="awareness.php">Awareness</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php">Logout (<?php echo $_SESSION['fullname']; ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<div class="hero">
    <h2>Limited cross-border research collaboration delays global innovation & progress.</h2>
    <p>Join us to break barriers, share knowledge, and accelerate discoveries worldwide.</p>
    <a href="register.php" class="btn">Get Started</a>
</div>
<footer>
    <p>&copy; 2025 BridgeResearch | Advancing global collaboration</p>
</footer>
</body>
</html>