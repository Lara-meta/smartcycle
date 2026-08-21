<?php
require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$materialStmt = $conn->query(
    "SELECT
        mc.CategoryName AS name,
        COALESCE(SUM(hi.CurrentWeight), 0) AS current,
        COUNT(DISTINCT hi.HubID) AS hub_count,
        MAX(hi.LastUpdated) AS last_updated
     FROM material_category mc
     LEFT JOIN hub_inventory hi ON hi.CategoryID = mc.CategoryID
     WHERE mc.Status = 'Active'
     GROUP BY mc.CategoryID, mc.CategoryName
     ORDER BY mc.CategoryName"
);
$materials = $materialStmt->fetchAll(PDO::FETCH_ASSOC);

$currentTotalWeight = (float) $conn->query(
    'SELECT COALESCE(SUM(CurrentWeight), 0) FROM hub_inventory'
)->fetchColumn();
$totalMaxCapacity = (float) $conn->query(
    "SELECT COALESCE(SUM(Capacity), 0) FROM recycling_hub WHERE Status = 'Active'"
)->fetchColumn();
$capacityPercentage = $totalMaxCapacity > 0 ? round(($currentTotalWeight / $totalMaxCapacity) * 100) : 0;
$verifiedWeight = (float) $conn->query(
    "SELECT COALESCE(SUM(Weight), 0) FROM recycling_activity WHERE LOWER(Status) = 'verified'"
)->fetchColumn();
$verifiedCount = (int) $conn->query(
    "SELECT COUNT(*) FROM recycling_activity WHERE LOWER(Status) = 'verified'"
)->fetchColumn();
$pendingCount = (int) $conn->query(
    "SELECT COUNT(*) FROM recycling_activity WHERE LOWER(Status) = 'pending'"
)->fetchColumn();
$activeHubCount = (int) $conn->query(
    "SELECT COUNT(*) FROM recycling_hub WHERE Status = 'Active'"
)->fetchColumn();

$topMaterial = $materials[0]['name'] ?? 'None';
foreach ($materials as $materialRow) {
    if ((float) $materialRow['current'] > (float) ($topMaterialWeight ?? -1)) {
        $topMaterial = $materialRow['name'];
        $topMaterialWeight = (float) $materialRow['current'];
    }
}

$alertStmt = $conn->query(
    "SELECT
        rh.HubName AS name,
        rh.Capacity AS max,
        COALESCE(SUM(hi.CurrentWeight), 0) AS current
     FROM recycling_hub rh
     LEFT JOIN hub_inventory hi ON hi.HubID = rh.HubID
     WHERE rh.Status = 'Active'
     GROUP BY rh.HubID, rh.HubName, rh.Capacity
     HAVING rh.Capacity > 0 AND (COALESCE(SUM(hi.CurrentWeight), 0) / rh.Capacity) >= 0.8"
);
$highCapacityAlerts = $alertStmt->fetchAll(PDO::FETCH_ASSOC);

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifier Inventory & Eco Metrics — Smart Cycle</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/verifier-activity.css?v=<?php echo filemtime(__DIR__ . '/../css/verifier-activity.css'); ?>">
</head>
<body>

<div class="sc-layout">

    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">

        <?php include '../includes/header.php'; ?>

        <div class="sc-main app-frame verifier-page">

            <div class="app-body">
                
                <main class="inventory-dashboard">

                    <section class="left-panel">
                        
                        <div class="sc-card">
                            <div class="sc-card-head">
                                <span class="sc-card-title">Total Inventory Weight</span>
                                <span class="sc-card-badge">Live Metric</span>
                            </div>
                            <div class="sc-card-value"><?= number_format($currentTotalWeight, 1) ?> <span class="verifier-style-2">kg</span></div>
                            <div class="sc-card-subtext">Current total from hub inventory records</div>
                        </div>

                        <div class="sc-card">
                            <div class="sc-card-head">
                                <span class="sc-card-title">Verified Recycling Weight</span>
                                <span class="sc-card-badge">Database Total</span>
                            </div>
                            <div class="sc-card-value"><?= number_format($verifiedWeight, 1) ?> <span class="verifier-style-2">kg</span></div>
                            <div class="sc-card-subtext">Sum of verified recycling activities</div>
                        </div>

                        <div class="sc-card">
                            <div class="sc-card-head">
                                <span class="sc-card-title">Hub Capacity Utilization</span>
                                <span class="sc-card-badge <?= $capacityPercentage >= 80 ? 'warning' : '' ?>">
                                    <?= $capacityPercentage >= 80 ? 'Near Full' : 'Optimal' ?>
                                </span>
                            </div>
                            <div class="sc-card-value"><?= h($capacityPercentage) ?>%</div>
                            <div class="sc-card-subtext"><?= number_format($currentTotalWeight, 1) ?> / <?= number_format($totalMaxCapacity, 1) ?> kg Total Capacity</div>
                        </div>

                    </section>

                    <section class="right-panel">
                        
                        <?php if (!empty($highCapacityAlerts)): ?>
                            <?php foreach ($highCapacityAlerts as $alert):
                                $alertPercentage = $alert['max'] > 0 ? round(($alert['current'] / $alert['max']) * 100) : 0;
                            ?>
                                <div class="dispatch-banner">
                                    <div class="dispatch-info">
                                        <span class="verifier-style-3">&#9888;</span>
                                        <div>
                                            <strong>High Capacity Warning:</strong>
                                            <?= h($alert['name']) ?> is at <strong><?= h($alertPercentage) ?>%</strong> (<?= h($alert['current']) ?>/<?= h($alert['max']) ?> kg).
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="eco-impact-grid">
                            <a href="verifier_reports.php" class="eco-impact-card verifier-card-link">
                                <div class="eco-icon">&#127795;</div>
                                <div>
                                    <div class="eco-val"><?= number_format($verifiedCount) ?></div>
                                    <div class="eco-lbl">Verified Activities</div>
                                </div>
                            </a>
                            <a href="verify_pending_queue.php" class="eco-impact-card verifier-card-link">
                                <div class="eco-icon">&#9889;</div>
                                <div>
                                    <div class="eco-val"><?= number_format($pendingCount) ?></div>
                                    <div class="eco-lbl">Pending Activities</div>
                                </div>
                            </a>
                            <div class="eco-impact-card">
                                <div class="eco-icon">&#127803;</div>
                                <div>
                                    <div class="eco-val"><?= number_format($activeHubCount) ?></div>
                                    <div class="eco-lbl">Active Hubs</div>
                                </div>
                            </div>
                        </div>

                        <div class="breakdown-card">
                            <div class="breakdown-header">
                                <span class="breakdown-title">Material Storage Capacity Breakdown</span>
                                <span class="verifier-style-4">Top Verified: <strong><?= h($topMaterial) ?></strong></span>
                            </div>

                            <?php foreach ($materials as $data):
                                $pct = $currentTotalWeight > 0 ? round(($data['current'] / $currentTotalWeight) * 100) : 0;
                            ?>
                                <div class="material-item">
                                    <div class="material-header">
                                        <span class="material-label">
                                            <?= h($data['name']) ?>
                                        </span>
                                        <span class="material-pct-badge">
                                            <?= h($pct) ?>% of Inventory
                                        </span>
                                    </div>
                                    <div class="progress-track">
                                        <div class="progress-fill" data-progress="<?= h($pct) ?>"></div>
                                    </div>
                                    <div class="progress-meta">
                                        <span>Current: <strong><?= h($data['current']) ?> kg</strong></span>
                                        <span>Hubs: <strong><?= h($data['hub_count']) ?></strong></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </section>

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
