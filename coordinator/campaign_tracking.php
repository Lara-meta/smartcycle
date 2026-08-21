<?php
include 'auth_coordinator.php';
include '../includes/db.php';

$campaignID = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM campaign WHERE CampaignID = ?");
$stmt->execute([$campaignID]);
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$campaign) {
    header("Location: manage_campaigns.php");
    exit();
}


$progressStmt = $conn->prepare("SELECT IFNULL(SUM(r.Weight), 0) AS current_weight
                                FROM campaign_participation cp
                                LEFT JOIN recycling_activity r ON cp.UserID = r.UserID
                                     AND r.Status = 'verified'
                                     AND r.DateLogged BETWEEN ? AND ?
                                WHERE cp.CampaignID = ?");
$progressStmt->execute([$campaign['StartDate'], $campaign['EndDate'], $campaignID]);
$currentWeight = $progressStmt->fetch(PDO::FETCH_ASSOC)['current_weight'] ?? 0;
$progressPercent = ($campaign['TargetWeight'] > 0) ? min(100, round(($currentWeight / $campaign['TargetWeight']) * 100, 1)) : 0;


$leaderboardStmt = $conn->prepare("SELECT u.Name, SUM(r.Weight) AS total_recycled
                                   FROM campaign_participation cp
                                   JOIN user u ON cp.UserID = u.UserID
                                   JOIN recycling_activity r ON cp.UserID = r.UserID
                                        AND r.Status = 'verified'
                                        AND r.DateLogged BETWEEN ? AND ?
                                   WHERE cp.CampaignID = ?
                                   GROUP BY cp.UserID
                                   ORDER BY total_recycled DESC
                                   LIMIT 5");
$leaderboardStmt->execute([$campaign['StartDate'], $campaign['EndDate'], $campaignID]);
$leaderboard = $leaderboardStmt->fetchAll(PDO::FETCH_ASSOC);


$logStmt = $conn->prepare("SELECT u.Name, m.CategoryName, r.Weight, r.Status, r.DateLogged
                           FROM campaign_participation cp
                           JOIN recycling_activity r ON cp.UserID = r.UserID
                           JOIN user u ON r.UserID = u.UserID
                           JOIN material_category m ON r.CategoryID = m.CategoryID
                           WHERE cp.CampaignID = ?
                             AND r.DateLogged BETWEEN ? AND ?
                           ORDER BY r.DateLogged DESC
                           LIMIT 10");
$logStmt->execute([$campaignID, $campaign['StartDate'], $campaign['EndDate']]);
$dropOffLog = $logStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($campaign['Title']); ?> - Tracking - SmartCycle</title>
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
            <div class="sc-page-title"><?php echo htmlspecialchars($campaign['Title']); ?> — Tracking</div>
            <div class="sc-subtitle"><a href="manage_campaigns.php">← Back to Manage Campaigns</a></div>
        </div>
    </div>

    <div class="sc-tracking-stats">
        <div class="sc-tracking-stat">
            <span class="sc-tracking-stat-label">Target Weight</span>
            <span class="sc-tracking-stat-value"><?php echo number_format($campaign['TargetWeight'], 1); ?> kg</span>
        </div>
        <div class="sc-tracking-stat">
            <span class="sc-tracking-stat-label">Current Weight</span>
            <span class="sc-tracking-stat-value"><?php echo number_format($currentWeight, 1); ?> kg</span>
        </div>
        <div class="sc-tracking-stat">
            <span class="sc-tracking-stat-label">Campaign End</span>
            <span class="sc-tracking-stat-value"><?php echo date('d M Y', strtotime($campaign['EndDate'])); ?></span>
        </div>
    </div>

    <div class="sc-tracking-layout">
        <div class="sc-tracking-main">

            <div class="sc-panel">
                <div class="sc-panel-title">Progress</div>
                <div class="sc-track-bar-wrap">
                    <div class="sc-track-bar-bg">
                        <div class="sc-track-bar-fill" style="width: <?php echo $progressPercent; ?>%;"></div>
                        <div class="sc-track-bar-bubble" style="left: <?php echo $progressPercent; ?>%;"><?php echo $progressPercent; ?>%</div>
                    </div>
                    <div class="sc-track-bar-markers">
                        <span>Start</span>
                        <span>End Goal</span>
                    </div>
                </div>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Real-Time Drop-Off Log</div>
                <?php if (empty($dropOffLog)): ?>
                    <p class="sc-subtitle">No recycling activity logged by participants yet.</p>
                <?php else: ?>
                    <table class="sc-table">
                        <tr>
                            <th>Participant</th>
                            <th>Category</th>
                            <th>Weight</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                        <?php foreach ($dropOffLog as $log): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log['Name']); ?></td>
                                <td><?php echo htmlspecialchars($log['CategoryName']); ?></td>
                                <td><?php echo number_format($log['Weight'], 2); ?> kg</td>
                                <td><span class="sc-badge sc-badge-<?php echo htmlspecialchars($log['Status']); ?>"><?php echo ucfirst($log['Status']); ?></span></td>
                                <td><?php echo date('d M Y', strtotime($log['DateLogged'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>

        </div>

        <div class="sc-tracking-side">
            <div class="sc-panel">
                <div class="sc-panel-title">Leaderboard</div>
                <?php if (empty($leaderboard)): ?>
                    <p class="sc-subtitle">No verified activity yet.</p>
                <?php else: ?>
                    <ol class="sc-leaderboard-list">
                        <?php foreach ($leaderboard as $entry): ?>
                            <li>
                                <span class="sc-leaderboard-name"><?php echo htmlspecialchars($entry['Name']); ?></span>
                                <span class="sc-leaderboard-weight"><?php echo number_format($entry['total_recycled'], 1); ?> kg</span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>

            <a href="impact_summary.php" class="sc-btn sc-btn-primary sc-block-action">
                View Impact Summary Report →
            </a>
        </div>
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
