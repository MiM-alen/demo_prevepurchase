<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
// Check if the user is logged in and has the 'manager' role, if not redirect to login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header('Location: index.php');
    exit;
}
require 'db.php';

// Retrieve pending requests for the manager to review
$stmt = $pdo->query('SELECT r.*, u.username FROM Requests r JOIN Users u ON r.requested_by = u.user_id WHERE r.status = "Waiting"');
$pending_requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">Maintenance System - Manager Portal</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-sm btn-danger">Logout</a></span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Pending Requests (Waiting Approval)</h5>
            
            <?php if (count($pending_requests) == 0): ?>
                <div class="alert alert-info">No pending requests at the moment.</div>
            <?php else: ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Requested By</th>
                            <th>Request Type</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_requests as $req): ?>
                        <tr>
                            <td><?php echo $req['username']; ?></td>
                            <td><?php echo $req['request_type']; ?></td>
                            <td><?php echo $req['description']; ?></td>
                            <td>
                                <a href="approve_process.php?id=<?php echo $req['request_id']; ?>&action=Approve" class="btn btn-sm btn-success">Approve</a>
                                <a href="approve_process.php?id=<?php echo $req['request_id']; ?>&action=Reject" class="btn btn-sm btn-danger">Reject</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
        </div>
    </div>
</div>

</body>
</html>