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
            header("Location: ../smartcycle/verifier/verify_pending_queue.php");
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
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <main class="auth-container">
        <section class="auth-card">
            <a class="auth-logo" href="index.php">
                <img src="smartcycle2_logoF.png" alt="SmartCycle logo">
                <span>SmartCycle</span>
            </a>
            <h1>Login</h1>
            <p class="auth-intro">Enter your email and password to continue.</p>

            <?php if (!empty($error)): ?>
                <p class="auth-message error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" autocomplete="email" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>

                <button type="submit">Login</button>
            </form>

            <p class="auth-switch">No account? <a href="register.php">Register here</a></p>
            <a class="auth-back" href="index.php">Back to home</a>
        </section>
    </main>
</body>
</html>
