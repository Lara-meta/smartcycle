<?php

if (session_status() === PHP_SESSION_NONE) { //check if a session is already started
    session_start();
}
$role = $_SESSION['role'] ?? ''; // null coalescing operator 
$name = $_SESSION['name'] ?? 'User';

?>
<div class="sc-overlay" id="sc-overlay">

</div>
    <aside class="sc-sidebar" id="sc-sidebar">
        <div class="sc-sidebar-logo">
            <img src="smartcycle_logoF.png" alt="SmartCycle Logo" width="32" height="32">
            <span>Smart</span><span class="green">Cycle</span>
        </div>
        <nav class="sc-sidebar-nav">
            <ul>
                <?php if ($role === 'general_user'): ?>
                    <li><a href="/smartcycle/general_user/dashboard.php">Dashboard</a></li>
                    <li><a href="/smartcycle/general_user/log_activity.php">Log Activity</a></li>
                    <li><a href="/smartcycle/general_user/recycling_history.php">Recycling History</a></li>
                    <li><a href="/smartcycle/general_user/upcycling_repo.php">Upcycling Repository</a></li>
                    <li><a href="/smartcycle/general_user/campaigns.php">Campaigns</a></li>
                    <li><a href="/smartcycle/general_user/leaderboard.php">Leaderboard</a></li>
                    <li><a href="/smartcycle/general_user/profile.php">Profile</a></li>
                <?php elseif ($role === 'verifier'): ?>
                    <li><a href="/smartcycle/verifier/dashboard.php">Dashboard</a></li>
                    <li><a href="/smartcycle/verifier/pending_queue.php">Pending Queue</a></li>
                    <li><a href="/smartcycle/verifier/hub_inventory.php">Hub Inventory</a></li>
                    <li><a href="/smartcycle/verifier/reports.php">Reports</a></li>
                    <li><a href="/smartcycle/verifier/profile.php">Profile</a></li>
                <?php elseif ($role === 'coordinator'): ?>
                    <li><a href="/smartcycle/coordinator/dashboard.php">Dashboard</a></li>
                    <li><a href="/smartcycle/coordinator/create_campaign.php">Create Campaign</a></li>
                    <li><a href="/smartcycle/coordinator/manage_campaign.php">Manage Campaigns</a></li>
                    <li><a href="/smartcycle/coordinator/curate_tutorials.php">Curate Tutorials</a></li>
                    <li><a href="/smartcycle/coordinator/impact_summary.php">Impact Summary</a></li>
                    <li><a href="/smartcycle/coordinator/analytics.php">Analytics</a></li>
                    <li><a href="/smartcycle/coordinator/profile.php">Profile</a></li>
                <?php elseif ($role === 'admin'): ?>
                    <li><a href="/smartcycle/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="/smartcycle/admin/manage_users.php">Manage Users</a></li>
                    <li><a href="/smartcycle/admin/material_categories.php">Material Categories</a></li>
                    <li><a href="/smartcycle/admin/moderate_tutorials.php">Moderate Tutorials</a></li>
                    <li><a href="/smartcycle/admin/manage_hubs.php">Manage Hubs</a></li>
                    <li><a href="/smartcycle/admin/system_analytics.php">System Analytics</a></li>
                    <li><a href="/smartcycle/admin/settings.php">Settings</a></li>
                <?php else: ?>
                    <li><a href="/smartcycle/index.php">Home</a></li>
                    <li><a href="/smartcycle/about.php">About</a></li>
                    <li><a href="/smartcycle/login.php">Login</a></li>
                    <li><a href="/smartcycle/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="sc-sidebar-footer">
                <p>Hi, <?php echo htmlspecialchars($name); ?>!</p>
            </div>
        <?php endif; ?>
    </aside>

