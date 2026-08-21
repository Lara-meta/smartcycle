<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hubId = $_POST['hub_id'] ?? '';
    $categoryId = $_POST['category_id'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $dateLogged = date('Y-m-d');

    if ($hubId === '') {
        $errors[] = 'Please select a recycling hub.';
    }
    if ($categoryId === '') {
        $errors[] = 'Please select a material category.';
    }
    if (!is_numeric($weight) || (float) $weight <= 0) {
        $errors[] = 'Please enter a valid weight greater than 0.';
    }

    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = mime_content_type($_FILES['photo']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = 'Photo must be a JPG, PNG, or WEBP image.';
        } else {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $newFileName = 'activity_' . $userId . '_' . time() . '.' . $ext;
            $destination = '../Uploads/' . $newFileName;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $photoPath = 'Uploads/' . $newFileName;
            } else {
                $errors[] = 'There was a problem uploading your photo. Please try again.';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO recycling_activity (UserID, HubID, CategoryID, Weight, Description, PhotoPath, DateLogged, Status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$userId, $hubId, $categoryId, $weight, $description, $photoPath, $dateLogged]);

        $success = 'Activity logged successfully! It will show as pending until a verifier confirms it.';
    }
}

$hubs = $conn->query("SELECT HubID, HubName FROM recycling_hub ORDER BY HubName")->fetchAll();
$categories = $conn->query("SELECT CategoryID, CategoryName FROM material_category ORDER BY CategoryName")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Activity - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>

</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main log-activity-page">

    <h1>Log Recycling Activity</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <div class="card log-activity-card">
        <form method="POST" enctype="multipart/form-data" class="profile-form">

            <label for="hub_id">Recycling Hub</label>
            <select id="hub_id" name="hub_id" required>
                <option value="">Select a hub</option>
                <?php foreach ($hubs as $hub): ?>
                    <option value="<?php echo $hub['HubID']; ?>">
                        <?php echo htmlspecialchars($hub['HubName']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="category_id">Material Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['CategoryID']; ?>">
                        <?php echo htmlspecialchars($category['CategoryName']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="weight">Weight (kg)</label>
            <input type="number" id="weight" name="weight" step="0.1" min="0.1" required>

            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" rows="3"></textarea>

            <label for="photo">Photo (optional)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg, image/png, image/webp">

            <button type="submit" class="btn">SUBMIT ACTIVITY</button>
        </form>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>

<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
