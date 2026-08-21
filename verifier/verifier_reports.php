<?php

require_once '../includes/session.php';
requireRole('verifier');
require_once '../includes/db.php';

$dateRange   = $_GET['date_range'] ?? 'this_month';
$material    = $_GET['material'] ?? 'all';
$reportType  = $_GET['report_type'] ?? 'daily_summary';

$allowedRanges = ['this_week', 'this_month', 'last_month'];
if (!in_array($dateRange, $allowedRanges, true)) {
    $dateRange = 'this_month';
}
if (!in_array($reportType, ['daily_summary', 'detailed_breakdown'], true)) {
    $reportType = 'daily_summary';
}

$today = new DateTimeImmutable('today');
if ($dateRange === 'this_week') {
    $startDate = $today->modify('monday this week');
    $endDate = $today;
} elseif ($dateRange === 'last_month') {
    $startDate = $today->modify('first day of last month');
    $endDate = $today->modify('last day of last month');
} else {
    $startDate = $today->modify('first day of this month');
    $endDate = $today;
}

$categories = $conn->query(
    "SELECT CategoryID, CategoryName FROM material_category WHERE Status = 'Active' ORDER BY CategoryName"
)->fetchAll(PDO::FETCH_ASSOC);
$categoryIds = array_map('strval', array_column($categories, 'CategoryID'));
if ($material !== 'all' && !in_array((string) $material, $categoryIds, true)) {
    $material = 'all';
}

