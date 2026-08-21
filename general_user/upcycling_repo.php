<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$levelFilter = $_GET['level'] ?? 'all';
$allowedLevels = ['all', 'easy', 'medium', 'hard'];
if (!in_array($levelFilter, $allowedLevels)) {
    $levelFilter = 'all';
}

$sql = "
    SELECT ut.TutorialID, ut.Title, ut.Description, ut.DifficultyLevel, ut.EstimatedTimeMinutes, u.Name AS AuthorName
    FROM upcycling_tutorial ut
    JOIN user u ON ut.UserID = u.UserID
    WHERE ut.Status = 'approved'
";
$params = [];

if ($levelFilter !== 'all') {
    $sql .= " AND ut.DifficultyLevel = ?";
    $params[] = $levelFilter;
}

$sql .= " ORDER BY ut.DateSubmitted DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$tutorials = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorials - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main tutorials-page">

    <div class="tutorials-header">
        <h1>Upcycling Tutorials</h1>
        <a href="submit_tutorial.php" class="btn">SUBMIT A TUTORIAL</a>
    </div>

    <div class="history-filters">
        <a href="?level=all" class="<?php echo $levelFilter === 'all' ? 'active' : ''; ?>">All</a>
        <a href="?level=easy" class="<?php echo $levelFilter === 'easy' ? 'active' : ''; ?>">Easy</a>
        <a href="?level=medium" class="<?php echo $levelFilter === 'medium' ? 'active' : ''; ?>">Medium</a>
        <a href="?level=hard" class="<?php echo $levelFilter === 'hard' ? 'active' : ''; ?>">Hard</a>
    </div>

    <div class="tutorials-grid">
        <?php if (count($tutorials) === 0): ?>
            <p>No tutorials found for this filter.</p>
        <?php else: ?>
            <?php foreach ($tutorials as $t): ?>
                <a href="tutorial_detail.php?id=<?php echo $t['TutorialID']; ?>" class="card tutorial-card">
                    <span class="status-badge status-<?php echo htmlspecialchars($t['DifficultyLevel']); ?>">
                        <?php echo htmlspecialchars(ucfirst($t['DifficultyLevel'])); ?>
                    </span>
                    <h2><?php echo htmlspecialchars($t['Title']); ?></h2>
                    <p class="tutorial-excerpt">
                        <?php echo htmlspecialchars(mb_strimwidth($t['Description'], 0, 100, '...')); ?>
                    </p>
                    <div class="tutorial-meta">
                        <span>By <?php echo htmlspecialchars($t['AuthorName']); ?></span>
                        <span><?php echo (int) $t['EstimatedTimeMinutes']; ?> min</span>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>

<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
