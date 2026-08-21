<?php
$pageTitle = 'Edit User';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$error = '';

if (!$userId) {
    header('Location: users.php');
    exit();
}

$stmt = $conn->prepare('SELECT UserID, Name, Email, Role, Status FROM user WHERE UserID = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: users.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $status = $_POST['status'] ?? '';
    $password = $_POST['password'] ?? '';
    $roles = ['general_user', 'verifier', 'coordinator', 'admin'];
    $statuses = ['Active', 'Suspended'];

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid name and email address.';
    } elseif (!in_array($role, $roles, true) || !in_array($status, $statuses, true)) {
        $error = 'Select a valid role and status.';
    } else {
        $emailStmt = $conn->prepare('SELECT UserID FROM user WHERE Email = ? AND UserID <> ?');
        $emailStmt->execute([$email, $userId]);
        if ($emailStmt->fetch()) {
            $error = 'That email address is already in use.';
        } else {
            if ($password !== '') {
                $update = $conn->prepare('UPDATE user SET Name = ?, Email = ?, Role = ?, Status = ?, Password = ? WHERE UserID = ?');
                $update->execute([$name, $email, $role, $status, password_hash($password, PASSWORD_DEFAULT), $userId]);
            } else {
                $update = $conn->prepare('UPDATE user SET Name = ?, Email = ?, Role = ?, Status = ? WHERE UserID = ?');
                $update->execute([$name, $email, $role, $status, $userId]);
            }
            header('Location: users.php');
            exit();
        }
    }

    $user = array_merge($user, ['Name' => $name, 'Email' => $email, 'Role' => $role, 'Status' => $status]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle – Edit User</title>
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
                <h1>Edit User</h1>
                <?php if ($error !== ''): ?><p class="sc-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
                <form method="POST" action="edit_user.php?id=<?php echo (int) $userId; ?>" class="sc-settings-form">
                    <input type="hidden" name="user_id" value="<?php echo (int) $userId; ?>">
                    <label>Name<input type="text" name="name" value="<?php echo htmlspecialchars($user['Name']); ?>" required></label>
                    <label>Email<input type="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required></label>
                    <label>Role<select name="role" required>
                        <?php foreach (['general_user' => 'General User', 'verifier' => 'Verifier', 'coordinator' => 'Coordinator', 'admin' => 'Admin'] as $value => $label): ?>
                            <option value="<?php echo $value; ?>" <?php echo $user['Role'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select></label>
                    <label>Status<select name="status" required>
                        <option value="Active" <?php echo $user['Status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Suspended" <?php echo $user['Status'] === 'Suspended' ? 'selected' : ''; ?>>Suspended</option>
                    </select></label>
                    <label>New Password<input type="password" name="password" minlength="8" placeholder="Leave blank to keep current password"></label>
                    <div class="sc-form-actions"><button class="sc-btn-save" type="submit">Save Changes</button><a class="sc-btn-revert" href="users.php">Cancel</a></div>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
