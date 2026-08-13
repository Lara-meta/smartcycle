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
<body>
<header class="public-header">
    <div class="public-nav public-container">
        <a class="public-brand" href="index.php">
            <img src="smartcycle2_logoF.png" alt="SmartCycle logo">
            <span>Smart<span>Cycle</span></span>
        </a>
        <nav aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a class="is-active" href="about.php">About</a>
        </nav>
        <div class="public-nav-actions">
            <?php if ($isLoggedIn): ?>
                <a class="public-btn public-btn-primary" href="login.php">Dashboard</a>
            <?php else: ?>
                <a class="public-login-link" href="login.php">Sign in</a>
                <a class="public-btn public-btn-primary" href="register.php">Join SmartCycle</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <section class="public-about-hero">
        <div class="public-container public-about-hero-content">
            <p class="public-eyebrow">About SmartCycle</p>
            <h1>A smarter way to build sustainable habits across campus.</h1>
            <p>SmartCycle turns recycling into a shared, transparent experience by connecting participants, verifiers, coordinators, and administrators.</p>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container public-story-grid">
            <div>
                <p class="public-eyebrow">Our purpose</p>
                <h2>Making environmental action visible</h2>
            </div>
            <div class="public-story-copy">
                <p>Recycling often feels like a small individual action. SmartCycle makes its collective value visible by recording verified activity across campus hubs and material categories.</p>
                <p>The platform helps the campus community understand participation, identify opportunities for improvement, and celebrate progress through reliable data.</p>
            </div>
        </div>
    </section>

    <section class="public-section public-section-soft">
        <div class="public-container">
            <div class="public-section-heading">
                <p class="public-eyebrow">How it works</p>
                <h2>Four roles, one shared mission</h2>
            </div>
            <div class="public-role-grid">
                <article>
                    <span>01</span>
                    <h3>Participants</h3>
                    <p>Log recycling, explore tutorials, join campaigns, and follow their contribution.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Verifiers</h3>
                    <p>Review submitted activities and maintain trustworthy recycling records.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Coordinators</h3>
                    <p>Create campaigns, curate educational content, and encourage participation.</p>
                </article>
                <article>
                    <span>04</span>
                    <h3>Administrators</h3>
                    <p>Manage users, hubs, categories, moderation, settings, and system analytics.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container public-values-grid">
            <div class="public-values-intro">
                <p class="public-eyebrow">What guides us</p>
                <h2>Designed around meaningful participation</h2>
                <p>A good sustainability platform should be useful, inclusive, and honest about its impact.</p>
            </div>
            <div class="public-values-list">
                <article>
                    <strong>Transparency</strong>
                    <p>Verified data creates a clearer picture of campus recycling.</p>
                </article>
                <article>
                    <strong>Accessibility</strong>
                    <p>Simple workflows make participation easy for the whole community.</p>
                </article>
                <article>
                    <strong>Collaboration</strong>
                    <p>Shared campaigns turn individual effort into collective progress.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="public-cta-section">
        <div class="public-container public-cta">
            <div>
                <p class="public-eyebrow">Be part of it</p>
                <h2>Help shape a cleaner, more sustainable campus.</h2>
            </div>
            <a class="public-btn public-btn-light public-btn-large" href="register.php">Join SmartCycle</a>
        </div>
    </section>
</main>

<footer class="public-footer">
    <div class="public-container public-footer-content">
        <a class="public-brand" href="index.php">
            <img src="smartcycle2_logoF.png" alt="">
            <span>Smart<span>Cycle</span></span>
        </a>
        <p>&copy; 2026 SmartCycle. APU Sustainability Initiative.</p>
        <div><a href="index.php">Home</a><a href="login.php">Sign in</a></div>
    </div>
</footer>
</body>
</html>
