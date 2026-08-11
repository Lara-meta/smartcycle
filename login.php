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
            header("Location: general_user/dashboard.php");
        } elseif ($user['Role'] === 'verifier') {
            header("Location: verifier/dashboard.php");
        } elseif ($user['Role'] === 'coordinator') {
            header("Location: coordinator/dashboard.php");
        } elseif ($user['Role'] === 'admin') {
            header("Location: admin/dashboard.php");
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
    <link rel="stylesheet" href="css/auth.css"/>
</head>
<body>
    
    <div class="auth-container">
        <div class="auth-card">
            <h1>SmartCycle</h1>
            <h2>Login</h2>
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST" >
                <div><input type="email" name="email" placeholder="Email" required></div><br>
                <div><input type="password" name="password" placeholder="Password" required></div><br>
                <div><button type="submit">Login</button></div>
            </form>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
    
</body>
</html>