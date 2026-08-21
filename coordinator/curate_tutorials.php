<?php
$pageTitle = 'Curate Tutorials';
require_once '../includes/session.php';
requireRole('coordinator');
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['tutorial_id']) && in_array($_POST['action'], ['approve', 'reject'], true)) {
    $tutorialId = (int) $_POST['tutorial_id'];
    $newStatus = $_POST['action'] === 'approve' ? 'Approved' : 'Rejected';
    $stmt = $conn->prepare("UPDATE upcycling_tutorial SET Status = ? WHERE TutorialID = ? AND Status = 'Pending'");
    $stmt->execute([$newStatus, $tutorialId]);
    $statusQuery = isset($_POST['status_filter']) ? '&status=' . urlencode($_POST['status_filter']) : '';
    header('Location: curate_tutorials.php?preview=' . $tutorialId . $statusQuery);
    exit();
}

$allowedFilters = ['all', 'Pending', 'Approved', 'Rejected'];
$statusFilter = $_GET['status'] ?? 'all';
if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = 'all';
}

$listQuery = "SELECT t.TutorialID, t.Title, t.Description, t.DifficultyLevel,
                     t.EstimatedTimeMinutes, t.Status, t.DateSubmitted,
                     u.Name AS Author,
                     (SELECT AVG(tc.Rating)
                      FROM tutorial_comment tc
                      WHERE tc.TutorialID = t.TutorialID) AS AvgRating
              FROM upcycling_tutorial t
              JOIN user u ON t.UserID = u.UserID";
if ($statusFilter !== 'all') {
    $listQuery .= ' WHERE t.Status = ?';
}
$listQuery .= ' ORDER BY t.Status ASC, t.DateSubmitted DESC';
$listStmt = $conn->prepare($listQuery);
$listStmt->execute($statusFilter === 'all' ? [] : [$statusFilter]);
$tutorials = $listStmt->fetchAll(PDO::FETCH_ASSOC);

$previewId = isset($_GET['preview']) ? (int) $_GET['preview'] : ($tutorials[0]['TutorialID'] ?? 0);
$selected = null;

