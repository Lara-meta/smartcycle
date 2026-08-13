<?php
    session_status() === PHP_SESSION_NONE ? session_start() : null;

    $role = $_SESSION["role"] ?? ''; // null coalescing operator
    $name = $_SESSION["name"] ?? 'User';
    $pageTitle = $_SESSION["page_title"] ?? 'Dashboard';

    $scHeaderNotifications = [];
    if (isset($_SESSION['user_id'])) {
        require_once __DIR__ . '/db.php';

        if ($role === 'admin') {
            $scHeaderPendingTutorialCount = (int) $conn->query(
                "SELECT COUNT(*) FROM upcycling_tutorial WHERE Status = 'Pending'"
            )->fetchColumn();
            $scHeaderSuspendedUserCount = (int) $conn->query(
                "SELECT COUNT(*) FROM user WHERE Status = 'Suspended'"
            )->fetchColumn();

            if ($scHeaderPendingTutorialCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Tutorials need review',
                    'message' => $scHeaderPendingTutorialCount . ' tutorial(s) are waiting for moderation.',
                    'link' => '../admin/moderate_tutorials.php',
                ];
            }
            if ($scHeaderSuspendedUserCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Suspended users',
                    'message' => $scHeaderSuspendedUserCount . ' account(s) are currently suspended.',
                    'link' => '../admin/users.php',
                ];
            }
        } elseif ($role === 'verifier') {
            $scHeaderPendingActivityCount = (int) $conn->query(
                "SELECT COUNT(*) FROM recycling_activity WHERE Status = 'pending'"
            )->fetchColumn();
            if ($scHeaderPendingActivityCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Activities need verification',
                    'message' => $scHeaderPendingActivityCount . ' recycling activity record(s) are pending.',
                    'link' => '../verifier/pending_queue.php',
                ];
            }
        } elseif ($role === 'coordinator') {
            $scHeaderActiveCampaignCount = (int) $conn->query(
                "SELECT COUNT(*) FROM campaign WHERE Status = 'active'"
            )->fetchColumn();
            if ($scHeaderActiveCampaignCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Active campaigns',
                    'message' => $scHeaderActiveCampaignCount . ' campaign(s) are currently active.',
                    'link' => '../coordinator/manage_campaign.php',
                ];
            }
        } elseif ($role === 'general_user') {
            $scHeaderActivityStmt = $conn->prepare(
                "SELECT Status, COUNT(*) AS Total
                 FROM recycling_activity
                 WHERE UserID = ? AND Status IN ('pending', 'rejected')
                 GROUP BY Status"
            );
            $scHeaderActivityStmt->execute([$_SESSION['user_id']]);
            foreach ($scHeaderActivityStmt->fetchAll(PDO::FETCH_ASSOC) as $scHeaderActivityStatus) {
                $scHeaderStatusLabel = ucfirst($scHeaderActivityStatus['Status']);
                $scHeaderNotifications[] = [
                    'title' => $scHeaderStatusLabel . ' recycling activities',
                    'message' => $scHeaderActivityStatus['Total'] . ' activity record(s) are ' . strtolower($scHeaderStatusLabel) . '.',
                    'link' => '../general_user/recycling_history.php',
                ];
            }
        }
    }
?>

<header class="sc-topbar">
    <div class="sc-topbar-left">
        <button class="sc-hamburger" id="sc-hamburger" aria-label="Open menu">&#9776;
        </button>
        <h1 class="sc-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
    </div>
    <div class="sc-topbar-right">
        <div class="sc-notification-wrapper">
            <button class="sc-notif-btn" id="sc-notif-btn" aria-label="Notifications" aria-expanded="false">
                &#128276;
                <?php if (count($scHeaderNotifications) > 0): ?>
                    <span class="sc-notification-badge"><?php echo count($scHeaderNotifications); ?></span>
                <?php endif; ?>
            </button>
            <div class="sc-notification-dropdown" id="sc-notification-dropdown">
                <div class="sc-notification-header">
                    <strong>Notifications</strong>
                    <span><?php echo count($scHeaderNotifications); ?> new</span>
                </div>
                <?php if (empty($scHeaderNotifications)): ?>
                    <p class="sc-notification-empty">You're all caught up.</p>
                <?php else: ?>
                    <div class="sc-notification-list">
                        <?php foreach ($scHeaderNotifications as $scHeaderNotification): ?>
                            <a class="sc-notification-item" href="<?php echo htmlspecialchars($scHeaderNotification['link']); ?>">
                                <span class="sc-notification-dot"></span>
                                <span>
                                    <strong><?php echo htmlspecialchars($scHeaderNotification['title']); ?></strong>
                                    <small><?php echo htmlspecialchars($scHeaderNotification['message']); ?></small>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <span class="sc-topbar-divider"></span>
        <button class="sc-profile-btn" id="sc-profile-btn" aria-label="Profile menu">
            <?php echo htmlspecialchars(strtoupper(substr($name, 0, 1))); ?>
        </button>
        <div class="sc-profile-dropdown" id="sc-profile-dropdown">
            <p class="sc-dropdown-name">Hi, <?php echo htmlspecialchars($name); ?>!</p>
            <p class="sc-dropdown-role"><?php echo ucwords(str_replace('_', ' ', $role)); ?></p>
            <hr>
            <?php if ($role === 'general_user'): ?>
                <a href="../general_user/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'verifier'): ?>
                <a href="../verifier/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'coordinator'): ?>
                <a href="../coordinator/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'admin'): ?>
                <a href="../admin/profile.php" class="sc-dropdown-link">Profile</a>
            <?php endif; ?>
            <a href="../logout.php" class="sc-dropdown-logout">Logout</a>
        </div>
    </div>
</header>
