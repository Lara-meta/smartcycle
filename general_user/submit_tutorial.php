<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $difficulty = $_POST['difficulty'] ?? '';
    $estimatedTime = $_POST['estimated_time'] ?? '';

    if ($title === '') {
        $errors[] = 'Please enter a title.';
    }
    if ($description === '') {
        $errors[] = 'Please enter a description.';
    }
    if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
        $errors[] = 'Please select a difficulty level.';
    }
    if (!is_numeric($estimatedTime) || (int) $estimatedTime <= 0) {
        $errors[] = 'Please enter a valid estimated time in minutes.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO upcycling_tutorial (UserID, Title, Description, DifficultyLevel, EstimatedTimeMinutes, DateSubmitted, Status)
            VALUES (?, ?, ?, ?, ?, CURDATE(), 'pending')
        ");
        $stmt->execute([$userId, $title, $description, $difficulty, $estimatedTime]);

        $success = 'Tutorial submitted! It will appear in the repository once approved.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit a Tutorial - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main log-activity-page">

    <h1>Submit a Tutorial</h1>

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
        <form method="POST" class="profile-form">

            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required></textarea>

            <label for="difficulty">Difficulty Level</label>
            <select id="difficulty" name="difficulty" required>
                <option value="">Select a difficulty</option>
                <option value="easy">Easy</option>
                <option value="medium">Medium</option>
                <option value="hard">Hard</option>
            </select>

            <label for="estimated_time">Estimated Time (minutes)</label>
            <input type="number" id="estimated_time" name="estimated_time" min="1" required>

            <button type="submit" class="btn">SUBMIT TUTORIAL</button>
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
