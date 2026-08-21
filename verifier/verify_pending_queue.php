<?php

require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$queueStmt = $conn->query(
    "SELECT
        ra.ActivityID AS id,
        ra.HubID AS hub_id,
        u.Name AS user_name,
        CONCAT('USER-', LPAD(ra.UserID, 4, '0')) AS tp_number,
        mc.CategoryName AS material,
        ra.Weight AS est_weight,
        ra.DateLogged AS dropoff_date,
        CASE
            WHEN ra.DateLogged <= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 'Urgent'
            ELSE 'Standard'
        END AS status
     FROM recycling_activity ra
     INNER JOIN user u ON u.UserID = ra.UserID
     INNER JOIN material_category mc ON mc.CategoryID = ra.CategoryID
     WHERE LOWER(ra.Status) = 'pending'"
);
$rawQueue = $queueStmt->fetchAll(PDO::FETCH_ASSOC);

$sortOption   = $_GET['sort'] ?? 'date';
$filterOption = $_GET['filter'] ?? 'all';

$queue = $rawQueue;

if ($filterOption !== 'all') {
    $queue = array_values(array_filter($queue, function ($item) use ($filterOption) {
        return strtolower($item['material']) === strtolower($filterOption);
    }));
}

if ($sortOption === 'weight') {
    usort($queue, fn($a, $b) => $b['est_weight'] <=> $a['est_weight']);
} elseif ($sortOption === 'user') {
    usort($queue, fn($a, $b) => strcmp($a['user_name'], $b['user_name']));
} else {
    usort($queue, fn($a, $b) => strtotime($b['dropoff_date']) <=> strtotime($a['dropoff_date']));
}

