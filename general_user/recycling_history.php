<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];

$statusFilter = $_GET['status'] ?? 'all';
$allowedStatuses = ['all', 'pending', 'verified', 'rejected'];
if (!in_array($statusFilter, $allowedStatuses)) {
    $statusFilter = 'all';
}

$sql = "
    SELECT ra.ActivityID, mc.CategoryName, rh.HubName, ra.Weight, ra.DateLogged, ra.Status, ra.VerifiedDate
    FROM recycling_activity ra
    JOIN material_category mc ON ra.CategoryID = mc.CategoryID
    JOIN recycling_hub rh ON ra.HubID = rh.HubID
    WHERE ra.UserID = ?
";
$params = [$userId];

if ($statusFilter !== 'all') {
    $sql .= " AND ra.Status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY ra.DateLogged DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$activities = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My History - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main history-page">

    <h1>My Recycling History</h1>

    <div class="history-filters">
        <a href="?status=all" class="<?php echo $statusFilter === 'all' ? 'active' : ''; ?>">All</a>
        <a href="?status=pending" class="<?php echo $statusFilter === 'pending' ? 'active' : ''; ?>">Pending</a>
        <a href="?status=verified" class="<?php echo $statusFilter === 'verified' ? 'active' : ''; ?>">Verified</a>
        <a href="?status=rejected" class="<?php echo $statusFilter === 'rejected' ? 'active' : ''; ?>">Rejected</a>
    </div>

    <div class="card">
        <table class="history-table">
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Hub</th>
                <th>Weight (kg)</th>
                <th>Status</th>
                <th>Verified On</th>
            </tr>
            <?php if (count($activities) === 0): ?>
                <tr><td colspan="6">No activities found for this filter.</td></tr>
            <?php else: ?>
                <?php foreach ($activities as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['DateLogged']); ?></td>
                        <td><?php echo htmlspecialchars($a['CategoryName']); ?></td>
                        <td><?php echo htmlspecialchars($a['HubName']); ?></td>
                        <td><?php echo htmlspecialchars($a['Weight']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo htmlspecialchars($a['Status']); ?>">
                                <?php echo htmlspecialchars(ucfirst($a['Status'])); ?>
                            </span>
                        </td>
                        <td><?php echo $a['VerifiedDate'] ? htmlspecialchars($a['VerifiedDate']) : '—'; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>

<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
