<?php
session_start();
include "includes/db.php";
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = "general_user";

    $stmt = $conn->prepare("SELECT * FROM user WHERE Email = ?");
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        $error = "Email already exists.";
    } 
    else {
        $stmt = $conn->prepare("INSERT INTO user (Name, Email, Password, Role) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $hashedPassword, $role])) {
            $success = "Account created successfully! You can now login.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle - Register</title>
    <link rel="stylesheet" href="css/style.css"/>
    <link rel="stylesheet" href="css/auth-modern.css"/>
</head>
<body>
    
    <main class="auth-container">
        <section class="auth-shell">
            <div class="auth-brand-panel">
                <a class="auth-brand" href="index.php">
                    <img src="smartcycle2_logoF.png" alt="SmartCycle logo">
                    <span>Smart<span>Cycle</span></span>
                </a>
                <div class="auth-brand-content">
                    <p class="auth-eyebrow">Join the movement</p>
                    <h1>Make every recycled item count.</h1>
                    <p>Log activities, earn recognition, and help build a more sustainable campus.</p>
                </div>
                <div class="auth-brand-decoration" aria-hidden="true"></div>
            </div>

            <div class="auth-card">
                <div class="auth-card-header">
                    <p class="auth-eyebrow">Get started</p>
                    <h2>Create your account</h2>
                    <p>Join SmartCycle as a campus participant.</p>
                </div>
            <?php if (!empty($error)): ?>
                <p class="auth-message error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <p class="auth-message success" role="status"><?php echo htmlspecialchars($success); ?></p>
            <?php endif; ?>
                <form method="POST" class="auth-form">
                    <div class="auth-field">
                        <label for="name">Full name</label>
                        <input id="name" type="text" name="name" placeholder="Your full name" maxlength="100" autocomplete="name" required>
                    </div>
                    <div class="auth-field">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                    </div>
                    <div class="auth-field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="At least 8 characters" minlength="8" autocomplete="new-password" required>
                    </div>
                    <button type="submit">Create account</button>
                </form>
                <p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p>
                <a class="auth-home-link" href="index.php">&larr; Back to home</a>
            </div>
        </section>
    </main>
    
</body>
</html>
