<?php
require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$hubs = $conn->query(
    "SELECT HubID, HubName FROM recycling_hub WHERE Status = 'Active' ORDER BY HubID"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$categories = $conn->query(
    "SELECT CategoryID, CategoryName FROM material_category WHERE Status = 'Active' ORDER BY CategoryName"
)->fetchAll(PDO::FETCH_ASSOC);
$categoriesList = array_column($categories, 'CategoryName');
$categoryIds = array_column($categories, 'CategoryID', 'CategoryName');

$activeHub = isset($_GET['hub']) ? (int) $_GET['hub'] : (int) array_key_first($hubs);
if (!isset($hubs[$activeHub])) {
    $activeHub = (int) array_key_first($hubs);
}

$feedback = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId          = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
    $action          = $_POST['action'] ?? '';
    $adjustedCategory = trim($_POST['adjusted_category'] ?? '');
    $adjustedWeight   = trim($_POST['adjusted_weight'] ?? '');
    $reasonAdjustment = trim($_POST['reason_adjustment'] ?? '');

    if ($itemId && in_array($action, ['approve', 'reject'], true)) {
        $activityStmt = $conn->prepare(
            "SELECT Weight, CategoryID FROM recycling_activity
             WHERE ActivityID = ? AND HubID = ? AND LOWER(Status) = 'pending'"
        );
        $activityStmt->execute([$itemId, $activeHub]);
        $activity = $activityStmt->fetch(PDO::FETCH_ASSOC);

        if ($activity) {
            $finalWeight = is_numeric($adjustedWeight) && (float) $adjustedWeight > 0
                ? (float) $adjustedWeight
                : (float) $activity['Weight'];
            $finalCategoryId = isset($categoryIds[$adjustedCategory])
                ? (int) $categoryIds[$adjustedCategory]
                : (int) $activity['CategoryID'];
            $finalStatus = $action === 'approve' ? 'verified' : 'rejected';

            $updateStmt = $conn->prepare(
                'UPDATE recycling_activity
                 SET CategoryID = ?, Weight = ?, Status = ?, VerifiedBy = ?, VerifiedDate = CURDATE()
                 WHERE ActivityID = ?'
            );
            $updateStmt->execute([
                $finalCategoryId,
                $finalWeight,
                $finalStatus,
                (int) $_SESSION['user_id'],
                $itemId,
            ]);

            $feedback = [
                'type' => $action === 'approve' ? 'success' : 'error',
                'text' => $action === 'approve'
                    ? "Item #$itemId verified and approved successfully."
                    : "Item #$itemId rejected and flagged for review.",
            ];
        } else {
            $feedback = ['type' => 'error', 'text' => 'This item is no longer pending.'];
        }
    }
}

$queueStmt = $conn->prepare(
    "SELECT
        ra.ActivityID AS id,
        u.Name AS username,
        ra.DateLogged AS date,
        mc.CategoryName AS category,
        ra.Weight AS weight
     FROM recycling_activity ra
     INNER JOIN user u ON u.UserID = ra.UserID
     INNER JOIN material_category mc ON mc.CategoryID = ra.CategoryID
     WHERE ra.HubID = ? AND LOWER(ra.Status) = 'pending'
     ORDER BY ra.DateLogged ASC, ra.ActivityID ASC"
);
$queueStmt->execute([$activeHub]);
$queue = $queueStmt->fetchAll(PDO::FETCH_ASSOC);

$selectedId = isset($_GET['verify']) ? (int) $_GET['verify'] : ($queue[0]['id'] ?? null);
$selected   = null;
foreach ($queue as $row) {
    if ($row['id'] === $selectedId) {
        $selected = $row;
        break;
    }
}

$totalPendingCount = count($queue);
$totalPendingWeight = array_sum(array_column($queue, 'weight'));

