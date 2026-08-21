<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$currentUserId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT u.UserID, u.Name, COALESCE(SUM(ra.Weight), 0) AS TotalWeight
    FROM user u
    LEFT JOIN recycling_activity ra ON u.UserID = ra.UserID AND ra.Status = 'verified'
    WHERE u.Role = 'general_user'
    GROUP BY u.UserID, u.Name
    ORDER BY TotalWeight DESC
");
$stmt->execute();
$rankings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>

</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main leaderboard-page">

    <h1>Campus Leaderboard</h1>
    <p class="leaderboard-subtitle">Ranked by total verified weight recycled</p>

    <div class="card">
        <table class="history-table leaderboard-table">
            <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Total Recycled</th>
            </tr>
            <?php if (count($rankings) === 0): ?>
                <tr><td colspan="3">No users to rank yet.</td></tr>
            <?php else: ?>
                <?php $rank = 1; ?>
                <?php foreach ($rankings as $r): ?>
                    <tr class="<?php echo $r['UserID'] == $currentUserId ? 'leaderboard-you' : ''; ?>">
                        <td>
                            <?php if ($rank <= 3): ?>
                                <span class="leaderboard-medal">
                                    <?php echo $rank === 1 ? '🥇' : ($rank === 2 ? '🥈' : '🥉'); ?>
                                </span>
                            <?php else: ?>
                                #<?php echo $rank; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($r['Name']); ?>
                            <?php if ($r['UserID'] == $currentUserId): ?>
                                <span class="leaderboard-you-tag">You</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($r['TotalWeight'], 1); ?> kg</td>
                    </tr>
                    <?php $rank++; ?>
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
