<?php
$pageTitle = 'My Profile';

require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$userId = (int) $_SESSION['user_id'];
$success = '';
$error = '';

$stmt = $conn->prepare(
    'SELECT UserID, Name, Email, Role, CreatedAt, Status
     FROM user
     WHERE UserID = :user_id'
);
$stmt->execute([':user_id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Enter a name and a valid email address.';
        } else {
            $emailStmt = $conn->prepare(
                'SELECT COUNT(*) FROM user
                 WHERE Email = :email AND UserID <> :user_id'
            );
            $emailStmt->execute([
                ':email' => $email,
                ':user_id' => $userId,
            ]);

            if ((int) $emailStmt->fetchColumn() > 0) {
                $error = 'That email address is already in use.';
            } else {
                $updateStmt = $conn->prepare(
                    'UPDATE user
                     SET Name = :name, Email = :email
                     WHERE UserID = :user_id'
                );
                $updateStmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':user_id' => $userId,
                ]);

                $_SESSION['name'] = $name;
                $user['Name'] = $name;
                $user['Email'] = $email;
                $success = 'Profile updated successfully.';
            }
        }
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $passwordStmt = $conn->prepare(
            'SELECT Password FROM user WHERE UserID = :user_id'
        );
        $passwordStmt->execute([':user_id' => $userId]);
        $passwordHash = $passwordStmt->fetchColumn();

        if (!$passwordHash || !password_verify($currentPassword, $passwordHash)) {
            $error = 'The current password is incorrect.';
        } elseif (strlen($newPassword) < 8) {
            $error = 'The new password must contain at least 8 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'The new passwords do not match.';
        } else {
            $updatePasswordStmt = $conn->prepare(
                'UPDATE user SET Password = :password WHERE UserID = :user_id'
            );
            $updatePasswordStmt->execute([
                ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
                ':user_id' => $userId,
            ]);
            $success = 'Password changed successfully.';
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
    <link rel="stylesheet" href="../css/verifier-activity.css?v=<?php echo filemtime(__DIR__ . '/../css/verifier-activity.css'); ?>">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>

        <main class="sc-main">
            <h1>My Profile</h1>

            <?php if ($success !== ''): ?>
                <div class="sc-profile-message sc-profile-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="sc-profile-message sc-profile-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="sc-profile-grid">
                <section class="sc-profile-panel">
                    <h2>Account Information</h2>
                    <form method="POST" action="verifier_profile_settings.php">
                        <input type="hidden" name="action" value="update_profile">

                        <div class="sc-profile-photo-section">
                            <div class="sc-profile-photo-placeholder">
                                <?php echo htmlspecialchars(strtoupper(substr($user['Name'], 0, 1))); ?>
                            </div>
                            <div>
                                <strong><?php echo htmlspecialchars($user['Name']); ?></strong>
                                
                            </div>
                        </div>

                        <div class="sc-profile-field">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" maxlength="100"
                                   value="<?php echo htmlspecialchars($user['Name']); ?>" required>
                        </div>

                        <div class="sc-profile-field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" maxlength="100"
                                   value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                        </div>

                        <div class="sc-profile-field">
                            <label>Role</label>
                            <input type="text"
                                   value="<?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $user['Role']))); ?>"
                                   disabled>
                        </div>

                        <button class="sc-btn-save" type="submit">Save Profile</button>
                    </form>
                </section>

                <section class="sc-profile-panel">
                    <h2>Change Password</h2>
                    <form method="POST" action="verifier_profile_settings.php">
                        <input type="hidden" name="action" value="change_password">

                        <div class="sc-profile-field">
                            <label for="current_password">Current Password</label>
                            <input id="current_password" name="current_password" type="password" required>
                        </div>

                        <div class="sc-profile-field">
                            <label for="new_password">New Password</label>
                            <input id="new_password" name="new_password" type="password" minlength="8" required>
                        </div>

                        <div class="sc-profile-field">
                            <label for="confirm_password">Confirm New Password</label>
                            <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>
                        </div>

                        <button class="sc-btn-save" type="submit">Change Password</button>
                    </form>
                </section>
            </div>

            <a class="sc-profile-logout" href="../logout.php">Logout</a>
        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</div>

<script src="../js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>"></script>
</body>
</html>
