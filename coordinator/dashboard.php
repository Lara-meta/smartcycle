<?php
include 'auth_coordinator.php';
include '../includes/db.php';


$totalWeightQuery = "SELECT SUM(Weight) AS total_weight 
                     FROM recycling_activity 
                     WHERE Status = 'verified'";
$totalWeight = $conn->query($totalWeightQuery)->fetch(PDO::FETCH_ASSOC)['total_weight'] ?? 0;


$activeCampaigns = $conn->query("SELECT COUNT(*) AS c FROM campaign WHERE Status = 'active'")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$totalParticipants = $conn->query("SELECT COUNT(DISTINCT UserID) AS c FROM campaign_participation")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$materialQuery = "SELECT m.CategoryName, SUM(r.Weight) AS category_weight 
                  FROM recycling_activity r 
                  JOIN material_category m ON r.CategoryID = m.CategoryID 
                  WHERE r.Status = 'verified' 
                  GROUP BY m.CategoryID
                  ORDER BY category_weight DESC";
$materialRows = $conn->query($materialQuery)->fetchAll(PDO::FETCH_ASSOC);
$maxCategoryWeight = 0;
foreach ($materialRows as $m) {
    $maxCategoryWeight = max($maxCategoryWeight, $m['category_weight']);
}


$trendQuery = "SELECT DateLogged, SUM(Weight) AS daily_weight 
               FROM recycling_activity 
               WHERE Status = 'verified' AND DateLogged >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
               GROUP BY DateLogged
               ORDER BY DateLogged ASC";
$trendRaw = $conn->query($trendQuery)->fetchAll(PDO::FETCH_ASSOC);
$trendByDate = [];
foreach ($trendRaw as $t) {
    $trendByDate[$t['DateLogged']] = (float)$t['daily_weight'];
}
$trendPoints = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $trendPoints[] = ['label' => date('D', strtotime($d)), 'value' => $trendByDate[$d] ?? 0];
}
$maxTrendValue = max(array_column($trendPoints, 'value')) ?: 1;


$allWeight = $conn->query("SELECT SUM(Weight) AS total FROM recycling_activity")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$diversionPercent = $allWeight > 0 ? round(($totalWeight / $allWeight) * 100) : 0;


$dailyUpdates = $conn->query("SELECT COUNT(*) AS c FROM recycling_activity WHERE DateLogged = CURDATE()")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$targetsQuery = "SELECT c.CampaignID, c.TargetWeight, IFNULL(SUM(r.Weight),0) AS progress
                 FROM campaign c
                 LEFT JOIN campaign_participation cp ON c.CampaignID = cp.CampaignID
                 LEFT JOIN recycling_activity r ON cp.UserID = r.UserID
                      AND r.Status = 'verified'
                      AND r.DateLogged BETWEEN c.StartDate AND c.EndDate
                 GROUP BY c.CampaignID
                 HAVING progress >= c.TargetWeight AND c.TargetWeight > 0";
$targetsReached = count($conn->query($targetsQuery)->fetchAll(PDO::FETCH_ASSOC));


$pendingQueue = $conn->query("SELECT COUNT(*) AS c FROM recycling_activity WHERE Status = 'pending'")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$badgesAwarded = $conn->query("SELECT COUNT(*) AS c FROM user_badge")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$totalBadgeTypes = $conn->query("SELECT COUNT(*) AS c FROM badge")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;
$milestonesReached = $conn->query("SELECT COUNT(DISTINCT BadgeID) AS c FROM user_badge")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;


