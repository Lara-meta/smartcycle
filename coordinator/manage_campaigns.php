<?php
include 'auth_coordinator.php';
include '../includes/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['campaign_id']) && in_array($_POST['action'], ['complete', 'draft'], true)) {
    $campaignID = (int) $_POST['campaign_id'];
    $status = $_POST['action'] === 'complete' ? 'completed' : 'draft';

    $updateStmt = $conn->prepare("UPDATE campaign SET Status = ? WHERE CampaignID = ?");
    $updateStmt->execute([$status, $campaignID]);
    header("Location: manage_campaigns.php");
    exit();
}


$campaignQuery = "SELECT c.CampaignID, c.Title, c.StartDate, c.EndDate, c.TargetWeight, c.Status,
                         IFNULL(SUM(r.Weight), 0) AS CurrentWeight
                  FROM campaign c
                  LEFT JOIN campaign_participation cp ON c.CampaignID = cp.CampaignID
                  LEFT JOIN recycling_activity r ON cp.UserID = r.UserID
                       AND r.Status = 'verified'
                       AND r.DateLogged BETWEEN c.StartDate AND c.EndDate
                  GROUP BY c.CampaignID
                  ORDER BY c.StartDate DESC";
$campaigns = $conn->query($campaignQuery)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Campaigns - SmartCycle</title>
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
            <div class="sc-page-title">Manage Sustainability Campaigns</div>
            <div class="sc-subtitle">Track progress and manage the lifecycle of every campaign.</div>
        </div>
        <a href="create_campaign.php" class="sc-btn sc-btn-primary">+ Create New Campaign</a>
    </div>

    <div class="sc-table-container">
        <?php if (empty($campaigns)): ?>
            <div class="sc-empty-state">
                No campaigns yet. <a href="create_campaign.php">Create your first one</a>.
            </div>
        <?php else: ?>
        <table class="sc-table">
            <tr>
                <th>Title</th>
                <th>Duration</th>
                <th>Goal (kg)</th>
                <th>Progress</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($campaigns as $row): 
                $progressPercent = ($row['TargetWeight'] > 0) ? min(100, round(($row['CurrentWeight'] / $row['TargetWeight']) * 100, 1)) : 0;
            ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['Title']); ?></strong></td>
                    <td><?php echo date('d M Y', strtotime($row['StartDate'])); ?> to <?php echo date('d M Y', strtotime($row['EndDate'])); ?></td>
                    <td><?php echo number_format($row['TargetWeight'], 2); ?> kg</td>
                    <td class="sc-progress-cell">
                        <div class="sc-progress-bar-bg">
                            <div class="sc-progress-bar-fill" style="width: <?php echo $progressPercent; ?>%;"></div>
                        </div>
                        <div class="sc-progress-note">
                            <?php echo number_format($row['CurrentWeight'], 2); ?> / <?php echo number_format($row['TargetWeight'], 2); ?> kg (<?php echo $progressPercent; ?>%)
                        </div>
                    </td>
                    <td><span class="sc-badge sc-badge-<?php echo htmlspecialchars($row['Status']); ?>"><?php echo ucfirst($row['Status']); ?></span></td>
                    <td class="sc-campaign-actions">
                        <a href="edit_campaign.php?id=<?php echo (int) $row['CampaignID']; ?>" class="sc-btn sc-btn-secondary">Edit</a>
                        <a href="campaign_tracking.php?id=<?php echo $row['CampaignID']; ?>" class="sc-btn sc-btn-action">Track</a>
                        <?php if ($row['Status'] === 'active'): ?>
                            <form method="POST" action="manage_campaigns.php" class="sc-action-form" onsubmit="return confirm('Are you sure you want to mark this campaign as completed?');">
                                <input type="hidden" name="campaign_id" value="<?php echo (int) $row['CampaignID']; ?>">
                                <button type="submit" name="action" value="complete" class="sc-btn sc-btn-success">Complete</button>
                            </form>
                            <form method="POST" action="manage_campaigns.php" class="sc-action-form" onsubmit="return confirm('Move this campaign back to draft status?');">
                                <input type="hidden" name="campaign_id" value="<?php echo (int) $row['CampaignID']; ?>">
                                <button type="submit" name="action" value="draft" class="sc-btn sc-btn-danger">Move to Draft</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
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
