<?php
    $pageTitle = 'Recycling Hub Management';
    require_once '../includes/session.php';
    requireRole('admin');
    require_once '../includes/db.php';
    $systemSettings = include __DIR__ . '/systemsettings_data.php';
    $hubMapEnabled = !empty($systemSettings['hub_map']);

    if (isset($_POST['action']) && isset($_POST['hub_id'])) {
        $newStatus = $_POST['action'] === 'deactivate' ? 'Inactive' : 'Active';
        $stmt = $conn->prepare("UPDATE recycling_hub SET Status = ? WHERE HubID = ?");
        $stmt->execute([$newStatus, $_POST['hub_id']]);
        header("Location: ../admin/manage_recycling_hubs.php");
        exit();
    }    
$search = $_GET['search'] ?? '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT * FROM recycling_hub WHERE HubName LIKE ? OR Location LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $conn->prepare("SELECT * FROM recycling_hub");
    $stmt->execute();
}
$hubs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCycle – <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/adminn.css">
    <?php if ($hubMapEnabled): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <?php endif; ?>
</head>
<body>
<div class="sc-layout">

    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">

        <?php include '../includes/header.php'; ?>

        <main class="sc-main">

            <h1>Recycling Hub Management</h1>

            <form method="GET" class="sc-search-bar">
                <input type="text"
                       name="search"
                       placeholder="Search Hub's name or location..."
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>

            <?php if ($hubMapEnabled): ?>
                <div class="sc-map-section">
                    <div class="sc-map-header">
                        <h2>Recycling Hub Location</h2>
                        <select id="material-filter" class="sc-map-filter">
                            <option value="">All Materials</option>
                            <option value="Plastic">Plastic</option>
                            <option value="Aluminium">Aluminium</option>
                            <option value="Paper">Paper</option>
                            <option value="Glass">Glass</option>
                            <option value="Metal">Metal</option>
                        </select>
                    </div>
                    <div id="sc-map" class="sc-map-canvas"></div>
                </div>
                <script>
                    const hubData = <?php echo json_encode($hubs); ?>;
                </script>
            <?php endif; ?>
                

            <div class="sc-hub-list">
                <h2>Recycling Hub List</h2>
                <table class="sc-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Materials</th>
                            <th>Capacity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($hubs)): ?>
                            <?php foreach ($hubs as $hub): ?>
                                <tr>
                                    <td>H<?php echo str_pad($hub['HubID'], 2, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($hub['HubName']); ?></td>
                                    <td><?php echo htmlspecialchars($hub['Location']); ?></td>
                                    <td><?php echo htmlspecialchars($hub['Materials'] ?? 'Mixed'); ?></td>
                                    <td><?php echo $hub['Capacity']; ?> kg</td>
                                    <td class="sc-table-actions">
                                        <a href="edit_hub.php?id=<?php echo (int) $hub['HubID']; ?>"
                                           class="sc-btn-edit">Edit</a>
                                        <form method="POST" class="sc-inline-form">
                                            <input type="hidden" name="hub_id" value="<?php echo $hub['HubID']; ?>">
                                            <input type="hidden" name="action"
                                                   value="<?php echo ($hub['Status'] ?? 'Active') === 'Active' ? 'deactivate' : 'activate'; ?>">
                                            <button type="submit"
                                                    class="<?php echo ($hub['Status'] ?? 'Active') === 'Active' ? 'sc-btn-deactivate' : 'sc-btn-activate'; ?>">
                                                <?php echo ($hub['Status'] ?? 'Active') === 'Active' ? 'Deactivate' : 'Activate'; ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="sc-empty-cell">
                                    No hubs found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="sc-create-btn-wrapper">
                    <a href="../admin/create_hub.php" class="sc-btn-create">
                        Create a new Hub
                    </a>
                </div>
            </div>

        </main>

        <?php include '../includes/footer.php'; ?>
    </div>
</div>

<script src="../js/main.js"></script>
<script src="../js/admin.js"></script>
</body>
</html>
