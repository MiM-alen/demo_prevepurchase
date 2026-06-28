<?php
session_start();
// አድሚን ወይም ማናጀር ብቻ እንዲያዩት መፍቀድ
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Super Admin' && $_SESSION['role'] !== 'Manager')) {
    header('Location: index.php');
    exit;
}
require 'db.php';

$filter = isset($_GET['filter_type']) ? $_GET['filter_type'] : 'all';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// 1. የ SQL መነሻ ኮድ (ከየቴብሉ መረጃዎችን ማገናኘት)
$sql = "SELECT r.request_id, r.request_type, r.status, r.created_at, 
               u1.username AS requester, 
               l.issue_fixed, l.replaced_parts
        FROM Requests r 
        LEFT JOIN Users u1 ON r.requested_by = u1.user_id
        LEFT JOIN Maintenance_Logs l ON r.request_id = l.request_id
        WHERE 1=1 "; // WHERE 1=1 ኮዱን በዳይናሚክ መንገድ ለመቀጠል ይረዳል

// 2. እንደተመረጠው የሪፖርት አይነት የ SQL ሁኔታዎችን መጨመር
if ($filter == 'daily') {
    $sql .= " AND DATE(r.created_at) = CURRENT_DATE()";
} elseif ($filter == 'weekly') {
    $sql .= " AND r.created_at >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
} elseif ($filter == 'monthly') {
    $sql .= " AND MONTH(r.created_at) = MONTH(CURRENT_DATE()) AND YEAR(r.created_at) = YEAR(CURRENT_DATE())";
} elseif ($filter == 'yearly') {
    $sql .= " AND YEAR(r.created_at) = YEAR(CURRENT_DATE())";
} elseif ($filter == 'custom' && !empty($start_date) && !empty($end_date)) {
    $sql .= " AND DATE(r.created_at) BETWEEN :start_date AND :end_date";
}

$sql .= " ORDER BY r.created_at DESC";

// 3. ኮዱን ማዘጋጀት እና ማስፈጸም
$stmt = $pdo->prepare($sql);

if ($filter == 'custom' && !empty($start_date) && !empty($end_date)) {
    $stmt->execute(['start_date' => $start_date, 'end_date' => $end_date]);
} else {
    $stmt->execute();
}

$report_data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-middle mb-4">
        <h4>📊 System Maintenance & Purchase Reports</h4>
        <a href="admin_dashboard.php" class="btn btn-sm btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="generate_report.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label font-monospace" style="font-size:13px;">Report Period</label>
                    <select name="filter_type" id="filter_type" class="form-select form-select-sm" onchange="toggleCustomDates()">
                        <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Time (የሁልጊዜም)</option>
                        <option value="daily" <?php echo $filter == 'daily' ? 'selected' : ''; ?>>Daily (የዛሬ ብቻ)</option>
                        <option value="weekly" <?php echo $filter == 'weekly' ? 'selected' : ''; ?>>Weekly (የዚህ ሳምንት)</option>
                        <option value="monthly" <?php echo $filter == 'monthly' ? 'selected' : ''; ?>>Monthly (የዚህ ወር)</option>
                        <option value="yearly" <?php echo $filter == 'yearly' ? 'selected' : ''; ?>>Yearly (የዚህ አመት)</option>
                        <option value="custom" <?php echo $filter == 'custom' ? 'selected' : ''; ?>>Date to Date (በቀን መካከል።)</option>
                    </select>
                </div>
                
                <div class="col-md-3 custom-date-fields" style="display: none;">
                    <label class="form-label font-monospace" style="font-size:13px;">Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-3 custom-date-fields" style="display: none;">
                    <label class="form-label font-monospace" style="font-size:13px;">End Date</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="<?php echo $end_date; ?>">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Generate Report</button>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-success w-100" onclick="window.print()">🖨️ Print Report</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3 text-secondary">Report Results (Total: <?php echo count($report_data); ?>)</h5>
            
            <?php if (count($report_data) == 0): ?>
                <div class="alert alert-warning">No data found for the selected period.</div>
            <?php else: ?>
                <table class="table table-sm table-striped table-bordered align-middle" style="font-size: 14px;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Requested By</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action Taken (By Tech)</th>
                            <th>Replaced Parts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report_data as $row): ?>
                        <tr>
                            <td>#<?php echo $row['request_id']; ?></td>
                            <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                            <td><?php echo $row['requester'] ?? 'Deleted User'; ?></td>
                            <td><?php echo $row['request_type']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] == 'Completed' ? 'success' : ($row['status'] == 'Waiting' ? 'warning' : 'danger'); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['issue_fixed'] ?? '-'; ?></td>
                            <td><?php echo $row['replaced_parts'] ?? '-'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// "Date to Date" ሲመረጥ ብቻ የቀን መሙያ ሳጥኖቹን የሚያሳይ ጃቫስክሪፕት
function toggleCustomDates() {
    var filterType = document.getElementById('filter_type').value;
    var customFields = document.querySelectorAll('.custom-date-fields');
    
    customFields.forEach(function(field) {
        if (filterType === 'custom') {
            field.style.display = 'block';
        } else {
            field.style.display = 'none';
        }
    });
}

// ገጹ ሲከፈት የቀድሞ ምርጫን አይቶ ሳጥኖቹን ለማሳየት
window.onload = toggleCustomDates;
</script>

</body>
</html>