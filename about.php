<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About SmartCycle</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="public-page">
<header class="public-header">
    <div class="public-container public-nav">
        <a class="public-brand" href="index.php">
            <img src="smartcycle2_logoF.png" alt="SmartCycle logo">
            <span>SmartCycle</span>
        </a>
        <nav>
            <a href="index.php">Home</a>
            <a class="active" href="about.php">About</a>
            <?php if ($isLoggedIn): ?>
                <a class="public-button" href="login.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="public-button" href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="public-section">
    <div class="public-container public-about">
        <h1>About SmartCycle</h1>
        <p>SmartCycle is a campus recycling management system created to encourage students and staff to recycle more often.</p>

        <h2>Our purpose</h2>
        <p>The system records recycling activities and helps the university understand how much material is being collected at each recycling hub.</p>

        <h2>How the system works</h2>
        <ul>
            <li>General users log their recycling activities.</li>
            <li>Verifiers review and approve submitted records.</li>
            <li>Coordinators manage campaigns and tutorials.</li>
            <li>Administrators manage users, hubs, categories, and analytics.</li>
        </ul>

        <a class="public-button" href="register.php">Create an account</a>
    </div>
</main>

<footer class="public-footer">
    <p>&copy; 2026 SmartCycle &middot; APU Sustainability Initiative</p>
</footer>
</body>
</html>
