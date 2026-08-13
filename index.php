<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle &ndash; A Greener Campus Starts Here</title>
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
            <a class="is-active" href="index.php">Home</a>
            <a href="about.php">About</a>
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
    <section class="public-hero">
        <div class="public-container public-hero-grid">
            <div class="public-hero-copy">
                <p class="public-eyebrow">APU Sustainability Initiative</p>
                <h1>Turn everyday recycling into measurable campus impact.</h1>
                <p class="public-hero-text">
                    SmartCycle connects students, recycling hubs, and campus campaigns in one simple platform—making every recycled item visible and meaningful.
                </p>
                <div class="public-hero-actions">
                    <a class="public-btn public-btn-primary public-btn-large" href="register.php">Start recycling</a>
                    <a class="public-btn public-btn-secondary public-btn-large" href="about.php">Learn how it works</a>
                </div>
                <div class="public-hero-points">
                    <span>Track activities</span>
                    <span>Join campaigns</span>
                    <span>Measure impact</span>
                </div>
            </div>

            <div class="public-hero-visual" aria-label="SmartCycle recycling impact preview">
                <div class="public-impact-card public-impact-card-main">
                    <div class="public-impact-icon">&#9851;</div>
                    <p>Campus recycling</p>
                    <strong>Every action counts</strong>
                    <div class="public-progress"><span></span></div>
                    <small>Building a cleaner campus together</small>
                </div>
                <div class="public-impact-card public-impact-card-small public-card-top">
                    <strong>5</strong><span>material categories</span>
                </div>
                <div class="public-impact-card public-impact-card-small public-card-bottom">
                    <strong>3</strong><span>campus hubs</span>
                </div>
            </div>
        </div>
    </section>

    <section class="public-section">
        <div class="public-container">
            <div class="public-section-heading">
                <p class="public-eyebrow">One connected platform</p>
                <h2>Everything you need to recycle smarter</h2>
                <p>SmartCycle makes sustainable participation straightforward for everyone on campus.</p>
            </div>

            <div class="public-feature-grid">
                <article class="public-feature-card">
                    <span class="public-feature-number">01</span>
                    <div class="public-feature-icon">&#128230;</div>
                    <h3>Log recycling</h3>
                    <p>Record the material, weight, and recycling hub in a few quick steps.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-number">02</span>
                    <div class="public-feature-icon">&#9989;</div>
                    <h3>Get verified</h3>
                    <p>Campus verifiers review submissions to keep impact data accurate.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-number">03</span>
                    <div class="public-feature-icon">&#127919;</div>
                    <h3>Join campaigns</h3>
                    <p>Take part in campus challenges and work toward shared sustainability goals.</p>
                </article>
                <article class="public-feature-card">
                    <span class="public-feature-number">04</span>
                    <div class="public-feature-icon">&#128200;</div>
                    <h3>See the impact</h3>
                    <p>Follow recycling trends and understand how individual actions add up.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="public-cta-section">
        <div class="public-container public-cta">
            <div>
                <p class="public-eyebrow">Ready to make a difference?</p>
                <h2>Your next recycled item can be the start of something bigger.</h2>
            </div>
            <a class="public-btn public-btn-light public-btn-large" href="register.php">Create an account</a>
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
        <div><a href="about.php">About</a><a href="login.php">Sign in</a></div>
    </div>
</footer>
</body>
</html>
