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
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <main class="auth-container">
        <section class="auth-card">
            <a class="auth-logo" href="index.php">
                <img src="smartcycle2_logoF.png" alt="SmartCycle logo">
                <span>SmartCycle</span>
            </a>
            <h1>Register</h1>
            <p class="auth-intro">Create a general user account.</p>

            <?php if (!empty($error)): ?>
                <p class="auth-message error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <p class="auth-message success" role="status"><?php echo htmlspecialchars($success); ?></p>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <label for="name">Full name</label>
                <input id="name" type="text" name="name" maxlength="100" autocomplete="name" required>

                <label for="email">Email</label>
                <input id="email" type="email" name="email" autocomplete="email" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>

                <button type="submit">Register</button>
            </form>

            <p class="auth-switch">Already registered? <a href="login.php">Login here</a></p>
            <a class="auth-back" href="index.php">Back to home</a>
        </section>
    </main>
</body>
</html>
