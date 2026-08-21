<?php
$pageTitle = 'Edit Recycling Hub';
require_once '../includes/session.php';
requireRole('admin');
require_once '../includes/db.php';

$hubId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'hub_id', FILTER_VALIDATE_INT);
$error = '';

if (!$hubId) {
    header('Location: manage_recycling_hubs.php');
    exit();
}

$stmt = $conn->prepare('SELECT * FROM recycling_hub WHERE HubID = ?');
$stmt->execute([$hubId]);
$hub = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hub) {
    header('Location: manage_recycling_hubs.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['hub_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
    $materials = trim($_POST['materials'] ?? '');
    $status = $_POST['status'] ?? '';
    $latitude = filter_var($_POST['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
    $longitude = filter_var($_POST['longitude'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($name === '' || $location === '' || $materials === '' || $capacity === false || $capacity <= 0) {
        $error = 'Complete all required fields with valid values.';
    } elseif (!in_array($status, ['Active', 'Inactive'], true)
        || $latitude === false || $latitude < -90 || $latitude > 90
        || $longitude === false || $longitude < -180 || $longitude > 180) {
        $error = 'Enter a valid status, latitude, and longitude.';
    } else {
        $update = $conn->prepare('UPDATE recycling_hub SET HubName = ?, Location = ?, Capacity = ?, Materials = ?, Status = ?, Latitude = ?, Longitude = ? WHERE HubID = ?');
        $update->execute([$name, $location, $capacity, $materials, $status, $latitude, $longitude, $hubId]);
        header('Location: manage_recycling_hubs.php');
        exit();
    }

    $hub = array_merge($hub, ['HubName' => $name, 'Location' => $location, 'Capacity' => $capacity, 'Materials' => $materials, 'Status' => $status, 'Latitude' => $latitude, 'Longitude' => $longitude]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle – Edit Recycling Hub</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/adminn.css">
</head>
<body>
<div class="sc-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="sc-content-wrapper">
        <?php include '../includes/header.php'; ?>
        <main class="sc-main sc-edit-page sc-edit-hub-page">
            <section class="sc-settings-card">
                <h1>Edit Recycling Hub</h1>
                <?php if ($error !== ''): ?><p class="sc-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
                <form method="POST" action="edit_hub.php?id=<?php echo (int) $hubId; ?>" class="sc-settings-form">
                    <input type="hidden" name="hub_id" value="<?php echo (int) $hubId; ?>">
                    <label>Hub Name<input type="text" name="hub_name" value="<?php echo htmlspecialchars($hub['HubName']); ?>" required></label>
                    <label>Location<input type="text" name="location" value="<?php echo htmlspecialchars($hub['Location']); ?>" required></label>
                    <label>Capacity (kg)<input type="number" name="capacity" min="1" step="1" value="<?php echo htmlspecialchars((string) $hub['Capacity']); ?>" required></label>
                    <label>Materials<input type="text" name="materials" value="<?php echo htmlspecialchars($hub['Materials'] ?? ''); ?>" required></label>
                    <label>Status<select name="status"><option value="Active" <?php echo $hub['Status'] === 'Active' ? 'selected' : ''; ?>>Active</option><option value="Inactive" <?php echo $hub['Status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
                    <label>Latitude<input type="number" name="latitude" min="-90" max="90" step="0.00000001" value="<?php echo htmlspecialchars((string) $hub['Latitude']); ?>" required></label>
                    <label>Longitude<input type="number" name="longitude" min="-180" max="180" step="0.00000001" value="<?php echo htmlspecialchars((string) $hub['Longitude']); ?>" required></label>
                    <div class="sc-form-actions"><button class="sc-btn-save" type="submit">Save Changes</button><a class="sc-btn-revert" href="manage_recycling_hubs.php">Cancel</a></div>
                </form>
            </section>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
