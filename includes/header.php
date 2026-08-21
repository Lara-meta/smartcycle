<?php
    session_status() === PHP_SESSION_NONE ? session_start() : null;

    $role = $_SESSION["role"] ?? '';
    $name = $_SESSION["name"] ?? 'User';
    $roleTitles = [
        'general_user' => 'General User',
        'verifier' => 'Verifier',
        'coordinator' => 'Coordinator',
        'admin' => 'Admin',
    ];
    $pageTitle = $roleTitles[$role] ?? 'Dashboard';

    $scHeaderNotifications = [];
    $scHeaderNotificationBadgeCount = 0;
    if (isset($_SESSION['user_id'])) {
        require_once __DIR__ . '/db.php';

        if ($role === 'admin') {
            $scHeaderSuspendedUserCount = (int) $conn->query(
                "SELECT COUNT(*) FROM user WHERE Status = 'Suspended'"
            )->fetchColumn();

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
                $scHeaderNotificationBadgeCount = $scHeaderPendingActivityCount;
                $scHeaderNotifications[] = [
                    'title' => 'Activities need verification',
                    'message' => $scHeaderPendingActivityCount . ' recycling activity record(s) are pending.',
                    'link' => '../verifier/verify_pending_queue.php',
                ];
            }
        } elseif ($role === 'coordinator') {
            $scHeaderActiveCampaignCount = (int) $conn->query(
                "SELECT COUNT(*) FROM campaign WHERE Status = 'active'"
            )->fetchColumn();
            $scHeaderPendingTutorialCount = (int) $conn->query(
                "SELECT COUNT(*) FROM upcycling_tutorial WHERE Status = 'Pending'"
            )->fetchColumn();
            if ($scHeaderActiveCampaignCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Active campaigns',
                    'message' => $scHeaderActiveCampaignCount . ' campaign(s) are currently active.',
                    'link' => '../coordinator/manage_campaigns.php',
                ];
            }
            if ($scHeaderPendingTutorialCount > 0) {
                $scHeaderNotifications[] = [
                    'title' => 'Tutorials need review',
                    'message' => $scHeaderPendingTutorialCount . ' tutorial(s) are waiting for curation.',
                    'link' => '../coordinator/curate_tutorials.php',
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

    if ($scHeaderNotificationBadgeCount === 0) {
        $scHeaderNotificationBadgeCount = count($scHeaderNotifications);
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
            <button type="button" class="sc-notif-btn" id="sc-notif-btn" aria-label="Notifications" aria-expanded="false" aria-controls="sc-notification-dropdown">
                &#128276;
                <?php if ($scHeaderNotificationBadgeCount > 0): ?>
                    <span class="sc-notification-badge"><?php echo $scHeaderNotificationBadgeCount; ?></span>
                <?php endif; ?>
            </button>
            <div class="sc-notification-dropdown" id="sc-notification-dropdown" role="dialog" aria-label="Notifications">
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
                <a href="../verifier/verifier_profile_settings.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'coordinator'): ?>
                <a href="../coordinator/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'admin'): ?>
                <a href="../admin/profile.php" class="sc-dropdown-link">Profile</a>
            <?php endif; ?>
            <a href="../logout.php" class="sc-dropdown-logout">Logout</a>
        </div>
    </div>
</header>
