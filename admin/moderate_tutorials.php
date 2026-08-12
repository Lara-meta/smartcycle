<?php
$pageTitle = "Moderate Tutorials";

require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

function getDifficultyIcon($level) {
    $icons = [
        'easy'   => '🌱',
        'medium' => '🔧',
        'hard'   => '⚙️',
    ];
    return $icons[$level] ?? '📘';
}

$search   = $_GET['search'] ?? '';
$filterBy = $_GET['filter'] ?? 'All';
$sortBy   = $_GET['sort'] ?? 'newest';

$allowedFilters = ['All', 'Approved', 'Pending', 'Rejected'];
if (!in_array($filterBy, $allowedFilters, true)) {
    $filterBy = 'All';
}

$allowedSorts = ['newest', 'oldest'];
if (!in_array($sortBy, $allowedSorts, true)) {
    $sortBy = 'newest';
}

$sql = "SELECT t.*, u.Name AS SubmitterName
        FROM upcycling_tutorial t
        JOIN user u ON t.UserID = u.UserID
        WHERE 1=1";

if ($filterBy !== 'All') {
    $sql .= " AND t.Status = :status";
}
if ($search !== '') {
    $sql .= " AND (t.Title LIKE :search OR t.Description LIKE :search)";
}
$sql .= $sortBy === 'oldest' ? " ORDER BY t.DateSubmitted ASC" : " ORDER BY t.DateSubmitted DESC";

$stmt = $conn->prepare($sql);
if ($filterBy !== 'All') {
    $stmt->bindValue(':status', $filterBy, PDO::PARAM_STR);
}
if ($search !== '') {
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
}
$stmt->execute();
$tutorials = $stmt->fetchAll(PDO::FETCH_ASSOC);

$approvedTutorials = array_filter($tutorials, fn($t) => $t['Status'] === 'Approved');
$pendingTutorials  = array_filter($tutorials, fn($t) => $t['Status'] === 'Pending');
$rejectedTutorials = array_filter($tutorials, fn($t) => $t['Status'] === 'Rejected');

if (isset($_POST['action'])) {
    $tutorialId = $_POST['tutorial_id'] ?? null;

    if ($tutorialId !== null) {
        if ($_POST['action'] === 'approve') {
            $stmt2 = $conn->prepare("UPDATE upcycling_tutorial SET Status = 'Approved' WHERE TutorialID = :id");
            $stmt2->bindValue(':id', $tutorialId, PDO::PARAM_INT);
            $stmt2->execute();
        } elseif ($_POST['action'] === 'under_review') {
            $stmt2 = $conn->prepare("UPDATE upcycling_tutorial SET Status = 'Pending' WHERE TutorialID = :id");
            $stmt2->bindValue(':id', $tutorialId, PDO::PARAM_INT);
            $stmt2->execute();
        } elseif ($_POST['action'] === 'reject') {
            $stmt2 = $conn->prepare("UPDATE upcycling_tutorial SET Status = 'Rejected' WHERE TutorialID = :id");
            $stmt2->bindValue(':id', $tutorialId, PDO::PARAM_INT);
            $stmt2->execute();
        } elseif ($_POST['action'] === 'restore') {
            $stmt2 = $conn->prepare("UPDATE upcycling_tutorial SET Status = 'Pending' WHERE TutorialID = :id");
            $stmt2->bindValue(':id', $tutorialId, PDO::PARAM_INT);
            $stmt2->execute();
        }
    }

    header("Location: ../admin/moderate_tutorials.php");
    exit();
}