$where = "LOWER(ra.Status) = 'verified' AND ra.DateLogged BETWEEN ? AND ?";
$params = [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')];
if ($material !== 'all') {
    $where .= ' AND ra.CategoryID = ?';
    $params[] = (int) $material;
}

if ($reportType === 'detailed_breakdown') {
    $chartSql = "SELECT mc.CategoryName AS label, COALESCE(SUM(ra.Weight), 0) AS total
                 FROM recycling_activity ra
                 INNER JOIN material_category mc ON mc.CategoryID = ra.CategoryID
                 WHERE $where
                 GROUP BY mc.CategoryID, mc.CategoryName
                 ORDER BY mc.CategoryName";
} else {
    $chartSql = "SELECT DATE_FORMAT(ra.DateLogged, '%Y-%m-%d') AS label, COALESCE(SUM(ra.Weight), 0) AS total
                 FROM recycling_activity ra
                 WHERE $where
                 GROUP BY ra.DateLogged
                 ORDER BY ra.DateLogged";
}
$chartStmt = $conn->prepare($chartSql);
$chartStmt->execute($params);
$chartRows = $chartStmt->fetchAll(PDO::FETCH_ASSOC);
$chartLabels = array_column($chartRows, 'label');
$chartData = array_map('floatval', array_column($chartRows, 'total'));

$recentStmt = $conn->query(
    "SELECT ra.ActivityID, u.Name, mc.CategoryName, ra.Weight, ra.VerifiedDate
     FROM recycling_activity ra
     INNER JOIN user u ON u.UserID = ra.UserID
     INNER JOIN material_category mc ON mc.CategoryID = ra.CategoryID
     WHERE LOWER(ra.Status) = 'verified'
     ORDER BY ra.VerifiedDate DESC, ra.ActivityID DESC
     LIMIT 5"
);
$recentVerified = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifier Reports</title>
    
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/verifier-activity.css?v=<?php echo filemtime(__DIR__ . '/../css/verifier-activity.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sc-layout">

    <?php include '../includes/sidebar.php'; ?>

    <div class="sc-content-wrapper">

        <?php include '../includes/header.php'; ?>

        <div class="sc-main app-frame verifier-page">

            <div class="app-body">
                <main class="reports-dashboard">

                    <aside class="filter-panel">
                        <div class="panel-header">
                            <i class="fa-solid fa-sliders"></i> Report Controls
                        </div>
                        <form method="get" action="verifier_reports.php" id="reportsFilterForm">
                            
                            <div class="filter-group">
                                <label for="dateRangeSelect">
                                    <i class="fa-regular fa-calendar"></i> Date Range
                                </label>
                                <select id="dateRangeSelect" name="date_range" class="sc-select">
                                    <option value="this_week" <?= $dateRange === 'this_week' ? 'selected' : '' ?>>This Week</option>
                                    <option value="this_month" <?= $dateRange === 'this_month' ? 'selected' : '' ?>>This Month</option>
                                    <option value="last_month" <?= $dateRange === 'last_month' ? 'selected' : '' ?>>Last Month</option>
                                </select>
                            </div>

                            <br>

                            <div class="filter-group">
                                <label for="materialSelect">
                                    <i class="fa-solid fa-filter"></i> Material Category
                                </label>
                                <select id="materialSelect" name="material" class="sc-select">
                                    <option value="all" <?= $material === 'all' ? 'selected' : '' ?>>All Materials</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= h($category['CategoryID']) ?>" <?= (string) $material === (string) $category['CategoryID'] ? 'selected' : '' ?>>
                                            <?= h($category['CategoryName']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <br>

                            <div class="filter-group">
                                <label for="reportTypeSelect">
                                    <i class="fa-solid fa-file-invoice"></i> Summary Level
                                </label>
                                <select id="reportTypeSelect" name="report_type" class="sc-select">
                                    <option value="daily_summary" <?= $reportType === 'daily_summary' ? 'selected' : '' ?>>Daily/Weekly Summary</option>
                                    <option value="detailed_breakdown" <?= $reportType === 'detailed_breakdown' ? 'selected' : '' ?>>Detailed Category Breakdown</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-filter-apply">
                                <i class="fa-solid fa-arrows-rotate"></i> Update Analysis
                            </button>
                        </form>
                    </aside>

                    <section class="right-panel">
                        
                        <div class="chart-card">
                            <div class="chart-header">
                                <div class="chart-title">
                                    <i class="fa-solid fa-chart-column verifier-style-17"></i>
                                    Recycling Volume Trends (kg)
                                </div>
                                <div class="history-meta">
                                    Showing: <?= h(ucwords(str_replace('_', ' ', $dateRange))) ?> &bull;
                                    <?= $material === 'all' ? 'All Materials' : h($categories[array_search((string) $material, $categoryIds, true)]['CategoryName']) ?>
                                </div>
                            </div>

                            <div class="chart-container">
                                <canvas id="reportsChart"></canvas>
                            </div>

                            <button type="button" onclick="exportCurrentChart()" class="btn-filter-apply verifier-style-18">
                                <i class="fa-solid fa-print"></i> Print Report
                            </button>
                        </div>

                    </section>

                    <div class="history-card reports-history-wide">
                            <div class="history-title-bar">
                                <div class="history-title">
                                    <i class="fa-solid fa-clock-rotate-left verifier-style-14"></i> Recent Verified Activities
                                </div>
                            </div>
                            
                            <div class="history-list">
                                <?php if (empty($recentVerified)): ?>
                                    <p class="sc-notification-empty">No verified activities found.</p>
                                <?php endif; ?>
                                <?php foreach ($recentVerified as $item): ?>
                                    <div class="history-item">
                                        <div class="file-icon-box file-icon-csv">
                                            <i class="fa-solid fa-recycle"></i>
                                        </div>
                                        
                                        <div class="history-details">
                                            <span class="report-name">#<?= h($item['ActivityID']) ?> &mdash; <?= h($item['CategoryName']) ?></span>
                                            <span class="history-meta">
                                                <i class="fa-regular fa-user"></i> <?= h($item['Name']) ?> &bull;
                                                <?= h($item['Weight']) ?> kg &bull;
                                                <?= h($item['VerifiedDate'] ?? 'Not dated') ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                </main>
            </div>
        </div>

        <?php include '../includes/footer.php'; ?>

    </div>
</div>

<script>
    const ctx = document.getElementById('reportsChart').getContext('2d');
    
    const barGradient = ctx.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, '#52b788');
    barGradient.addColorStop(1, '#2d6a4f');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [
                {
                    type: 'line',
                    label: 'Trend Line',
                    data: <?= json_encode($chartData) ?>,
                    borderColor: '#1b4332',
                    borderWidth: 3,
                    fill: false,
                    tension: 0.3,
                    pointBackgroundColor: '#1b4332',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                },
                {
                    type: 'bar',
                    label: 'Volume (kg)',
                    data: <?= json_encode($chartData) ?>,
                    backgroundColor: barGradient,
                    borderRadius: 6,
                    barPercentage: 0.55
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { family: 'Inter', size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { family: 'Inter', weight: 'bold' },
                    bodyFont: { family: 'Inter' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        font: { family: 'Inter' },
                        color: '#64748b'
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Inter' },
                        color: '#64748b'
                    }
                }
            }
        }
    });

    function exportCurrentChart() {
        window.print();
    }
</script>

<script src="../js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>"></script>
<script src="../js/verifier.js?v=<?php echo filemtime(__DIR__ . '/../js/verifier.js'); ?>"></script>

</body>
</html>
