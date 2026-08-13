<?php

if (session_status() === PHP_SESSION_NONE) { //check if a session is already started
    session_start();
}
$role = $_SESSION['role'] ?? ''; // null coalescing operator 
$name = $_SESSION['name'] ?? 'User';

$currentPage = basename($_SERVER['PHP_SELF']); // Get the current page name
function scNavClass($page, $currentPage) {
    return $page === $currentPage ? 'sc-nav-active' : '';
};
?>
<div class="sc-overlay" id="sc-overlay">

</div>
    <aside class="sc-sidebar" id="sc-sidebar">
        <div class="sc-sidebar-logo">
            <img src="../smartcycle2_logoF.png" alt="SmartCycle Logo" width="32" height="32">
            <span>Smart</span><span class="green">Cycle</span>
        </div>

        <nav class="sc-sidebar-nav">
            <ul>
                <?php if ($role === 'general_user'): ?>
                    <li><a href="../general_user/dashboard.php" class="<?php echo scNavClass('dashboard.php', $currentPage); ?>">Dashboard</a></li>
                    <li><a href="../general_user/log_activity.php" class="<?php echo scNavClass('log_activity.php', $currentPage); ?>">Log Activity</a></li>
                    <li><a href="../general_user/recycling_history.php" class="<?php echo scNavClass('recycling_history.php', $currentPage); ?>">Recycling History</a></li>
                    <li><a href="../general_user/upcycling_repo.php" class="<?php echo scNavClass('upcycling_repo.php', $currentPage); ?>">Upcycling Repository</a></li>
                    <li><a href="../general_user/campaigns.php" class="<?php echo scNavClass('campaigns.php', $currentPage); ?>">Campaigns</a></li>
                    <li><a href="../general_user/leaderboard.php" class="<?php echo scNavClass('leaderboard.php', $currentPage); ?>">Leaderboard</a></li>
                    <li><a href="../general_user/profile.php" class="<?php echo scNavClass('profile.php', $currentPage); ?>">Profile</a></li>
                <?php elseif ($role === 'verifier'): ?>
                    <li><a href="../verifier/dashboard.php" class="<?php echo scNavClass('dashboard.php', $currentPage); ?>">Dashboard</a></li>
                    <li><a href="../verifier/pending_queue.php" class="<?php echo scNavClass('pending_queue.php', $currentPage); ?>">Pending Queue</a></li>
                    <li><a href="../verifier/hub_inventory.php" class="<?php echo scNavClass('hub_inventory.php', $currentPage); ?>">Hub Inventory</a></li>
                    <li><a href="../verifier/reports.php" class="<?php echo scNavClass('reports.php', $currentPage); ?>">Reports</a></li>
                    <li><a href="../verifier/profile.php" class="<?php echo scNavClass('profile.php', $currentPage); ?>">Profile</a></li>
                <?php elseif ($role === 'coordinator'): ?>
                    <li><a href="../coordinator/dashboard.php" class="<?php echo scNavClass('dashboard.php',$currentPage);?>">Dashboard</a></li>
                    <li><a href="../coordinator/create_campaign.php" class="<?php echo scNavClass('create_campaign.php', $currentPage); ?>">Create Campaign</a></li>
                    <li><a href="../coordinator/manage_campaign.php" class="<?php echo scNavClass('manage_campaign.php', $currentPage); ?>">Manage Campaigns</a></li>
                    <li><a href="../coordinator/curate_tutorials.php" class="<?php echo scNavClass('curate_tutorials.php', $currentPage); ?>">Curate Tutorials</a></li>
                    <li><a href="../coordinator/impact_summary.php" class="<?php echo scNavClass('impact_summary.php', $currentPage); ?>">Impact Summary</a></li>
                    <li><a href="../coordinator/analytics.php" class="<?php echo scNavClass('analytics.php', $currentPage); ?>">Analytics</a></li>
                    <li><a href="../coordinator/profile.php" class="<?php echo scNavClass('profile.php', $currentPage); ?>">Profile</a></li>
                <?php elseif ($role === 'admin'): ?>
                    <li><a href="../admin/users.php" class="<?php echo scNavClass('users.php', $currentPage); ?>">Manage Users</a></li>
                    <li><a href="../admin/material_categories.php" class="<?php echo scNavClass('material_categories.php', $currentPage); ?>">Material Categories</a></li>
                    <li><a href="../admin/moderate_tutorials.php" class="<?php echo scNavClass('moderate_tutorials.php', $currentPage); ?>">Moderate Tutorials</a></li>
                    <li><a href="../admin/manage_recycling_hubs.php" class="<?php echo scNavClass('manage_recycling_hubs.php', $currentPage); ?>">Manage Hubs</a></li>
                    <li><a href="../admin/system_analytics_dashboard.php" class="<?php echo scNavClass('system_analytics_dashboard.php', $currentPage); ?>">System Analytics</a></li>
                    <li><a href="../admin/system_settings.php" class="<?php echo scNavClass('system_settings.php', $currentPage); ?>">Settings</a></li>
                <?php else: ?>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../about.php">About</a></li>
                    <li><a href="../login.php">Login</a></li>
                    <li><a href="../register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="sc-sidebar-footer">
                <p>Hi, <?php echo htmlspecialchars($name); ?>!</p>
            </div>
        <?php endif; ?>
    </aside>