function renderTutorialCard($tutorial, $actionsHtml) {
    echo '<div class="sc-tutorial-card">';
    echo '<div class="sc-category-thumb sc-category-thumb-icon">' . getDifficultyIcon($tutorial['DifficultyLevel']) . '</div>';
    echo '<div class="sc-tutorial-info">';
    echo '<h3>' . htmlspecialchars($tutorial['Title']) . '</h3>';
    echo '<p>' . htmlspecialchars($tutorial['Description']) . '</p>';
    echo '<div class="sc-tutorial-submitter"><span class="sc-submitter-icon">👤</span>' . htmlspecialchars($tutorial['SubmitterName']) . '</div>';
    echo '</div>';
    echo '<div class="sc-tutorial-meta">';
    echo '<span class="sc-tutorial-date">Date: ' . date('n/j/Y', strtotime($tutorial['DateSubmitted'])) . '</span>';
    echo '<span class="sc-tutorial-difficulty sc-difficulty-' . strtolower($tutorial['DifficultyLevel']) . '">' . ucfirst($tutorial['DifficultyLevel']) . '</span>';
    echo '</div>';
    echo '<div class="sc-category-actions">' . $actionsHtml . '</div>';
    echo '</div>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="sc-layout">
        <?php include '../includes/sidebar.php'; ?>
        <div class="sc-content-wrapper">
            <?php include '../includes/header.php'; ?>
            <main class="sc-main">
                <h1>Moderate Tutorials</h1>

                <form method="GET" class="sc-search-bar" id="sc-tutorial-filters">
                    <select name="filter" onchange="this.form.submit()">
                        <option value="All" <?php echo $filterBy === 'All' ? 'selected' : ''; ?>>All</option>
                        <option value="Approved" <?php echo $filterBy === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="Pending" <?php echo $filterBy === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Rejected" <?php echo $filterBy === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest Submission</option>
                        <option value="oldest" <?php echo $sortBy === 'oldest' ? 'selected' : ''; ?>>Oldest Submission</option>
                    </select>
                    <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>

                <h2 class="sc-section-label">Approved Tutorials</h2>
                <div class="sc-tutorial-list">
                    <?php foreach ($approvedTutorials as $tutorial): ?>
                        <?php
                        $actions = '
                            <form method="POST" action="../admin/moderate_tutorials.php">
                                <input type="hidden" name="action" value="under_review">
                                <input type="hidden" name="tutorial_id" value="' . $tutorial['TutorialID'] . '">
                                <button type="submit" class="sc-btn-edit">Under Review</button>
                            </form>
                            <form method="POST" action="../admin/moderate_tutorials.php" onsubmit="return confirm(\'Reject this tutorial? It will be hidden from users but kept on record.\');">
                                <input type="hidden" name="action" value="reject">
                                <input type="hidden" name="tutorial_id" value="' . $tutorial['TutorialID'] . '">
                                <button type="submit" class="sc-btn-suspend">Reject</button>
                            </form>';
                        renderTutorialCard($tutorial, $actions);
                        ?>
                    <?php endforeach; ?>
                    <?php if (empty($approvedTutorials)): ?>
                        <p>No approved tutorials.</p>
                    <?php endif; ?>
                </div>

                <h2 class="sc-section-label">Pending</h2>
                <div class="sc-tutorial-list">
                    <?php foreach ($pendingTutorials as $tutorial): ?>
                        <?php
                        $actions = '
                            <form method="POST" action="../admin/moderate_tutorials.php">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="tutorial_id" value="' . $tutorial['TutorialID'] . '">
                                <button type="submit" class="sc-btn-activate">Approve</button>
                            </form>
                            <form method="POST" action="../admin/moderate_tutorials.php" onsubmit="return confirm(\'Reject this tutorial? It will be hidden from users but kept on record.\');">
                                <input type="hidden" name="action" value="reject">
                                <input type="hidden" name="tutorial_id" value="' . $tutorial['TutorialID'] . '">
                                <button type="submit" class="sc-btn-suspend">Reject</button>
                            </form>';
                        renderTutorialCard($tutorial, $actions);
                        ?>
                    <?php endforeach; ?>
                    <?php if (empty($pendingTutorials)): ?>
                        <p>No pending tutorials.</p>
                    <?php endif; ?>
                </div>

                <h2 class="sc-section-label">Rejected</h2>
                <div class="sc-tutorial-list">
                    <?php foreach ($rejectedTutorials as $tutorial): ?>
                        <?php
                        $actions = '
                            <form method="POST" action="../admin/moderate_tutorials.php">
                                <input type="hidden" name="action" value="restore">
                                <input type="hidden" name="tutorial_id" value="' . $tutorial['TutorialID'] . '">
                                <button type="submit" class="sc-btn-activate">Restore to Pending</button>
                            </form>';
                        renderTutorialCard($tutorial, $actions);
                        ?>
                    <?php endforeach; ?>
                    <?php if (empty($rejectedTutorials)): ?>
                        <p>No rejected tutorials.</p>
                    <?php endif; ?>
                </div>
            </main>
            <?php include '../includes/footer.php'; ?>
        </div>
    </div>
    <script src="../js/main.js"></script>
</body>
</html>