$totalPendingCount  = count($queue);
$totalPendingWeight = array_sum(array_column($queue, 'est_weight'));
$urgentCount       = count(array_filter($queue, fn($i) => $i['status'] === 'Urgent'));

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$queueMessage = '';
if (isset($_GET['verified'])) {
    $queueMessage = 'Activity verified successfully. The pending queue has been updated.';
} elseif (isset($_GET['flagged'])) {
    $queueMessage = 'Activity flagged and removed from the pending queue.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifier Queue — Smart Cycle</title>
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
                
                <main class="queue-dashboard-container">

                    <?php if ($queueMessage !== ''): ?>
                        <div class="alert-success"><?= h($queueMessage) ?></div>
                    <?php endif; ?>

                    <section class="top-metrics-row">
                        
                        <div class="metric-card">
                            <div class="metric-header">
                                <span class="metric-title">Queue Count</span>
                                <span class="metric-badge">Live Queue</span>
                            </div>
                            <div class="metric-value"><?= $totalPendingCount ?></div>
                            <div class="metric-subtext">Submissions waiting for verification</div>
                        </div>

                        <div class="metric-card">
                            <div class="metric-header">
                                <span class="metric-title">Est. Total Weight</span>
                                <span class="metric-badge">In-Hub Payload</span>
                            </div>
                            <div class="metric-value"><?= number_format($totalPendingWeight, 1) ?> <span class="verifier-style-2">kg</span></div>
                            <div class="metric-subtext">Aggregated payload in physical queue</div>
                        </div>

                        <div class="metric-card">
                            <div class="metric-header">
                                <span class="metric-title">High Priority Drops</span>
                                <span class="metric-badge verifier-style-21">Action Needed</span>
                            </div>
                            <div class="metric-value"><?= $urgentCount ?></div>
                            <div class="metric-subtext">Items requiring immediate scale check</div>
                        </div>

                    </section>

                    <div class="queue-workspace">

                        <aside class="filter-panel-card">
                            <h2 class="filter-panel-title">Queue Controls</h2>
                            
                            <form method="get" action="verify_pending_queue.php" id="filterForm">
                                <div class="filter-group">
                                    <label for="sortSelect">Sort Sequence</label>
                                    <select id="sortSelect" name="sort" class="sc-select" onchange="this.form.submit()">
                                        <option value="date" <?= $sortOption === 'date' ? 'selected' : '' ?>>Drop-off Date (Newest)</option>
                                        <option value="weight" <?= $sortOption === 'weight' ? 'selected' : '' ?>>Est. Weight (Highest)</option>
                                        <option value="user" <?= $sortOption === 'user' ? 'selected' : '' ?>>User Name (A-Z)</option>
                                    </select>
                                </div>

                                <div class="filter-group verifier-style-22">
                                    <label for="filterSelect">Material Category</label>
                                    <select id="filterSelect" name="filter" class="sc-select" onchange="this.form.submit()">
                                        <option value="all" <?= $filterOption === 'all' ? 'selected' : '' ?>>All Categories</option>
                                        <option value="plastic" <?= $filterOption === 'plastic' ? 'selected' : '' ?>>Plastic</option>
                                        <option value="aluminium" <?= $filterOption === 'aluminium' ? 'selected' : '' ?>>Aluminium</option>
                                        <option value="paper" <?= $filterOption === 'paper' ? 'selected' : '' ?>>Paper</option>
                                        <option value="e-waste" <?= $filterOption === 'e-waste' ? 'selected' : '' ?>>E-waste</option>
                                    </select>
                                </div>
                            </form>

                            <div class="verifier-style-23">
                                &#9432; Select any item to open physical scale controls and log final weight.
                            </div>
                        </aside>

                        <section class="table-section">
                            
                            <div class="table-action-bar">
                                <div class="bar-title">Pending Verifications</div>
                                
                                <input 
                                    type="text" 
                                    id="quickSearch" 
                                    class="sc-input verifier-style-24" 
                                    placeholder="Quick search user or TP..." 
                                    onkeyup="filterTable()"
                                   
                                >
                            </div>

                            <div class="table-card">
                                <table class="wf-table" id="pendingTable">
                                    <thead>
                                        <tr>
                                            <th scope="col">
                                                <a href="?sort=user&filter=<?= h($filterOption) ?>">User Details <span>&#x21C5;</span></a>
                                            </th>
                                            <th scope="col">Material</th>
                                            <th scope="col">
                                                <a href="?sort=weight&filter=<?= h($filterOption) ?>">Est. Weight <span>&#x21C5;</span></a>
                                            </th>
                                            <th scope="col">
                                                <a href="?sort=date&filter=<?= h($filterOption) ?>">Drop-off Date <span>&#x21C5;</span></a>
                                            </th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($queue)): ?>
                                            <?php foreach ($queue as $item): ?>
                                                <?php 
                                                    $matClass = 'mat-' . strtolower(str_replace(' ', '-', $item['material']));
                                                    $initial = strtoupper(substr($item['user_name'], 0, 1));
                                                ?>
                                                <tr data-search="<?= h(strtolower($item['user_name'] . ' ' . $item['tp_number'])) ?>">
                                                    <td>
                                                        <div class="user-meta-cell">
                                                            <div class="avatar-circle"><?= $initial ?></div>
                                                            <div>
                                                                <div class="user-name-text"><?= h($item['user_name']) ?></div>
                                                                <div class="tp-number-sub"><?= h($item['tp_number']) ?></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge-material <?= $matClass ?>"><?= h($item['material']) ?></span>
                                                    </td>
                                                    <td><strong><?= number_format($item['est_weight'], 1) ?> kg</strong></td>
                                                    <td><?= date('d M Y', strtotime($item['dropoff_date'])) ?></td>
                                                    <td>
                                                        <a href="verifier_settings.php?activity=<?= h($item['id']) ?>" class="btn-review-elevated">Verify</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="verifier-style-25">
                                                    No pending items match your selected filter criteria.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                        </section>

                    </div>

                </main>

            </div>
        </div>

        <?php include '../includes/footer.php'; ?>

    </div>
</div>

<script>
function filterTable() {
    const query = document.getElementById('quickSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#pendingTable tbody tr');

    rows.forEach(row => {
        const searchText = row.getAttribute('data-search') || '';
        if (searchText.includes(query)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<script src="../js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>"></script>
<script src="../js/verifier.js?v=<?php echo filemtime(__DIR__ . '/../js/verifier.js'); ?>"></script>

</body>
</html>
