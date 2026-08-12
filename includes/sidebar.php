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
            <img src="../smartcycle2_logoF.png" alt="SmartCycle Logo" width="32" height="32">
            <span>Smart</span><span class="green">Cycle</span>
        </div>
        <nav class="sc-sidebar-nav">
            <ul>
                <?php if ($role === 'general_user'): ?>
                    <li><a href="../general_user/dashboard.php">Dashboard</a></li>
                    <li><a href="../general_user/log_activity.php">Log Activity</a></li>
                    <li><a href="../general_user/recycling_history.php">Recycling History</a></li>
                    <li><a href="../general_user/upcycling_repo.php">Upcycling Repository</a></li>
                    <li><a href="../general_user/campaigns.php">Campaigns</a></li>
                    <li><a href="../general_user/leaderboard.php">Leaderboard</a></li>
                    <li><a href="../general_user/profile.php">Profile</a></li>
                <?php elseif ($role === 'verifier'): ?>
                    <li><a href="../verifier/dashboard.php">Dashboard</a></li>
                    <li><a href="../verifier/pending_queue.php">Pending Queue</a></li>
                    <li><a href="../verifier/hub_inventory.php">Hub Inventory</a></li>
                    <li><a href="../verifier/reports.php">Reports</a></li>
                    <li><a href="../verifier/profile.php">Profile</a></li>
                <?php elseif ($role === 'coordinator'): ?>
                    <li><a href="../coordinator/dashboard.php">Dashboard</a></li>
                    <li><a href="../coordinator/create_campaign.php">Create Campaign</a></li>
                    <li><a href="../coordinator/manage_campaign.php">Manage Campaigns</a></li>
                    <li><a href="../coordinator/curate_tutorials.php">Curate Tutorials</a></li>
                    <li><a href="../coordinator/impact_summary.php">Impact Summary</a></li>
                    <li><a href="../coordinator/analytics.php">Analytics</a></li>
                    <li><a href="../coordinator/profile.php">Profile</a></li>
                <?php elseif ($role === 'admin'): ?>
                    <li><a href="../admin/dashboard.php">Dashboard</a></li>
                    <li><a href="../admin/users.php">Manage Users</a></li>
                    <li><a href="../admin/material_categories.php">Material Categories</a></li>
                    <li><a href="../admin/moderate_tutorials.php">Moderate Tutorials</a></li>
                    <li><a href="../admin/manage_hubs.php">Manage Hubs</a></li>
                    <li><a href="../admin/system_analytics.php">System Analytics</a></li>
                    <li><a href="../admin/settings.php">Settings</a></li>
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

