<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join_campaign'])) {
    $campaignId = filter_input(INPUT_POST, 'campaign_id', FILTER_VALIDATE_INT);

    $campaignCheck = $conn->prepare("SELECT CampaignID FROM campaign WHERE CampaignID = ? AND Status = 'active'");
    $campaignCheck->execute([$campaignId]);

    if (!$campaignId || !$campaignCheck->fetchColumn()) {
        $errors[] = 'This campaign is not available.';
    } else {
        $check = $conn->prepare("SELECT 1 FROM campaign_participation WHERE CampaignID = ? AND UserID = ?");
        $check->execute([$campaignId, $userId]);
    }

    if (!$errors && $check->fetchColumn()) {
        $errors[] = 'You have already joined this campaign.';
    } elseif (!$errors) {
        $stmt = $conn->prepare("INSERT INTO campaign_participation (CampaignID, UserID, DateJoined) VALUES (?, ?, CURDATE())");
        $stmt->execute([$campaignId, $userId]);
        $success = 'You have joined the campaign!';
    }
}

$stmt = $conn->prepare("
    SELECT c.CampaignID, c.Title, c.Description, c.StartDate, c.EndDate, c.TargetWeight,
           u.Name AS CoordinatorName,
           (SELECT COUNT(*) FROM campaign_participation cp WHERE cp.CampaignID = c.CampaignID) AS ParticipantCount,
           (SELECT COUNT(*) FROM campaign_participation cp WHERE cp.CampaignID = c.CampaignID AND cp.UserID = ?) AS HasJoined
    FROM campaign c
    LEFT JOIN user u ON c.CoordinatorID = u.UserID
    WHERE c.Status = 'active'
    ORDER BY c.StartDate ASC
");
$stmt->execute([$userId]);
$campaigns = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaigns - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main campaigns-page">

    <h1>Sustainability Campaigns</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <div class="campaigns-grid">
        <?php if (count($campaigns) === 0): ?>
            <p>No active campaigns right now. Check back soon!</p>
        <?php else: ?>
            <?php foreach ($campaigns as $c): ?>
                <div class="card campaign-card">
                    <h2><?php echo htmlspecialchars($c['Title']); ?></h2>
                    <p class="campaign-description"><?php echo htmlspecialchars($c['Description']); ?></p>

                    <div class="campaign-meta">
                        <span><?php echo htmlspecialchars($c['StartDate']); ?> – <?php echo htmlspecialchars($c['EndDate']); ?></span>
                        <?php if ($c['TargetWeight']): ?>
                            <span>Target: <?php echo htmlspecialchars($c['TargetWeight']); ?> kg</span>
                        <?php endif; ?>
                    </div>

                    <div class="campaign-meta">
                        <span><?php echo (int) $c['ParticipantCount']; ?> participants</span>
                        <?php if ($c['CoordinatorName']): ?>
                            <span>By <?php echo htmlspecialchars($c['CoordinatorName']); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($c['HasJoined'] > 0): ?>
                        <span class="status-badge status-verified">Joined</span>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="campaign_id" value="<?php echo $c['CampaignID']; ?>">
                            <button type="submit" name="join_campaign" class="btn">JOIN CAMPAIGN</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>

<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
