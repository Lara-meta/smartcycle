<?php
include 'auth_coordinator.php';
include '../includes/db.php';

$summaryQuery = "SELECT 
                    SUM(Weight) AS grand_total_weight,
                    COUNT(DISTINCT UserID) AS active_recyclers,
                    COUNT(ActivityID) AS total_recycling_events
                 FROM recycling_activity 
                 WHERE Status = 'verified'";
$summaryResult = $conn->query($summaryQuery);
$data = $summaryResult->fetch(PDO::FETCH_ASSOC);

$totalWeight = $data['grand_total_weight'] ?? 0;
$activeRecyclers = $data['active_recyclers'] ?? 0;
$totalEvents = $data['total_recycling_events'] ?? 0;
$co2Saved = $totalWeight * 1.5;

$milestoneGoal = $conn->query("SELECT COALESCE(SUM(TargetWeight), 0) AS goal FROM campaign WHERE Status = 'active'")
                        ->fetch(PDO::FETCH_ASSOC)['goal'] ?? 0;
$milestonePercent = $milestoneGoal > 0 ? min(100, round(($totalWeight / $milestoneGoal) * 100, 1)) : 0;

$eventsQuery = "SELECT u.Name, r.Weight, m.CategoryName, r.DateLogged
                 FROM recycling_activity r
                 JOIN user u ON r.UserID = u.UserID
                 JOIN material_category m ON r.CategoryID = m.CategoryID
                 WHERE r.Status = 'verified'
                 ORDER BY r.DateLogged DESC, r.ActivityID DESC
                 LIMIT 8";
$recentEvents = $conn->query($eventsQuery)->fetchAll(PDO::FETCH_ASSOC);

$campaignsQuery = "SELECT c.CampaignID, c.Title, c.Description, c.StartDate, c.EndDate, c.TargetWeight,
                           IFNULL(SUM(r.Weight), 0) AS current_weight
                    FROM campaign c
                    LEFT JOIN campaign_participation cp ON c.CampaignID = cp.CampaignID
                    LEFT JOIN recycling_activity r ON cp.UserID = r.UserID AND r.Status = 'verified'
                    WHERE c.Status = 'active'
                    GROUP BY c.CampaignID
                    ORDER BY c.EndDate ASC";
$activeCampaigns = $conn->query($campaignsQuery)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Sustainability Impact Summary - SmartCycle</title>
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
            <div class="sc-page-title">Campus Sustainability Impact Summary</div>
            <div class="sc-subtitle">Published by <?php echo htmlspecialchars($_SESSION['name']); ?> | Sustainability Coordinator</div>
        </div>
        <a href="create_campaign.php" class="sc-btn sc-btn-primary">+ Create New Campaign</a>
    </div>

    <div class="sc-impact-layout">

        <div class="sc-impact-main">

            <div class="sc-metrics-grid">
                <div class="sc-metric-card">
                    <h3>Total Recycled Waste</h3>
                    <div class="sc-value"><?php echo number_format($totalWeight, 2); ?> kg</div>
                </div>
                <div class="sc-metric-card">
                    <h3>Estimated CO₂ Offset</h3>
                    <div class="sc-value"><?php echo number_format($co2Saved, 2); ?> kg</div>
                </div>
                <div class="sc-metric-card">
                    <h3>Active Student & Staff Recyclers</h3>
                    <div class="sc-value"><?php echo $activeRecyclers; ?></div>
                </div>
                <div class="sc-metric-card">
                    <h3>Total Logged Recycling Activities</h3>
                    <div class="sc-value"><?php echo $totalEvents; ?></div>
                </div>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Campus Milestone</div>
                <?php if ($milestoneGoal > 0): ?>
                    <div class="sc-track-bar-wrap">
                        <div class="sc-track-bar-bg">
                            <div class="sc-track-bar-fill" style="width: <?php echo $milestonePercent; ?>%;"></div>
                            <div class="sc-track-bar-bubble" style="left: <?php echo $milestonePercent; ?>%;"><?php echo $milestonePercent; ?>%</div>
                        </div>
                        <div class="sc-track-bar-markers">
                            <span>0 kg</span>
                            <span><?php echo number_format($milestoneGoal, 0); ?> kg goal (combined active campaigns)</span>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="sc-subtitle">No active campaigns with a target weight — start one to track a campus milestone here.</p>
                <?php endif; ?>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Recent Events</div>
                <?php if (empty($recentEvents)): ?>
                    <p class="sc-subtitle">No verified recycling activity yet.</p>
                <?php else: ?>
                    <ul class="sc-events-list">
                        <?php foreach ($recentEvents as $e): ?>
                            <li class="sc-event-item">
                                <div class="sc-event-icon">♻️</div>
                                <div>
                                    <div class="sc-event-text">
                                        <strong><?php echo htmlspecialchars($e['Name']); ?></strong> recycled
                                        <?php echo number_format($e['Weight'], 1); ?>kg of <?php echo htmlspecialchars($e['CategoryName']); ?>
                                        from the Campus using SmartCycle
                                    </div>
                                    <div class="sc-event-date"><?php echo date('d M Y', strtotime($e['DateLogged'])); ?></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

        </div>

        <div class="sc-impact-side">

            <div class="sc-panel sc-campaigns-panel">
                <div class="sc-panel-title">Active Campaigns</div>
                <?php if (empty($activeCampaigns)): ?>
                    <p class="sc-subtitle">No active campaigns right now.</p>
                <?php else: ?>
                    <?php foreach ($activeCampaigns as $c):
                        $pct = $c['TargetWeight'] > 0 ? min(100, round(($c['current_weight'] / $c['TargetWeight']) * 100, 1)) : 0;
                    ?>
                        <div class="sc-campaign-card">
                            <div class="sc-campaign-card-title"><?php echo htmlspecialchars($c['Title']); ?></div>
                            <div class="sc-campaign-card-dates">
                                Start: <?php echo $c['StartDate'] ? date('M Y', strtotime($c['StartDate'])) : '—'; ?> ·
                                End: <?php echo $c['EndDate'] ? date('M Y', strtotime($c['EndDate'])) : '—'; ?>
                            </div>
                            <?php if (!empty($c['Description'])): ?>
                                <div class="sc-campaign-card-desc"><?php echo htmlspecialchars($c['Description']); ?></div>
                            <?php endif; ?>
                            <div class="sc-progress-bar-bg">
                                <div class="sc-progress-bar-fill" style="width: <?php echo $pct; ?>%;"></div>
                            </div>
                            <div class="sc-campaign-progress-label">
                                <span><?php echo number_format($c['current_weight'], 1); ?> / <?php echo number_format($c['TargetWeight'], 1); ?> kg</span>
                                <span><?php echo $pct; ?>%</span>
                            </div>
                            <a href="campaign_tracking.php?id=<?php echo $c['CampaignID']; ?>" class="sc-btn sc-btn-action" style="display: block; text-align: center; margin-top: 0.8rem;">
                                View Tracking →
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <a href="create_campaign.php" class="sc-btn sc-btn-primary" style="display: block; text-align: center; margin-top: 0.5rem;">
                    + Start New Campaign
                </a>
            </div>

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
