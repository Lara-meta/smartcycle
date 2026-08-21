<?php



require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT mc.CategoryName, COALESCE(SUM(ra.Weight), 0) AS TotalWeight
    FROM material_category mc
    LEFT JOIN recycling_activity ra
        ON ra.CategoryID = mc.CategoryID
        AND ra.UserID = ?
        AND ra.Status = 'verified'
    GROUP BY mc.CategoryID, mc.CategoryName
    ORDER BY mc.CategoryName
");
$stmt->execute([$userId]);
$categoryRows = $stmt->fetchAll();

$categoryLabels = [];
$categoryTotals = [];
foreach ($categoryRows as $row) {
    $categoryLabels[] = $row['CategoryName'];
    $categoryTotals[] = (float) $row['TotalWeight'];
}

$stmt = $conn->prepare("
    SELECT DATE_FORMAT(DateLogged, '%Y-%m') AS Month, SUM(Weight) AS TotalWeight
    FROM recycling_activity
    WHERE UserID = ? AND Status = 'verified'
    GROUP BY Month
    ORDER BY Month ASC
    LIMIT 6
");
$stmt->execute([$userId]);
$trendRows = $stmt->fetchAll();

$trendLabels = [];
$trendTotals = [];
foreach ($trendRows as $row) {
    $trendLabels[] = $row['Month'];
    $trendTotals[] = (float) $row['TotalWeight'];
}

$stmt = $conn->prepare("
    SELECT b.BadgeName, b.Description
    FROM user_badge ub
    JOIN badge b ON ub.BadgeID = b.BadgeID
    WHERE ub.UserID = ?
    ORDER BY ub.DateEarned DESC
");
$stmt->execute([$userId]);
$badges = $stmt->fetchAll();

$stmt = $conn->prepare("
    SELECT mc.CategoryName, ra.DateLogged, ra.Status
    FROM recycling_activity ra
    JOIN material_category mc ON ra.CategoryID = mc.CategoryID
    WHERE ra.UserID = ?
    ORDER BY ra.DateLogged DESC
    LIMIT 5
");
$stmt->execute([$userId]);
$recentSubmissions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Recycling Dashboard - SmartCycle</title>

    
    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>

    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main dashboard-page">

    <h1>My Recycling Dashboard</h1>

    <div class="dashboard-grid">

        <div class="card">
            <h2>Personal Totals By Category</h2>
            <canvas id="categoryChart"></canvas>
        </div>

        <div class="card">
            <h2>Recycling Trend Over Time</h2>
            <canvas id="trendChart"></canvas>
        </div>

        <div class="card">
            <h2>My Badges</h2>
            <div class="badge-list">
                <?php if (count($badges) === 0): ?>
                    <p>No badges earned yet. Keep recycling!</p>
                <?php else: ?>
                    <?php foreach ($badges as $b): ?>
                        <div class="badge-item">
                            <div class="badge-icon" aria-hidden="true">&#127942;</div>
                            <div class="badge-content">
                                <strong><?php echo htmlspecialchars($b['BadgeName']); ?></strong>
                                <span><?php echo htmlspecialchars($b['Description']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="card recent-submissions">
            <h2>Recent Submissions</h2>
            <table>
                <tr>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
                <?php if (count($recentSubmissions) === 0): ?>
                    <tr><td colspan="3">No submissions yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentSubmissions as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['CategoryName']); ?></td>
                            <td><?php echo htmlspecialchars($row['DateLogged']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($row['Status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>

            <div class="dashboard-actions">
                <a href="log_activity.php" class="btn">LOG NEW ACTIVITY</a>
                <a href="submit_tutorial.php" class="btn">SUBMIT NEW TUTORIAL</a>
            </div>
        </div>

    </div>
</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>


<script>
    const dashboardData = {
        categoryLabels: <?php echo json_encode($categoryLabels); ?>,
        categoryTotals: <?php echo json_encode($categoryTotals); ?>,
        trendLabels: <?php echo json_encode($trendLabels); ?>,
        trendTotals: <?php echo json_encode($trendTotals); ?>
    };
</script>
<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
