<?php

require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$successMsg = '';
$errorMsg = '';
$activityId = filter_input(INPUT_GET, 'activity', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $activityId = filter_input(INPUT_POST, 'activity_id', FILTER_VALIDATE_INT);
    $weight = filter_input(INPUT_POST, 'est_weight', FILTER_VALIDATE_FLOAT);
    $notes = trim($_POST['notes'] ?? '');
    $approval = $_POST['approval_status'] ?? 'Pending';

    if (!$activityId || $weight === false || $weight <= 0) {
        $errorMsg = 'Select an activity and enter a valid weight.';
    } elseif ($action === 'confirm' && in_array($approval, ['Approve', 'Reject', 'Pending'], true)) {
        $status = [
            'Approve' => 'verified',
            'Reject' => 'rejected',
            'Pending' => 'pending',
        ][$approval];
        $verifiedBy = $status === 'pending' ? null : (int) $_SESSION['user_id'];
        $verifiedDate = $status === 'pending' ? null : date('Y-m-d');
        $updateStmt = $conn->prepare(
            'UPDATE recycling_activity
             SET Weight = ?, Description = ?, Status = ?, VerifiedBy = ?, VerifiedDate = ?
             WHERE ActivityID = ?'
        );
        $updateStmt->execute([$weight, $notes, $status, $verifiedBy, $verifiedDate, $activityId]);
        $successMsg = 'Verification updated successfully.';
    } elseif ($action === 'flag') {
        $updateStmt = $conn->prepare(
            "UPDATE recycling_activity
             SET Weight = ?, Description = ?, Status = 'rejected', VerifiedBy = ?, VerifiedDate = CURDATE()
             WHERE ActivityID = ?"
        );
        $updateStmt->execute([$weight, $notes, (int) $_SESSION['user_id'], $activityId]);
        $errorMsg = 'Activity rejected and flagged for review.';
    }
}

if (!$activityId) {
    $activityId = (int) $conn->query(
        "SELECT ActivityID FROM recycling_activity WHERE LOWER(Status) = 'pending' ORDER BY DateLogged, ActivityID LIMIT 1"
    )->fetchColumn();
}

$activityStmt = $conn->prepare(
    "SELECT
        ra.ActivityID,
        u.Name AS recycler_name,
        ra.Weight AS est_weight,
        CASE
            WHEN LOWER(ra.Status) = 'verified' THEN 'Approve'
            WHEN LOWER(ra.Status) = 'rejected' THEN 'Reject'
            ELSE 'Pending'
        END AS approval_status,
        COALESCE(ra.Description, '') AS notes
     FROM recycling_activity ra
     INNER JOIN user u ON u.UserID = ra.UserID
     WHERE ra.ActivityID = ?"
);
$activityStmt->execute([$activityId]);
$verificationData = $activityStmt->fetch(PDO::FETCH_ASSOC);

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifier Settings</title>
    
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/verifier-activity.css?v=<?php echo filemtime(__DIR__ . '/../css/verifier-activity.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="sc-layout">

    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">

        <?php include '../includes/header.php'; ?>

        <div class="sc-main app-frame verifier-page">

            <div class="app-body">
                <main class="verification-dashboard">
                    <?php if (!$verificationData): ?>
                        <section class="verification-form-panel">
                            <div class="alert-success">No recycling activity is available for verification.</div>
                        </section>
                    <?php else: ?>

                    <aside class="left-info-panel">
                        <div class="panel-card">
                            <div class="panel-label">Target Recycler</div>
                            <div class="panel-value"><?= h($verificationData['recycler_name']) ?></div>
                        </div>
                        <div class="panel-card">
                            <div class="panel-label">Current Status</div>
                            <div class="panel-value verifier-style-19">
                                <i class="fa-solid fa-clock-rotate-left"></i> <?= h($verificationData['approval_status']) ?>
                            </div>
                        </div>
                    </aside>

                    <section class="verification-form-panel">

                        <?php if ($successMsg): ?>
                            <div class="alert-success">
                                <i class="fa-solid fa-circle-check"></i> <?= h($successMsg) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($errorMsg): ?>
                            <div class="alert-danger">
                                <i class="fa-solid fa-triangle-exclamation"></i> <?= h($errorMsg) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="verifier_settings.php">
                            <input type="hidden" name="activity_id" value="<?= h($verificationData['ActivityID']) ?>">
                            
                            <div class="form-group">
                                <label for="recyclerName">
                                    <i class="fa-regular fa-user"></i> Recycler Name
                                </label>
                                <input type="text" id="recyclerName" class="sc-input" value="<?= h($verificationData['recycler_name']) ?>" disabled>
                            </div>

                            <div class="form-row-2col verifier-style-20">
                                <div class="form-group">
                                    <label for="estWeight">
                                        <i class="fa-solid fa-weight-hanging"></i> Est. Weight (kg)
                                    </label>
                                    <input type="number" step="0.1" id="estWeight" name="est_weight" class="sc-input" placeholder="Scaled Weight (kg)" value="<?= h($verificationData['est_weight']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="approvalStatus">
                                        <i class="fa-solid fa-clipboard-check"></i> Approval Status
                                    </label>
                                    <select id="approvalStatus" name="approval_status" class="sc-select">
                                        <option value="Approve" <?= $verificationData['approval_status'] === 'Approve' ? 'selected' : '' ?>>Approve</option>
                                        <option value="Reject" <?= $verificationData['approval_status'] === 'Reject' ? 'selected' : '' ?>>Reject</option>
                                        <option value="Pending" <?= $verificationData['approval_status'] === 'Pending' ? 'selected' : '' ?>>Pending Review</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group verifier-style-20">
                                <label for="notesText">
                                    <i class="fa-regular fa-note-sticky"></i> Verification Notes
                                </label>
                                <textarea id="notesText" name="notes" class="sc-textarea" placeholder="Activity description or verification remarks..."><?= h($verificationData['notes']) ?></textarea>
                            </div>

                            <div class="action-buttons">
                                <button type="submit" name="action" value="confirm" class="btn-confirm">
                                    <i class="fa-solid fa-check"></i> Confirm Verification
                                </button>
                                <button type="submit" name="action" value="flag" class="btn-flag">
                                    <i class="fa-solid fa-flag"></i> Flag Issue
                                </button>
                            </div>

                        </form>

                    </section>
                    <?php endif; ?>

                </main>
            </div>
        </div>

        <?php include '../includes/footer.php'; ?>

    </div>
</div>

<script src="../js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>"></script>
<script src="../js/verifier.js?v=<?php echo filemtime(__DIR__ . '/../js/verifier.js'); ?>"></script>

</body>
</html>
