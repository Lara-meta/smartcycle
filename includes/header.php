<?php
    session_status() === PHP_SESSION_NONE ? session_start() : null;

    $role = $_SESSION["role"] ?? ''; // null coalescing operator
    $name = $_SESSION["name"] ?? 'User';
    $pageTitle = $_SESSION["page_title"] ?? 'Dashboard';
?>

<header class="sc-topbar">
    <div class="sc-topbar-left">
        <button class="sc-hamburger" id="sc-hamburger" aria-label="Open menu">&#9776;
        </button>
        <h1 class="sc-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
    </div>
    <div class="sc-topbar-right">
        <button class="sc-notif-btn" id="sc-notif-btn" aria-label="Notifications">&#128276;
        </button>
        <span class="sc-topbar-divider"></span>
        <button class="sc-profile-btn" id="sc-profile-btn" aria-label="Profile menu" ><?php echo strtoupper(substr($name, 0, 1)); ?></button>
        <div class="sc-profile-dropdown" id="sc-profile-dropdown">
            <p class="sc-dropdown-name">Hi, <?php echo htmlspecialchars($name); ?>!</p>
            <p class="sc-dropdown-role"><?php echo ucwords(str_replace('_', ' ', $role)); ?></p>
            <hr>
            <?php if ($role === 'general_user'): ?>
                <a href="/smartcycle/general_user/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'verifier'): ?>
                <a href="/smartcycle/verifier/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'coordinator'): ?>
                <a href="/smartcycle/coordinator/profile.php" class="sc-dropdown-link">Profile</a>
            <?php elseif ($role === 'admin'): ?>
                <a href="/smartcycle/admin/profile.php" class="sc-dropdown-link">Profile</a>
            <?php endif; ?>
            <a href="/smartcycle/logout.php" class="sc-dropdown-logout">Logout</a>
        </div>
    </div>
</header>