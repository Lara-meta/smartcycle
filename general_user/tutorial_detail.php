<?php


require_once '../includes/session.php';
requireRole('general_user');

require_once '../includes/db.php';

$userId = $_SESSION['user_id'];
$tutorialId = $_GET['id'] ?? '';

if (!is_numeric($tutorialId)) {
    header('Location: upcycling_repo.php');
    exit;
}

$stmt = $conn->prepare("
    SELECT ut.TutorialID, ut.Title, ut.Description, ut.DifficultyLevel, ut.EstimatedTimeMinutes, ut.DateSubmitted, u.Name AS AuthorName
    FROM upcycling_tutorial ut
    JOIN user u ON ut.UserID = u.UserID
    WHERE ut.TutorialID = ? AND ut.Status = 'approved'
");
$stmt->execute([$tutorialId]);
$tutorial = $stmt->fetch();

if (!$tutorial) {
    header('Location: upcycling_repo.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $commentText = trim($_POST['comment_text'] ?? '');
    $rating = $_POST['rating'] ?? '';

    if ($commentText === '') {
        $errors[] = 'Please write a comment.';
    }
    if (!is_numeric($rating) || $rating < 1 || $rating > 5) {
        $errors[] = 'Please select a rating from 1 to 5.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO tutorial_comment (TutorialID, UserID, CommentText, Rating, DatePosted)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$tutorialId, $userId, $commentText, $rating]);
        header('Location: tutorial_detail.php?id=' . $tutorialId);
        exit;
    }
}

$stmt = $conn->prepare("
    SELECT tc.CommentText, tc.Rating, tc.DatePosted, u.Name AS CommenterName
    FROM tutorial_comment tc
    JOIN user u ON tc.UserID = u.UserID
    WHERE tc.TutorialID = ?
    ORDER BY tc.DatePosted DESC
");
$stmt->execute([$tutorialId]);
$comments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tutorial['Title']); ?> - SmartCycle</title>

    <link rel="stylesheet" href="../css/style.css"/>
    <link rel="stylesheet" href="../css/general-user.css?v=<?php echo filemtime(__DIR__ . '/../css/general-user.css'); ?>"/>
</head>
<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>

<main class="sc-main tutorial-detail-page">

    <a href="upcycling_repo.php" class="back-link">&larr; Back to Tutorials</a>

    <div class="card">
        <span class="status-badge status-<?php echo htmlspecialchars($tutorial['DifficultyLevel']); ?>">
            <?php echo htmlspecialchars(ucfirst($tutorial['DifficultyLevel'])); ?>
        </span>
        <h1><?php echo htmlspecialchars($tutorial['Title']); ?></h1>
        <div class="tutorial-meta">
            <span>By <?php echo htmlspecialchars($tutorial['AuthorName']); ?></span>
            <span><?php echo (int) $tutorial['EstimatedTimeMinutes']; ?> min</span>
            <span><?php echo htmlspecialchars($tutorial['DateSubmitted']); ?></span>
        </div>
        <p class="tutorial-full-description"><?php echo nl2br(htmlspecialchars($tutorial['Description'])); ?></p>
    </div>

    <div class="card">
        <h2>Comments &amp; Ratings</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="profile-form">
            <label for="rating">Your Rating</label>
            <select id="rating" name="rating" required>
                <option value="">Select a rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Below Average</option>
                <option value="1">1 - Poor</option>
            </select>

            <label for="comment_text">Your Comment</label>
            <textarea id="comment_text" name="comment_text" rows="3" required></textarea>

            <button type="submit" name="submit_comment" class="btn">POST COMMENT</button>
        </form>

        <div class="comment-list">
            <?php if (count($comments) === 0): ?>
                <p>No comments yet. Be the first to share your thoughts!</p>
            <?php else: ?>
                <?php foreach ($comments as $c): ?>
                    <div class="comment-item">
                        <div class="comment-header">
                            <strong><?php echo htmlspecialchars($c['CommenterName']); ?></strong>
                            <span class="comment-rating"><?php echo str_repeat('★', (int) $c['Rating']); ?></span>
                        </div>
                        <p><?php echo htmlspecialchars($c['CommentText']); ?></p>
                        <span class="comment-date"><?php echo htmlspecialchars($c['DatePosted']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
</div>
</div>

<script src="../js/main.js"></script>
<script src="../js/general_user.js"></script>

</body>
</html>
