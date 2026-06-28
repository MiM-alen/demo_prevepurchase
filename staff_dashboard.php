<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// ሰራተኛ መሆኑን ማረጋገጥ (ካልሆነ ወደ login ይመለሳል)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Staff') {
    header('Location: index.php');
    exit;
}
require 'db.php';

// የዚህን ሰራተኛ ብቻ የድሮ ጥያቄዎች ከዳታቤዝ ማምጣት
$stmt = $pdo->prepare('SELECT r.*, a.asset_name FROM Requests r LEFT JOIN Assets a ON r.asset_id = a.asset_id WHERE r.requested_by = ?');
$stmt->execute([$_SESSION['user_id']]);
$my_requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Maintenance System - Staff Portal</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-sm btn-danger">Logout</a></span>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">New Request</h5>
                    <form action="submit_request.php" method="POST" onsubmit="return disableButton()">
    <div class="mb-3">
        <label class="form-label">Request Type</label>
        <select name="request_type" class="form-select" required>
            <option value="Preventive Maintenance">Preventive Maintenance</option>
            <option value="Purchase Request">Purchase Request</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Description / Issue</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Describe the issue or item needed..." required></textarea>
    </div>
    
    <button type="submit" id="submitBtn" class="btn btn-success w-100">Submit Request</button>
</form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">My Requests History</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_requests as $req): ?>
                            <tr>
                                <td><?php echo $req['request_type']; ?></td>
                                <td><?php echo $req['description']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $req['status'] == 'Waiting' ? 'warning text-dark' : ($req['status'] == 'Approved' ? 'success' : 'secondary'); ?>">
                                        <?php echo $req['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>