foreach ($tutorials as $tutorial) {
    if ((int) $tutorial['TutorialID'] === $previewId) {
        $selected = $tutorial;
        break;
    }
}
if ($selected === null && !empty($tutorials)) {
    $selected = $tutorials[0];
    $previewId = (int) $selected['TutorialID'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle &ndash; <?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/coordinator.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main">
            <div class="sc-container">
                <div class="sc-page-header">
                    <div>
                        <div class="sc-page-title">Tutorial Review</div>
                        <div class="sc-subtitle">Review, approve, and reject submitted tutorials.</div>
                    </div>
                </div>

                <?php if (empty($tutorials)): ?>
                    <div class="sc-panel">
                        <p class="sc-subtitle">No tutorials have been submitted yet.</p>
                    </div>
                <?php else: ?>
                    <div class="sc-curate-layout">
                        <div class="sc-panel">
                            <div class="sc-panel-title">Submitted Tutorials</div>
                            <nav class="sc-curate-filters" aria-label="Tutorial status filters">
                                <?php foreach ($allowedFilters as $filter): ?>
                                    <a href="curate_tutorials.php?status=<?php echo urlencode($filter); ?>"
                                       class="<?php echo $statusFilter === $filter ? 'active' : ''; ?>">
                                        <?php echo $filter === 'all' ? 'All' : htmlspecialchars($filter); ?>
                                    </a>
                                <?php endforeach; ?>
                            </nav>
                            <input type="text" id="sc-table-search" placeholder="Search tutorials..." class="sc-curate-search">
                            <div class="sc-curate-list-wrap">
                                <table class="sc-table">
                                    <tr>
                                        <th></th>
                                        <th>Title</th>
                                        <th>Status</th>
                                    </tr>
                                    <?php foreach ($tutorials as $tutorial): ?>
                                        <tr class="<?php echo (int) $tutorial['TutorialID'] === $previewId ? 'sc-row-active' : ''; ?>">
                                            <td><span class="sc-tutorial-icon" aria-hidden="true">📄</span></td>
                                            <td>
                                                <a class="sc-tutorial-link" href="curate_tutorials.php?preview=<?php echo (int) $tutorial['TutorialID']; ?>&amp;status=<?php echo urlencode($statusFilter); ?>">
                                                    <?php echo htmlspecialchars($tutorial['Title']); ?>
                                                </a>
                                                <span class="sc-tutorial-rating"><?php echo $tutorial['AvgRating'] !== null ? number_format($tutorial['AvgRating'], 1) . ' / 5' : 'Not rated'; ?></span>
                                            </td>
                                            <td><span class="sc-badge sc-badge-<?php echo htmlspecialchars(strtolower($tutorial['Status'])); ?>"><?php echo htmlspecialchars($tutorial['Status']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        </div>

                        <div class="sc-panel">
                            <div class="sc-panel-title">Tutorial Preview</div>
                            <?php if ($selected): ?>
                                <div class="sc-preview-icon">📄</div>
                                <div class="sc-preview-field">
                                    <span class="sc-preview-label">Title:</span>
                                    <span><?php echo htmlspecialchars($selected['Title']); ?></span>
                                </div>
                                <div class="sc-preview-field">
                                    <span class="sc-preview-label">Author:</span>
                                    <span><?php echo htmlspecialchars($selected['Author']); ?></span>
                                </div>
                                <div class="sc-preview-field">
                                    <span class="sc-preview-label">Date Submitted:</span>
                                    <span><?php echo date('jS F Y', strtotime($selected['DateSubmitted'])); ?></span>
                                </div>
                                <div class="sc-preview-field">
                                    <span class="sc-preview-label">Difficulty:</span>
                                    <span><?php echo htmlspecialchars(ucfirst($selected['DifficultyLevel'])); ?></span>
                                </div>
                                <div class="sc-preview-field">
                                    <span class="sc-preview-label">Est. Time:</span>
                                    <span><?php echo (int) $selected['EstimatedTimeMinutes']; ?> mins</span>
                                </div>
                                <div class="sc-preview-field sc-preview-summary">
                                    <span class="sc-preview-label">Summary:</span>
                                    <p><?php echo nl2br(htmlspecialchars($selected['Description'])); ?></p>
                                </div>
                            <?php else: ?>
                                <p class="sc-subtitle">Select a tutorial to preview.</p>
                            <?php endif; ?>
                        </div>

                        <div class="sc-panel">
                            <div class="sc-panel-title">Moderation</div>
                            <?php if ($selected): ?>
                                <p class="sc-curate-status">
                                    Current status:
                                    <span class="sc-badge sc-badge-<?php echo htmlspecialchars(strtolower($selected['Status'])); ?>">
                                        <?php echo htmlspecialchars(ucfirst($selected['Status'])); ?>
                                    </span>
                                </p>
                                <?php if ($selected['Status'] === 'Pending'): ?>
                                    <form method="POST" action="curate_tutorials.php?preview=<?php echo (int) $selected['TutorialID']; ?>" onsubmit="return confirm('Approve and publish this tutorial?');">
                                        <input type="hidden" name="tutorial_id" value="<?php echo (int) $selected['TutorialID']; ?>">
                                        <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">
                                        <button type="submit" name="action" value="approve" class="sc-btn sc-btn-success sc-curate-action">Approve &amp; Publish</button>
                                    </form>
                                    <form method="POST" action="curate_tutorials.php?preview=<?php echo (int) $selected['TutorialID']; ?>" onsubmit="return confirm('Reject this tutorial submission?');">
                                        <input type="hidden" name="tutorial_id" value="<?php echo (int) $selected['TutorialID']; ?>">
                                        <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">
                                        <button type="submit" name="action" value="reject" class="sc-btn sc-btn-danger sc-curate-action">Reject</button>
                                    </form>
                                <?php else: ?>
                                    <p class="sc-subtitle">This tutorial has already been reviewed.</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
<script src="../js/coordinator.js"></script>
</body>
</html>
