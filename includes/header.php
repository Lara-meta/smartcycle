<?php

if (session_status() === PHP_SESSION_NONE) { //check if a session is already started
    session_start();
}
$role = $_SESSION['role'] ?? ''; // null coalescing operator 
$name = $_SESSION['name'] ?? 'User';

?>
<header>
    <nav class="sc-topbar">
        <div class="sc-topbar-left">
            <button class="sc-hamburger" id="sc-hamburger">&#9776; </button>
            <h1><?php echo $pageTitle ?></h1>
        </div>
        <div class="sc-topbar-right">
            <button class="sc-notification" id="sc-notification">&#128276;</button>
            <button class="sc-user" id="sc-user"><a href="../<?php $role ?>/dashboard"><?php echo $name; ?></a></button>
        </div>
    </nav>
</header>
