<?php
$pageTitle = 'Create Recycling Hub';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
    $materials = trim($_POST['materials'] ?? 'Mixed');
    $latitude = filter_input(INPUT_POST, 'latitude', FILTER_VALIDATE_FLOAT);
    $longitude = filter_input(INPUT_POST, 'longitude', FILTER_VALIDATE_FLOAT);

    if ($name === '' || $location === '') {
        $error = 'Hub name and location are required.';
    } elseif ($capacity === false || $capacity < 1) {
        $error = 'Capacity must be a positive whole number.';
    } elseif ($latitude === false || $latitude < -90 || $latitude > 90) {
        $error = 'Enter a valid latitude between -90 and 90.';
    } elseif ($longitude === false || $longitude < -180 || $longitude > 180) {
        $error = 'Enter a valid longitude between -180 and 180.';
    } else {
        $insertStmt = $conn->prepare(
            "INSERT INTO recycling_hub
             (HubName, Location, Capacity, Materials, Status, Latitude, Longitude)
             VALUES (?, ?, ?, ?, 'Active', ?, ?)"
        );
        $insertStmt->execute([$name, $location, $capacity, $materials, $latitude, $longitude]);
        header('Location: manage_recycling_hubs.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle &ndash; <?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/adminn.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main">
            <h1>Create Recycling Hub</h1>
            <?php if ($error !== ''): ?>
                <div class="sc-profile-message sc-profile-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <section class="sc-profile-panel">
                <form method="POST" action="create_hub.php">
                    <div class="sc-profile-field">
                        <label for="name">Hub Name</label>
                        <input id="name" name="name" type="text" maxlength="100" required>
                    </div>
                    <div class="sc-profile-field">
                        <label for="location">Location</label>
                        <input id="location" name="location" type="text" maxlength="255" required>
                    </div>
                    <div class="sc-profile-field">
                        <label for="capacity">Capacity (kg)</label>
                        <input id="capacity" name="capacity" type="number" min="1" required>
                    </div>
                    <div class="sc-profile-field">
                        <label for="materials">Materials</label>
                        <input id="materials" name="materials" type="text" maxlength="100" value="Mixed">
                    </div>
                    <div class="sc-profile-field">
                        <label for="latitude">Latitude</label>
                        <input id="latitude" name="latitude" type="number" min="-90" max="90" step="0.00000001" required>
                    </div>
                    <div class="sc-profile-field">
                        <label for="longitude">Longitude</label>
                        <input id="longitude" name="longitude" type="number" min="-180" max="180" step="0.00000001" required>
                    </div>
                    <button class="sc-btn-save" type="submit">Create Hub</button>
                    <a class="sc-btn-revert" href="manage_recycling_hubs.php">Cancel</a>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
