<?php
session_start();
include "includes/db.php";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['Password'])) {
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['name'] = $user['Name'];
        $_SESSION['email'] = $user['Email'];
        $_SESSION['role'] = $user['Role'];
        if ($user['Role'] === 'general_user') {
            header("Location: ../smartcycle/general_user/dashboard.php");
        } elseif ($user['Role'] === 'verifier') {
            header("Location: ../smartcycle/verifier/dashboard.php");
        } elseif ($user['Role'] === 'coordinator') {
            header("Location: ../smartcycle/coordinator/dashboard.php");
        } elseif ($user['Role'] === 'admin') {
            header("Location: ../smartcycle/admin/users.php");
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle - Login</title>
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
                    <p class="auth-eyebrow">Campus sustainability</p>
                    <h1>Small actions create a greener campus.</h1>
                    <p>Track recycling, join campaigns, and see your environmental impact grow.</p>
                </div>
                <div class="auth-brand-decoration" aria-hidden="true"></div>
            </div>

            <div class="auth-card">
                <div class="auth-card-header">
                    <p class="auth-eyebrow">Welcome back</p>
                    <h2>Sign in to SmartCycle</h2>
                    <p>Enter your account details to continue.</p>
                </div>
            <?php if (!empty($error)): ?>
                <p class="auth-message error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
                <form method="POST" class="auth-form">
                    <div class="auth-field">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
                    </div>
                    <div class="auth-field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                    </div>
                    <button type="submit">Sign in</button>
                </form>
                <p class="auth-switch">Don't have an account? <a href="register.php">Create one</a></p>
                <a class="auth-home-link" href="index.php">&larr; Back to home</a>
            </div>
        </section>
    </main>
    
</body>
</html>