function h(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hub Queue &amp; Verification — Smart Cycle</title>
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
                
                <main class="hub-container">

                    <nav class="hub-nav-card" aria-label="Select hub">
                        <ul class="hub-tabs-list">
                            <?php foreach ($hubs as $id => $name): ?>
                                <li>
                                    <a
                                        href="?hub=<?= h($id) ?>"
                                        class="hub-tab-btn <?= $id === $activeHub ? 'is-active' : '' ?>"
                                    >
                                        Hub <?= h($id) ?>: <?= h($name) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="hub-summary-badge">
                            <div class="hub-stat-item">
                                <span class="hub-stat-label">Pending Items</span>
                                <span class="hub-stat-val"><?= $totalPendingCount ?> Items</span>
                            </div>
                            <div class="verifier-style-5"></div>
                            <div class="hub-stat-item">
                                <span class="hub-stat-label">Total Payload</span>
                                <span class="hub-stat-val"><?= number_format($totalPendingWeight, 1) ?> kg</span>
                            </div>
                        </div>
                    </nav>

                    <?php if ($feedback): ?>
                        <div class="feedback-msg feedback-<?= h($feedback['type']) ?>">
                            <?= h($feedback['text']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="queue-grid-workspace">

                        <section class="elevated-card">
                            <div class="card-header-bar">
                                <h2 class="card-header-title">Pending Queue — <?= h($hubs[$activeHub]) ?></h2>
                                
                                <div class="verifier-style-6">
                                    <input 
                                        type="text" 
                                        id="searchQueue" 
                                        class="sc-input verifier-style-7"
                                        placeholder="Search user/category..." 
                                        onkeyup="filterQueue()"
                                       
                                    >
                                    <select 
                                        id="filterCategory" 
                                        class="sc-select"
                                        onchange="filterQueue()"
                                    >
                                        <option value="">All Categories</option>
                                        <?php foreach ($categoriesList as $cat): ?>
                                            <option value="<?= h($cat) ?>"><?= h($cat) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="table-container">
                                <table class="wf-table" id="queueTable">
                                    <thead>
                                        <tr>
                                            <th scope="col">User Details</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Reported Wt</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($queue as $row): ?>
                                            <?php 
                                                $matClass = 'mat-' . strtolower(str_replace(' ', '-', $row['category']));
                                                $initial  = strtoupper(substr($row['username'], 0, 1));
                                            ?>
                                            <tr class="<?= $row['id'] === $selectedId ? 'is-selected' : '' ?>" data-username="<?= h(strtolower($row['username'])) ?>" data-category="<?= h(strtolower($row['category'])) ?>">
                                                <td>
                                                    <div class="user-meta-cell">
                                                        <div class="avatar-circle"><?= $initial ?></div>
                                                        <strong><?= h($row['username']) ?></strong>
                                                    </div>
                                                </td>
                                                <td><?= h($row['date']) ?></td>
                                                <td>
                                                    <span class="badge-material <?= $matClass ?>"><?= h($row['category']) ?></span>
                                                </td>
                                                <td><strong><?= h($row['weight']) ?> kg</strong></td>
                                                <td>
                                                    <a
                                                        class="btn-action btn-verify"
                                                        href="?hub=<?= h($activeHub) ?>&amp;verify=<?= h($row['id']) ?>"
                                                    >Verify</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <aside class="elevated-card">
                            <div class="card-header-bar">
                                <h2 class="card-header-title">Physical Verification</h2>
                                <span class="verifier-style-8">
                                    Scale Online
                                </span>
                            </div>

                            <?php if ($selected): ?>
                            <form method="post" action="?hub=<?= h($activeHub) ?>&amp;verify=<?= h($selected['id']) ?>">
                                <input type="hidden" name="item_id" value="<?= h($selected['id']) ?>">

                                <div class="verify-summary-grid">
                                    <div class="summary-item">
                                        <dt>Item Ticket</dt>
                                        <dd>#<?= h($selected['id']) ?></dd>
                                    </div>
                                    <div class="summary-item">
                                        <dt>User Account</dt>
                                        <dd><?= h($selected['username']) ?></dd>
                                    </div>
                                    <div class="summary-item">
                                        <dt>Drop Date</dt>
                                        <dd><?= h($selected['date']) ?></dd>
                                    </div>
                                    <div class="summary-item">
                                        <dt>Reported Wt.</dt>
                                        <dd><?= h($selected['weight']) ?> kg</dd>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="reported_category">Reported Category</label>
                                    <input
                                        type="text" id="reported_category" class="sc-input verifier-style-26"
                                        value="<?= h($selected['category']) ?>" disabled
                                    >
                                </div>

                                <div class="field-group">
                                    <label for="adjusted_category">Adjusted Category</label>
                                    <select id="adjusted_category" name="adjusted_category" class="sc-select">
                                        <option value="">(No Change - Keep <?= h($selected['category']) ?>)</option>
                                        <?php foreach ($categoriesList as $cat): ?>
                                            <?php if ($cat !== $selected['category']): ?>
                                                <option value="<?= h($cat) ?>"><?= h($cat) ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="field-group">
                                    <label for="adjusted_weight">Verified Scale Weight (kg)</label>
                                    <input
                                        type="number" step="0.1" id="adjusted_weight" name="adjusted_weight" class="sc-input"
                                        placeholder="<?= h($selected['weight']) ?>"
                                    >
                                    <div class="scale-adjust-bar">
                                        <button type="button" class="btn-adjust" onclick="adjustScale(-0.5)">-0.5kg</button>
                                        <button type="button" class="btn-adjust" onclick="adjustScale(0.5)">+0.5kg</button>
                                        <button type="button" class="btn-adjust" onclick="resetScale(<?= h($selected['weight']) ?>)">Reset</button>
                                    </div>
                                </div>

                                <div class="field-group">
                                    <label for="reason_adjustment">Reason for Adjustment</label>
                                    <input
                                        type="text" id="reason_adjustment" name="reason_adjustment" class="sc-input"
                                        placeholder="Optional explanation..."
                                    >
                                </div>

                                <div class="verifier-style-9">
                                    <button type="submit" name="action" value="approve" class="btn-action btn-approve">
                                        Approve
                                    </button>
                                    <button type="submit" name="action" value="reject" class="btn-action btn-reject">
                                        Reject
                                    </button>
                                </div>
                            </form>
                            <?php else: ?>
                                <p class="verifier-style-10">Select an item from the queue to verify it.</p>
                            <?php endif; ?>
                        </aside>

                    </div>

                </main>

            </div>
        </div>

        <?php include '../includes/footer.php'; ?>

    </div>
</div>

<script>
function filterQueue() {
    const search = document.getElementById('searchQueue').value.toLowerCase();
    const category = document.getElementById('filterCategory').value.toLowerCase();
    const rows = document.querySelectorAll('#queueTable tbody tr');

    rows.forEach(row => {
        const username = row.getAttribute('data-username') || '';
        const cat = row.getAttribute('data-category') || '';
        
        const matchesSearch = username.includes(search) || cat.includes(search);
        const matchesCategory = !category || cat === category;

        if (matchesSearch && matchesCategory) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function adjustScale(val) {
    const input = document.getElementById('adjusted_weight');
    let current = parseFloat(input.value) || parseFloat(input.placeholder) || 0;
    input.value = Math.max(0, (current + val)).toFixed(1);
}

function resetScale(orig) {
    document.getElementById('adjusted_weight').value = orig;
}
</script>

<script src="../js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>"></script>
<script src="../js/verifier.js?v=<?php echo filemtime(__DIR__ . '/../js/verifier.js'); ?>"></script>

</body>
</html>
