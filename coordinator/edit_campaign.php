<?php
include 'auth_coordinator.php';
include '../includes/db.php';

$campaignId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'campaign_id', FILTER_VALIDATE_INT);
$error = '';

if (!$campaignId) {
    header('Location: manage_campaigns.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM campaign WHERE CampaignID = ?');
$stmt->execute([$campaignId]);
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$campaign) {
    header('Location: manage_campaigns.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $targetWeight = filter_var($_POST['target_weight'] ?? null, FILTER_VALIDATE_FLOAT);
    $status = $_POST['status'] ?? '';

    if ($title === '' || $description === '' || $startDate === '' || $endDate === '') {
        $error = 'Complete all campaign fields.';
    } elseif (strtotime($endDate) < strtotime($startDate)) {
        $error = 'The end date cannot be earlier than the start date.';
    } elseif ($targetWeight === false || $targetWeight <= 0) {
        $error = 'Target weight must be greater than zero.';
    } elseif (!in_array($status, ['draft', 'active', 'completed'], true)) {
        $error = 'Select a valid campaign status.';
    } else {
        $update = $conn->prepare('UPDATE campaign SET Title = ?, Description = ?, StartDate = ?, EndDate = ?, TargetWeight = ?, Status = ? WHERE CampaignID = ?');
        $update->execute([$title, $description, $startDate, $endDate, $targetWeight, $status, $campaignId]);
        header('Location: manage_campaigns.php');
        exit();
    }

    $campaign = array_merge($campaign, ['Title' => $title, 'Description' => $description, 'StartDate' => $startDate, 'EndDate' => $endDate, 'TargetWeight' => $targetWeight, 'Status' => $status]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Campaign - SmartCycle</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/coordinator.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main sc-edit-page sc-edit-campaign-page">
            <div class="sc-container">
                <div class="sc-page-header"><div><div class="sc-page-title">Edit Campaign</div><div class="sc-subtitle">Update campaign details and status.</div></div></div>
                <?php if ($error !== ''): ?><div class="sc-panel sc-form-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
                <div class="sc-form-card sc-edit-form-card">
                    <form method="POST" action="edit_campaign.php?id=<?php echo (int) $campaignId; ?>" id="sc-campaign-form">
                        <input type="hidden" name="campaign_id" value="<?php echo (int) $campaignId; ?>">
                        <div class="sc-form-group"><label for="title">Campaign Title</label><input id="title" type="text" name="title" value="<?php echo htmlspecialchars($campaign['Title']); ?>" required></div>
                        <div class="sc-form-group"><label for="description">Description / Rules</label><textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($campaign['Description']); ?></textarea></div>
                        <div class="sc-form-row">
                            <div class="sc-form-group"><label for="start_date">Start Date</label><input id="start_date" type="date" name="start_date" value="<?php echo htmlspecialchars($campaign['StartDate']); ?>" required></div>
                            <div class="sc-form-group"><label for="end_date">End Date</label><input id="end_date" type="date" name="end_date" value="<?php echo htmlspecialchars($campaign['EndDate']); ?>" required></div>
                            <div class="sc-form-group"><label for="target_weight">Target Weight (kg)</label><input id="target_weight" type="number" min="0.01" step="0.01" name="target_weight" value="<?php echo htmlspecialchars((string) $campaign['TargetWeight']); ?>" required></div>
                        </div>
                        <div class="sc-form-group"><label for="status">Status</label><select id="status" name="status"><option value="draft" <?php echo $campaign['Status'] === 'draft' ? 'selected' : ''; ?>>Draft</option><option value="active" <?php echo $campaign['Status'] === 'active' ? 'selected' : ''; ?>>Active</option><option value="completed" <?php echo $campaign['Status'] === 'completed' ? 'selected' : ''; ?>>Completed</option></select></div>
                        <div class="sc-edit-actions"><button type="submit" class="sc-btn sc-btn-primary">Save Changes</button><a href="manage_campaigns.php" class="sc-btn sc-btn-danger">Cancel</a></div>
                    </form>
                </div>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
<script src="../js/coordinator.js"></script>
</body>
</html>
