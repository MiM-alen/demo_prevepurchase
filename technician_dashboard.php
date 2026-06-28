<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Technician') {
    header('Location: index.php');
    exit;
}
require 'db.php';

// 1. Approved የሆኑ የጥገና (Preventive Maintenance) ስራዎችን ብቻ ማምጣት
$stmt_maint = $pdo->query('SELECT r.*, u.username FROM Requests r JOIN Users u ON r.requested_by = u.user_id WHERE r.status = "Approved" AND r.request_type = "Preventive Maintenance"');
$maint_tasks = $stmt_maint->fetchAll();

// 2. Approved የሆኑ የግዢ (Purchase Request) ስራዎችን ብቻ ማምጣት
$stmt_purch = $pdo->query('SELECT r.*, u.username FROM Requests r JOIN Users u ON r.requested_by = u.user_id WHERE r.status = "Approved" AND r.request_type = "Purchase Request"');
$purch_tasks = $stmt_purch->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <span class="navbar-brand">Maintenance & Purchase System - Technician Portal</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-sm btn-danger">Logout</a></span>
    </div>
</nav>

<div class="container">
    
    <h4 class="text-dark mb-3">🛠️ Computer Maintenance Tasks</h4>
    <div class="row mb-5">
        <?php if (count($maint_tasks) == 0): ?>
            <div class="col-12"><div class="alert alert-secondary">No pending maintenance tasks.</div></div>
        <?php else: ?>
            <?php foreach ($maint_tasks as $task): ?>
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-warning">
                    <div class="card-body">
                        <h5 class="card-title text-warning"><?php echo $task['request_type']; ?></h5>
                        <p class="card-text"><strong>By:</strong> <?php echo $task['username']; ?> | <strong>Issue:</strong> <?php echo $task['description']; ?></p>
                        <form action="complete_task_process.php" method="POST">
                            <input type="hidden" name="request_id" value="<?php echo $task['request_id']; ?>">
                            <input type="hidden" name="task_kind" value="maintenance">
                            <div class="mb-2">
                                <input type="text" name="to_location" class="form-control form-control-sm" placeholder="Device Relocation (Optional)">
                            </div>
                            <div class="mb-2">
                                <textarea name="issue_fixed" class="form-control form-control-sm" rows="2" required placeholder="Issue Fixed Detail"></textarea>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="replaced_parts" class="form-control form-control-sm" placeholder="Replaced Parts (Optional)">
                            </div>
                            <button type="submit" class="btn btn-sm btn-warning w-100">Submit & Complete Maintenance</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <h4 class="text-dark mb-3">🛒 Approved Purchase Requests</h4>
    <div class="row">
        <?php if (count($purch_tasks) == 0): ?>
            <div class="col-12"><div class="alert alert-secondary">No pending purchase items to process.</div></div>
        <?php else: ?>
            <?php foreach ($purch_tasks as $task): ?>
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-success">
                    <div class="card-body">
                        <h5 class="card-title text-success">Item to be Purchased</h5>
                        <p class="card-text"><strong>Requested By:</strong> <?php echo $task['username']; ?></p>
                        <p class="card-text"><strong>Item & Spec Details:</strong> <?php echo $task['description']; ?></p>
                        <hr>
                        
                        <form action="complete_task_process.php" method="POST">
                            <input type="hidden" name="request_id" value="<?php echo $task['request_id']; ?>">
                            <input type="hidden" name="task_kind" value="purchase">
                            
                            <div class="mb-3">
                                <label class="form-label font-monospace" style="font-size: 13px;">Purchase & Implementation Note (ዕቃው መገዛቱን እና ስራ ላይ መዋሉን ማረጋገጫ)</label>
                                <textarea name="purchase_note" class="form-control form-control-sm" rows="2" required placeholder="e.g., Bought the item, and delivered/installed for the user."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-sm btn-success w-100">Confirm Purchase & Close Request</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

</body>
</html>