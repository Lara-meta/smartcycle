<?php
$pageTitle = "Campus Analytics";
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$systemSettings = include __DIR__ . '/systemsettings_data.php';
if (empty($systemSettings['campus_analytics'])) {
    header('Location: system_settings.php');
    exit();
}

$categoryStmt = $conn->prepare(
    "SELECT mc.CategoryName, SUM(ra.Weight) AS Total
     FROM recycling_activity ra
     JOIN material_category mc ON ra.CategoryID = mc.CategoryID
     WHERE ra.Status = 'verified'
     GROUP BY mc.CategoryName"
);
$categoryStmt->execute();
$categoryData = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);


$trendStmt = $conn->prepare(
    "SELECT YEAR(DateLogged) AS Yr, SUM(Weight) AS Total
     FROM recycling_activity
     WHERE Status = 'verified'
     GROUP BY YEAR(DateLogged)
     ORDER BY Yr ASC"
);
$trendStmt->execute();
$trendData = $trendStmt->fetchAll(PDO::FETCH_ASSOC);

$totalParticipants = $conn->query(
    "SELECT COUNT(*) FROM user WHERE Role = 'general_user'"
)->fetchColumn();

$verifiedWeightPercent = $conn->query(
    "SELECT COALESCE(ROUND(
        SUM(CASE WHEN Status = 'verified' THEN Weight ELSE 0 END) 
        / NULLIF(SUM(Weight), 0) * 100, 2
    ), 0) FROM recycling_activity"
)->fetchColumn();

$verifiedActiveCount = $conn->query(
    "SELECT COUNT(*) FROM recycling_activity WHERE Status = 'verified'"
)->fetchColumn();

$activeCampaignsCount = $conn->query(
    "SELECT COUNT(*) FROM campaign WHERE Status = 'active'"
)->fetchColumn();

$hubStmt = $conn->prepare(
    "SELECT
        rh.HubID,
        rh.HubName,
        rh.Location,
        rh.Capacity,
        rh.Status,
        rh.Latitude,
        rh.Longitude,
        COALESCE(SUM(
            CASE
                WHEN ra.Status = 'verified' THEN ra.Weight
                ELSE 0
            END
        ), 0) AS VerifiedWeight,
        COUNT(
            CASE
                WHEN ra.Status = 'verified' THEN 1
            END
        ) AS VerifiedActivities
     FROM recycling_hub rh
     LEFT JOIN recycling_activity ra ON ra.HubID = rh.HubID
     GROUP BY
        rh.HubID,
        rh.HubName,
        rh.Location,
        rh.Capacity,
        rh.Status,
        rh.Latitude,
        rh.Longitude
     ORDER BY VerifiedWeight DESC"
);

$hubStmt->execute();
$hubData = $hubStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle – <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/adminn.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    

    
</head>
<body>
<div class="sc-layout">

    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">

        <?php include '../includes/header.php'; ?>

        <main class="sc-main">

            <h1>Campus Analytics</h1>

            <div class="sc-analytics-grid">

                <div class="sc-analytics-panel sc-analytics-category">
                    <h2>Recycling Totals By Category</h2>
                    <?php if (empty($categoryData)): ?>
                        <p class="sc-no-data">No verified recycling data yet.</p>
                    <?php else: ?>
                        <div class="sc-chart-container">
                            <canvas id="categoryPieChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sc-analytics-panel sc-analytics-trends">
                    <h2>Historical Trends</h2>
                    <?php if (empty($trendData)): ?>
                        <p class="sc-no-data">No trend data yet.</p>
                    <?php else: ?>
                        <div class="sc-chart-container">
                            <canvas id="trendsBarChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sc-analytics-panel sc-analytics-map">
                    <h2>Hub Performance</h2>

                    <?php if (empty($hubData)): ?>
                        <p class="sc-no-data">No recycling hubs available.</p>
                    <?php else: ?>
                        <div class="sc-hub-performance-grid">
                            <?php foreach ($hubData as $hub): ?>
                                <?php
                                $capacity = (float) $hub['Capacity'];
                                $verifiedWeight = (float) $hub['VerifiedWeight'];
                                $performance = $capacity > 0
                                    ? min(($verifiedWeight / $capacity) * 100, 100)
                                    : 0;
                                $performanceClass = $performance >= 50
                                    ? 'high'
                                    : ($performance >= 25 ? 'medium' : 'low');
                                ?>
                                <article class="sc-hub-performance-card">
                                    <div class="sc-hub-performance-header">
                                        <div>
                                            <h3><?php echo htmlspecialchars($hub['HubName']); ?></h3>
                                            <p><?php echo htmlspecialchars($hub['Location']); ?></p>
                                        </div>
                                        <span class="sc-hub-status">
                                            <?php echo htmlspecialchars($hub['Status']); ?>
                                        </span>
                                    </div>

                                    <div class="sc-hub-performance-stats">
                                        <div>
                                            <strong><?php echo number_format($verifiedWeight, 1); ?> kg</strong>
                                            <span>Verified weight</span>
                                        </div>
                                        <div>
                                            <strong><?php echo (int) $hub['VerifiedActivities']; ?></strong>
                                            <span>Activities</span>
                                        </div>
                                        <div>
                                            <strong><?php echo number_format($capacity, 0); ?> kg</strong>
                                            <span>Capacity</span>
                                        </div>
                                    </div>

                                    <div class="sc-hub-progress-label">
                                        <span>Capacity performance</span>
                                        <strong><?php echo number_format($performance, 1); ?>%</strong>
                                    </div>
                                    <div class="sc-hub-progress" role="progressbar"
                                         aria-valuenow="<?php echo round($performance, 1); ?>"
                                         aria-valuemin="0" aria-valuemax="100">
                                        <span class="sc-hub-progress-fill sc-performance-<?php echo $performanceClass; ?>"
                                              style="width: <?php echo $performance; ?>%"></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sc-analytics-panel sc-analytics-kpis">
                    <h2>Key Performance Indicators</h2>
                    <div class="sc-kpi-grid">
                        <div class="sc-kpi-card">
                            <div class="sc-kpi-number">
                                <?php echo (int)$totalParticipants; ?>
                            </div>
                            <div class="sc-kpi-label">Total Participants</div>
                        </div>
                        <div class="sc-kpi-card">
                            <div class="sc-kpi-number">
                                <?php echo $verifiedWeightPercent; ?>%
                            </div>
                            <div class="sc-kpi-label">Verified Weight</div>
                        </div>
                        <div class="sc-kpi-card">
                            <div class="sc-kpi-number">
                                <?php echo (int)$verifiedActiveCount; ?>
                            </div>
                            <div class="sc-kpi-label">Verified Active</div>
                        </div>
                        <div class="sc-kpi-card">
                            <div class="sc-kpi-number">
                                <?php echo (int)$activeCampaignsCount; ?>
                            </div>
                            <div class="sc-kpi-label">Campaigns Active</div>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>

    const categoryLabels = <?php echo json_encode(
        array_column($categoryData, 'CategoryName')
    ); ?>;

    const categoryTotals = <?php echo json_encode(
        array_column($categoryData, 'Total')
    ); ?>;

    const trendYears = <?php echo json_encode(
        array_column($trendData, 'Yr')
    ); ?>;

    const trendTotals = <?php echo json_encode(
        array_column($trendData, 'Total')
    ); ?>;

    const hubData = <?php echo json_encode(
        $hubData,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    ); ?>;

</script>

<script src="../js/main.js"></script>
<script src="../js/admin.js?v=<?php echo filemtime(__DIR__ . '/../js/admin.js'); ?>"></script>
</body>
</html>
