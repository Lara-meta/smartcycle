<?php
$pageTitle = 'Create User';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$error = '';
$name = '';
$email = '';
$role = 'general_user';
$status = 'Active';
$allowedRoles = ['general_user', 'verifier', 'coordinator', 'admin'];
$allowedStatuses = ['Active', 'Suspended'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'general_user';
    $status = $_POST['status'] ?? 'Active';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid name and email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif (!in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatuses, true)) {
        $error = 'Select a valid role and status.';
    } else {
        $checkStmt = $conn->prepare('SELECT COUNT(*) FROM user WHERE Email = ?');
        $checkStmt->execute([$email]);

        if ((int) $checkStmt->fetchColumn() > 0) {
            $error = 'That email address is already registered.';
        } else {
            $insertStmt = $conn->prepare(
                'INSERT INTO user (Name, Email, Password, Role, CreatedAt, Status) VALUES (?, ?, ?, ?, NOW(), ?)'
            );
            $insertStmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role, $status]);
            header('Location: users.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle &ndash; <?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/adminn.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main sc-edit-page sc-edit-user-page">
            <section class="sc-settings-card">
                <h1>Create User</h1>
                <?php if ($error !== ''): ?>
                    <div class="sc-profile-message sc-profile-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" class="sc-settings-form">
                    <label for="name">Name
                        <input id="name" name="name" type="text" value="<?php echo htmlspecialchars($name); ?>" required>
                    </label>
                    <label for="email">Email
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </label>
                    <label for="password">Password
                        <input id="password" name="password" type="password" minlength="8" required>
                    </label>
                    <label for="role">Role
                        <select id="role" name="role" required>
                            <?php foreach ($allowedRoles as $roleOption): ?>
                                <option value="<?php echo $roleOption; ?>" <?php echo $role === $roleOption ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $roleOption)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label for="status">Status
                        <select id="status" name="status" required>
                            <?php foreach ($allowedStatuses as $statusOption): ?>
                                <option value="<?php echo $statusOption; ?>" <?php echo $status === $statusOption ? 'selected' : ''; ?>><?php echo $statusOption; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <div class="sc-form-actions">
                        <button class="sc-btn-save" type="submit">Create User</button>
                        <a class="sc-btn-revert" href="users.php">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
