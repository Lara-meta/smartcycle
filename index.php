<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle</title>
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
            <a class="active" href="index.php">Home</a>
            <a href="about.php">About</a>
            <?php if ($isLoggedIn): ?>
                <a class="public-button" href="login.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="public-button" href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <section class="public-hero">
        <div class="public-container public-hero-content">
            <div>
                <h1>Recycle smarter with SmartCycle</h1>
                <p>Record recycling activities, join campus campaigns, and keep track of your contribution to a greener campus.</p>
                <div class="public-actions">
                    <a class="public-button" href="register.php">Get started</a>
                    <a class="public-button public-button-outline" href="about.php">Learn more</a>
                </div>
            </div>
            <img src="smartcycle2_logoF.png" alt="SmartCycle recycling logo">
        </div>
    </section>

    <section class="public-section">
        <div class="public-container">
            <h2>What you can do</h2>
            <div class="public-card-grid">
                <article>
                    <h3>Log activities</h3>
                    <p>Submit the type and weight of materials you recycle.</p>
                </article>
                <article>
                    <h3>Join campaigns</h3>
                    <p>Participate in recycling campaigns organised around campus.</p>
                </article>
                <article>
                    <h3>View your progress</h3>
                    <p>Check your recycling history and see your total contribution.</p>
                </article>
            </div>
        </div>
    </section>
</main>

<footer class="public-footer">
    <p>&copy; 2026 SmartCycle &middot; APU Sustainability Initiative</p>
</footer>
</body>
</html>
