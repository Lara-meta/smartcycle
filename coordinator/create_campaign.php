<?php
include 'auth_coordinator.php';
include '../includes/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    $targetWeight = floatval($_POST['target_weight']);
    $coordinatorID = $_SESSION['user_id']; 

    
    $stmt = $conn->prepare("INSERT INTO campaign (CoordinatorID, Title, Description, StartDate, EndDate, TargetWeight, Status) VALUES (?, ?, ?, ?, ?, ?, 'active')");

    if ($stmt->execute([$coordinatorID, $title, $description, $startDate, $endDate, $targetWeight])) {
        $message = "Campaign created successfully!";
    } else {
        $message = "Error creating campaign. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Campaign - SmartCycle</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/coordinator.css">
</head>

<body>
<div class="sc-layout">
<?php include '../includes/sidebar.php'; ?>
<div class="sc-content-wrapper">
<?php include '../includes/header.php'; ?>
<main class="sc-main">
<div class="sc-container">
    <div class="sc-page-header">
        <div>
            <div class="sc-page-title">Campaign Creator Console</div>
            <div class="sc-subtitle">Set up a new sustainability challenge for the campus.</div>
        </div>
    </div>

    <?php if (!empty($message)): ?>
        <div class="sc-panel" style="border-left: 5px solid #1e4d2b; margin-bottom: 1.5rem;">
            <b><?php echo htmlspecialchars($message); ?></b>
        </div>
    <?php endif; ?>

    <div class="sc-campaign-layout">

        
        <div class="sc-step-tracker">
            <div class="sc-step-tracker-title">Campaign Lifecycle</div>
            <div class="sc-step active">
                <div class="sc-step-dot"></div>
                <div>
                    <div class="sc-step-label">Step 1: Intake</div>
                    <div class="sc-step-sub">Define the campaign details below</div>
                </div>
            </div>
            <div class="sc-step">
                <div class="sc-step-dot"></div>
                <div>
                    <div class="sc-step-label">Step 2: Active</div>
                    <div class="sc-step-sub">Participants join & log recycling</div>
                </div>
            </div>
            <div class="sc-step">
                <div class="sc-step-dot"></div>
                <div>
                    <div class="sc-step-label">Step 3: Verification</div>
                    <div class="sc-step-sub">Submissions verified by a verifier</div>
                </div>
            </div>
            <div class="sc-step">
                <div class="sc-step-dot"></div>
                <div>
                    <div class="sc-step-label">Step 4: Completion</div>
                    <div class="sc-step-sub">Mark completed once target is hit</div>
                </div>
            </div>
        </div>

        
        <div class="sc-form-card">
            <h2 style="margin-bottom: 1.5rem; color: #1e4d2b;">New Recycling Initiative</h2>

            <form method="POST" action="create_campaign.php" id="sc-campaign-form">
                <div class="sc-form-group">
                    <label>Campaign Title</label>
                    <input type="text" name="title" required>
                </div>

                <div class="sc-form-group">
                    <label>Description / Rules</label>
                    <textarea name="description" rows="4" required></textarea>
                </div>

            <div class="sc-form-row">
                <div class="sc-form-group">
                    <label>Start Date</label>
                    <input type="date" id="start_date" name="start_date" required>
                </div>

                <div class="sc-form-group">
                    <label>End Date</label>
                    <input type="date" id="end_date" name="end_date" required>
                </div>

                <div class="sc-form-group">
                    <label>Target Weight Goal (kg)</label>
                    <input type="number" step="0.01" name="target_weight" required>
                </div>
            </div>

                <button type="submit" class="sc-btn sc-btn-primary">Launch New Campaign</button>
            </form>
        </div>

        
        <div class="sc-campaign-side">
            <div class="sc-panel">
                <div class="sc-panel-title">Quick Links</div>
                <ul class="sc-quicklink-list">
                    <li><a href="manage_campaigns.php">Manage Existing Campaigns <span>›</span></a></li>
                    <li><a href="dashboard.php">Back to Dashboard <span>›</span></a></li>
                    <li><a href="impact_summary.php">View Impact Summary <span>›</span></a></li>
                </ul>
            </div>
        </div>

    </div>
</div>
</main>
<?php include '../includes/footer.php'; ?>
</div>
</div>
<script src="../js/main.js"></script>
<script src="../js/coordinator.js"></script>
</body>
</html>
