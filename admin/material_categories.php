<?php 
    $pageTitle = "Material Categories";

    require_once '../includes/session.php';
    requireRole('admin');
    require_once '../includes/db.php';

    $search   = $_GET['search'] ?? '';
    $filterBy = $_GET['filter'] ?? 'Active';

    $allowedFilters = ['Active', 'Archived'];
    if (!in_array($filterBy, $allowedFilters, true)) {
        $filterBy = 'Active';
    }

    $sql = "SELECT * FROM material_category WHERE Status = :status";
    if ($search !== '') {
        $sql .= " AND (CategoryName LIKE :search OR Description LIKE :search)";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':status', $filterBy, PDO::PARAM_STR);
    if ($search !== '') {
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    }
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['action']) && $_POST['action'] === 'archive') {
        $categoryId = $_POST['category_id'] ?? null;
        if ($categoryId !== null) {
            $archiveStmt = $conn->prepare("UPDATE material_category SET Status = 'Archived' WHERE CategoryID = :id");
            $archiveStmt->bindValue(':id', $categoryId, PDO::PARAM_INT);
            $archiveStmt->execute();
        }
        header("Location: /RWDD2503/smartcycle/admin/material_categories.php");
        exit();
    }

    if (isset($_POST['action']) && $_POST['action'] === 'restore') {
        $categoryId = $_POST['category_id'] ?? null;
        if ($categoryId !== null) {
            $restoreStmt = $conn->prepare("UPDATE material_category SET Status = 'Active' WHERE CategoryID = :id");
            $restoreStmt->bindValue(':id', $categoryId, PDO::PARAM_INT);
            $restoreStmt->execute();
        }
        header("Location: /RWDD2503/smartcycle/admin/material_categories.php");
        exit();
    }

    
    function getCategoryIcon($name) {
        $icons = [
            'Plastic'   => '♻️',
            'Aluminium' => '🥫',
            'Paper'     => '📄',
            'Glass'     => '🍾',
            'E-waste'   => '🔌',
        ];
        return $icons[$name] ?? '📦'; // fallback for any future category
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/admin.css"/>
</head>
<body>
    <div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main">
            <h1>Content Moderation Queue</h1>
            <form method="GET" class="sc-search-bar">
            <select name="filter">
                <option value="Active" <?php echo $filterBy === 'Active' ? 'selected' : ''; ?>>Active</option>
                <option value="Archived" <?php echo $filterBy === 'Archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="sc-category-list">
            <?php foreach ($categories as $category): ?>
                <div class="sc-category-card">
                    <div class="sc-category-thumb">
                        <div class="sc-category-thumb sc-category-thumb-icon">
                            <?php echo getCategoryIcon($category['CategoryName']); ?>
                        </div>
                    </div>
                    <div class="sc-category-info">
                        <h3><?php echo htmlspecialchars($category['CategoryName']); ?></h3>
                        <p><?php echo htmlspecialchars($category['Description']); ?></p>
                    </div>
                    <div class="sc-category-actions">
                        <a class="sc-btn-edit" href="/RWDD2503/smartcycle/admin/edit_category.php?id=<?php echo $category['CategoryID']; ?>">Edit</a>
                            <?php if ($category['Status'] === 'Active'): ?>
                                <form method="POST" action="/RWDD2503/smartcycle/admin/material_categories.php" onsubmit="return confirm('Archive this category? It will no longer appear in the active list.');">
                                    <input type="hidden" name="action" value="archive">
                                    <input type="hidden" name="category_id" value="<?php echo $category['CategoryID']; ?>">
                                    <button type="submit" class="sc-btn-suspend">Archive</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="/RWDD2503/smartcycle/admin/material_categories.php">
                                    <input type="hidden" name="action" value="restore">
                                    <input type="hidden" name="category_id" value="<?php echo $category['CategoryID']; ?>">
                                    <button type="submit" class="sc-btn-activate">Restore</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
                <p>No categories found.</p>
            <?php endif; ?>
        </div>
            <div class="sc-create-btn-wrapper">
                <a class="sc-btn-create" href="/RWDD2503/smartcycle/admin/create_category.php">Create a new category</a>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>