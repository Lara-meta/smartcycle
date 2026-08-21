<?php
$pageTitle = 'Curate Tutorials';
require_once '../includes/session.php';
requireRole('coordinator');
require_once '../includes/db.php';

if (isset($_GET['action'], $_GET['id']) && in_array($_GET['action'], ['approve', 'reject'], true)) {
    $tutorialId = (int) $_GET['id'];
    $newStatus = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';
    $stmt = $conn->prepare('UPDATE upcycling_tutorial SET Status = ? WHERE TutorialID = ?');
    $stmt->execute([$newStatus, $tutorialId]);
    header('Location: curate_tutorials.php?preview=' . $tutorialId);
    exit();
}

$listQuery = "SELECT t.TutorialID, t.Title, t.Description, t.DifficultyLevel,
                     t.EstimatedTimeMinutes, t.Status, t.DateSubmitted,
                     u.Name AS Author,
                     (SELECT AVG(tc.Rating)
                      FROM tutorial_comment tc
                      WHERE tc.TutorialID = t.TutorialID) AS AvgRating
              FROM upcycling_tutorial t
              JOIN user u ON t.UserID = u.UserID
              ORDER BY t.Status ASC, t.DateSubmitted DESC";
$tutorials = $conn->query($listQuery)->fetchAll(PDO::FETCH_ASSOC);

$previewId = isset($_GET['preview']) ? (int) $_GET['preview'] : ($tutorials[0]['TutorialID'] ?? 0);
$selected = null;

foreach ($tutorials as $tutorial) {
    if ((int) $tutorial['TutorialID'] === $previewId) {
        $selected = $tutorial;
        break;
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
                        <div class="sc-page-title">Content Curation Panel</div>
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
                            <input type="text" id="sc-table-search" placeholder="Search tutorials..." class="sc-curate-search">
                            <div class="sc-curate-list-wrap">
                                <table class="sc-table">
                                    <tr>
                                        <th></th>
                                        <th>Title</th>
                                        <th>Rating</th>
                                    </tr>
                                    <?php foreach ($tutorials as $tutorial): ?>
                                        <tr class="<?php echo (int) $tutorial['TutorialID'] === $previewId ? 'sc-row-active' : ''; ?>">
                                            <td><span class="sc-tutorial-icon">📄</span></td>
                                            <td>
                                                <a href="curate_tutorials.php?preview=<?php echo (int) $tutorial['TutorialID']; ?>">
                                                    <?php echo htmlspecialchars($tutorial['Title']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo $tutorial['AvgRating'] !== null ? number_format($tutorial['AvgRating'], 1) : '—'; ?></td>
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
                                    <a href="curate_tutorials.php?action=approve&amp;id=<?php echo (int) $selected['TutorialID']; ?>"
                                       class="sc-btn sc-btn-primary sc-confirm-action sc-curate-action"
                                       data-confirm-msg="Approve and publish this tutorial?">
                                        Approve &amp; Publish
                                    </a>
                                    <a href="curate_tutorials.php?action=reject&amp;id=<?php echo (int) $selected['TutorialID']; ?>"
                                       class="sc-btn sc-btn-danger sc-confirm-action sc-curate-action"
                                       data-confirm-msg="Reject this tutorial submission?">
                                        Reject
                                    </a>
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
