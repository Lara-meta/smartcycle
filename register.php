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
    <link rel="stylesheet" href="css/auth.css"/>
</head>
<body>
    
    <div class="auth-container">
        <div class="auth-card">
            <h1>SmartCycle</h1>
            <h2>Register</h2>
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php endif; ?>
            <form method="POST" >
                <div><input type="text" name="name" placeholder="Name" required></div><br>
                <div><input type="email" name="email" placeholder="Email" required></div><br>
                <div><input type="password" name="password" placeholder="Password" required></div><br>
                <div><button type="submit">Register</button></div>
            </form>
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
    
</body>
</html>