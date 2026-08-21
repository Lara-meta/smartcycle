<?php
$pageTitle = 'Edit Material Category';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$categoryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$error = '';

if (!$categoryId) {
    header('Location: material_categories.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM material_category WHERE CategoryID = ?');
$stmt->execute([$categoryId]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: material_categories.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';

    if ($name === '' || $description === '') {
        $error = 'Enter a category name and description.';
    } elseif (!in_array($status, ['Active', 'Archived'], true)) {
        $error = 'Select a valid status.';
    } else {
        $duplicate = $conn->prepare('SELECT CategoryID FROM material_category WHERE CategoryName = ? AND CategoryID <> ?');
        $duplicate->execute([$name, $categoryId]);
        if ($duplicate->fetch()) {
            $error = 'A category with that name already exists.';
        } else {
            $update = $conn->prepare('UPDATE material_category SET CategoryName = ?, Description = ?, Status = ? WHERE CategoryID = ?');
            $update->execute([$name, $description, $status, $categoryId]);
            header('Location: material_categories.php?filter=' . urlencode($status));
            exit();
        }
    }

    $category = array_merge($category, ['CategoryName' => $name, 'Description' => $description, 'Status' => $status]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle – Edit Material Category</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/adminn.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main sc-edit-page sc-edit-category-page">
            <section class="sc-settings-card">
                <h1>Edit Material Category</h1>
                <?php if ($error !== ''): ?><p class="sc-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
                <form method="POST" action="edit_category.php?id=<?php echo (int) $categoryId; ?>" class="sc-settings-form">
                    <input type="hidden" name="category_id" value="<?php echo (int) $categoryId; ?>">
                    <label>Category Name<input type="text" name="category_name" value="<?php echo htmlspecialchars($category['CategoryName']); ?>" required></label>
                    <label>Description<textarea name="description" rows="5" required><?php echo htmlspecialchars($category['Description']); ?></textarea></label>
                    <label>Status<select name="status"><option value="Active" <?php echo $category['Status'] === 'Active' ? 'selected' : ''; ?>>Active</option><option value="Archived" <?php echo $category['Status'] === 'Archived' ? 'selected' : ''; ?>>Archived</option></select></label>
                    <div class="sc-form-actions"><button class="sc-btn-save" type="submit">Save Changes</button><a class="sc-btn-revert" href="material_categories.php">Cancel</a></div>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
