<?php
$pageTitle = 'Create Material Category';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = 'Category name is required.';
    } else {
        $checkStmt = $conn->prepare('SELECT COUNT(*) FROM material_category WHERE CategoryName = ?');
        $checkStmt->execute([$name]);

        if ((int) $checkStmt->fetchColumn() > 0) {
            $error = 'A category with that name already exists.';
        } else {
            $insertStmt = $conn->prepare(
                "INSERT INTO material_category (CategoryName, Description, Status) VALUES (?, ?, 'Active')"
            );
            $insertStmt->execute([$name, $description]);
            header('Location: material_categories.php');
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
        <main class="sc-main">
            <h1>Create Material Category</h1>
            <?php if ($error !== ''): ?>
                <div class="sc-profile-message sc-profile-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <section class="sc-profile-panel">
                <form method="POST" action="create_category.php">
                    <div class="sc-profile-field">
                        <label for="name">Category Name</label>
                        <input id="name" name="name" type="text" maxlength="100" required>
                    </div>
                    <div class="sc-profile-field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="5"></textarea>
                    </div>
                    <button class="sc-btn-save" type="submit">Create Category</button>
                    <a class="sc-btn-revert" href="material_categories.php">Cancel</a>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