$deadlinesQuery = "SELECT Title, EndDate FROM campaign WHERE Status = 'active' AND EndDate IS NOT NULL ORDER BY EndDate ASC LIMIT 5";
$deadlines = $conn->query($deadlinesQuery)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard - SmartCycle</title>
    <link rel="stylesheet" href="../css/style.css?v=3">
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
            <div class="sc-page-title">Coordinator Dashboard</div>
            <div class="sc-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?> — here's the campus overview.</div>
        </div>
        <a href="create_campaign.php" class="sc-btn sc-btn-primary">+ Create New Campaign</a>
    </div>

    <div class="sc-dash-grid">
       
        <div class="sc-dash-left">

            <div class="sc-panel">
                <div class="sc-panel-title">Total Campus Recycling by Category</div>
                <?php if (empty($materialRows)): ?>
                    <p class="sc-subtitle">No verified recycling activity yet.</p>
                <?php else: ?>
                    <div class="sc-bar-chart">
                        <?php foreach ($materialRows as $m):
                            $barHeight = $maxCategoryWeight > 0 ? ($m['category_weight'] / $maxCategoryWeight) * 100 : 0;
                        ?>
                            <div class="sc-bar-col">
                                <div class="sc-bar-value"><?php echo number_format($m['category_weight'], 1); ?>kg</div>
                                <div class="sc-bar" style="height: <?php echo $barHeight; ?>%;"></div>
                                <div class="sc-bar-label"><?php echo htmlspecialchars($m['CategoryName']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Recycling Trend — Last 7 Days</div>
                <div class="sc-line-chart-wrap">
                    <?php
                        $w = 620; $h = 240; $padTop = 15; $padBottom = 30; $padLeft = 40; $padRight = 15;
                        $chartW = $w - $padLeft - $padRight;
                        $chartH = $h - $padTop - $padBottom;
                        $step = $chartW / (count($trendPoints) - 1);

                        
                        $axisMax = max(10, ceil($maxTrendValue / 10) * 10);

                        $coords = [];
                        foreach ($trendPoints as $i => $p) {
                            $x = $padLeft + $i * $step;
                            $y = $padTop + $chartH - (($p['value'] / $axisMax) * $chartH);
                            $coords[] = [$x, $y];
                        }
                        $polyline = implode(' ', array_map(fn($c) => $c[0] . ',' . $c[1], $coords));

                        
                        $gridLines = [];
                        for ($g = 0; $g <= 4; $g++) {
                            $fraction = $g / 4;
                            $gridLines[] = [
                                'y' => $padTop + $chartH - ($fraction * $chartH),
                                'value' => round($axisMax * $fraction)
                            ];
                        }
                    ?>
                    <svg viewBox="0 0 <?php echo $w; ?> <?php echo $h; ?>">
                        <?php foreach ($gridLines as $g): ?>
                            <line class="sc-grid-line" x1="<?php echo $padLeft; ?>" y1="<?php echo $g['y']; ?>" x2="<?php echo $w - $padRight; ?>" y2="<?php echo $g['y']; ?>" />
                            <text class="sc-y-axis-label" x="<?php echo $padLeft - 8; ?>" y="<?php echo $g['y'] + 3; ?>" text-anchor="end">
                                <?php echo $g['value']; ?>
                            </text>
                        <?php endforeach; ?>
                        <line class="sc-axis-line" x1="<?php echo $padLeft; ?>" y1="<?php echo $padTop; ?>" x2="<?php echo $padLeft; ?>" y2="<?php echo $padTop + $chartH; ?>" />

                        <polyline class="sc-line-path" points="<?php echo $polyline; ?>" />
                        <?php foreach ($coords as $i => $c): ?>
                            <circle class="sc-line-dot" cx="<?php echo $c[0]; ?>" cy="<?php echo $c[1]; ?>" r="3.5" />
                            <text class="sc-line-axis-label" x="<?php echo $c[0]; ?>" y="<?php echo $h - 8; ?>" text-anchor="middle">
                                <?php echo $trendPoints[$i]['label']; ?>
                            </text>
                        <?php endforeach; ?>
                    </svg>
                </div>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Badges Awarded (<?php echo $badgesAwarded; ?> total)</div>
                <div class="sc-icon-row">
                    <?php if ($badgesAwarded > 0): ?>
                        🥇🏆🎖️
                    <?php else: ?>
                        <span class="sc-subtitle">No badges awarded yet.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="sc-panel">
                <div class="sc-panel-title">Active Milestones (<?php echo $milestonesReached; ?> of <?php echo $totalBadgeTypes; ?> badge tiers reached)</div>
                <div class="sc-star-row">
                    <?php for ($i = 1; $i <= $totalBadgeTypes; $i++): ?>
                        <span class="<?php echo $i <= $milestonesReached ? 'sc-star-filled' : ''; ?>">★</span>
                    <?php endfor; ?>
                </div>
            </div>

        </div>

   
        <div class="sc-dash-right">

            <div class="sc-stat-grid">
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">♻️</div>
                    <div>
                        <div class="sc-stat-label">Overall Diversion</div>
                        <div class="sc-stat-value"><?php echo $diversionPercent; ?>%</div>
                    </div>
                </div>
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">📢</div>
                    <div>
                        <div class="sc-stat-label">Logged Today</div>
                        <div class="sc-stat-value"><?php echo $dailyUpdates; ?></div>
                    </div>
                </div>
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">📋</div>
                    <div>
                        <div class="sc-stat-label">Active Campaigns</div>
                        <div class="sc-stat-value"><?php echo $activeCampaigns; ?></div>
                    </div>
                </div>
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">✅</div>
                    <div>
                        <div class="sc-stat-label">Targets Reached</div>
                        <div class="sc-stat-value"><?php echo $targetsReached; ?></div>
                    </div>
                </div>
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">👥</div>
                    <div>
                        <div class="sc-stat-label">Participants</div>
                        <div class="sc-stat-value"><?php echo $totalParticipants; ?></div>
                    </div>
                </div>
                <div class="sc-stat-card">
                    <div class="sc-stat-icon">🕓</div>
                    <div>
                        <div class="sc-stat-label">Pending Verification</div>
                        <div class="sc-stat-value"><?php echo $pendingQueue; ?></div>
                    </div>
                </div>
            </div>

            <div class="sc-panel sc-spaced-panel">
                <div class="sc-panel-title">Upcoming Campaign Deadlines</div>
                <?php if (empty($deadlines)): ?>
                    <p class="sc-subtitle">No active campaigns with a set end date.</p>
                <?php else: ?>
                    <ul class="sc-deadline-list">
                        <?php foreach ($deadlines as $d): ?>
                            <li>
                                <span><?php echo htmlspecialchars($d['Title']); ?></span>
                                <span class="sc-deadline-date"><?php echo date('d M Y', strtotime($d['EndDate'])); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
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
