<?php
session_start();
// ሱፐር አድሚን መሆኑን ማረጋገጥ
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Super Admin') {
    header('Location: index.php');
    exit;
}
require 'db.php';

// አዲስ ዩዘር የመፍጠሪያ ሎጂክ (እዚሁ ገጽ ላይ እንዲሰራ)
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare('INSERT INTO Users (username, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, $password, $role]);
        $message = "<div class='alert alert-success'>User Created Successfully!</div>";
    } catch (\PDOException $e) {
        if ($e->getCode() == 23000) {
            $message = "<div class='alert alert-danger'>Error: Email already exists!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}

// ዩዘር ለማጥፋት (Delete) ከተጫነ
// ዩዘር ለማጥፋት (Delete) ከተጫነ
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // አድሚኑ እራሱን እንዳያጠፋ መከላከል
    if ($delete_id != $_SESSION['user_id']) {
        try {
            $pdo->beginTransaction(); // ዳታቤዙን በTransaction ማሰር

            // 1. ይህ ዩዘር በ Requests ቴብል የጠየቃቸውን ወይም ያጸደቃቸውን ወደ NULL መቀየር
            $update_req1 = $pdo->prepare('UPDATE Requests SET requested_by = NULL WHERE requested_by = ?');
            $update_req1->execute([$delete_id]);

            $update_req2 = $pdo->prepare('UPDATE Requests SET approved_by = NULL WHERE approved_by = ?');
            $update_req2->execute([$delete_id]);

            // 2. ይህ ዩዘር በ Maintenance_Logs ቴብል የሰራቸውን የጥገና ታሪኮች ወደ NULL መቀየር
            $update_logs = $pdo->prepare('UPDATE Maintenance_Logs SET technician_id = NULL WHERE technician_id = ?');
            $update_logs->execute([$delete_id]);

            // 3. 🚀 ይህ ዩዘር በ Asset_Movements ቴብል ያዛወራቸውን ማሽኖች ታሪክ ወደ NULL መቀየር (አዲሱ ማስተካከያ)
            $update_move = $pdo->prepare('UPDATE Asset_Movements SET moved_by = NULL WHERE moved_by = ?');
            $update_move->execute([$delete_id]);

            // 4. አሁን ሁሉንም ግንኙነቶች ወደ NULL ስላደረግን ተጠቃሚውን በሰላም ማጥፋት ይቻላል
            $stmt = $pdo->prepare('DELETE FROM Users WHERE user_id = ?');
            $stmt->execute([$delete_id]);

            $pdo->commit(); // ሁሉንም ስራዎች በአንድ ላይ ማጽደቅ
            header('Location: admin_dashboard.php');
            exit;
        } catch (\PDOException $e) {
            $pdo->rollBack(); // ስህተት ካለ ወደ ኋላ ይመልሳል
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}

// ሁሉንም ተጠቃሚዎች ከዳታቤዝ ማምጣት
$stmt = $pdo->query('SELECT * FROM Users');
$all_users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">🛡️ Maintenance System - Super Admin</span>
        <span class="text-white">Welcome, <?php echo $_SESSION['username']; ?> | <a href="logout.php" class="btn btn-sm btn-danger">Logout</a></span>
        <span class="text-white">
             <a href="generate_report.php" class="btn btn-sm btn-info me-2">📊 View Reports</a> Welcome, <?php echo $_SESSION['username']; ?> | 
             <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </span>
    </div>
</nav>

<div class="container">
    <?php echo $message; ?>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Create New User</h5>
                    <form action="admin_dashboard.php" method="POST" autocomplete="off">
                        <input type="hidden" name="create_user" value="1">
                        <div class="mb-2">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="username" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm" required autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role / Position</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="Staff">Staff (ሰራተኛ)</option>
                                <option value="Manager">Manager (ኃላፊ)</option>
                                <option value="Technician">Technician (ቴክኒሻን)</option>
                                <option value="Super Admin">Super Admin (አድሚን)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100">Save User</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">System Users Management</h5>
                    <table class="table table-sm table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_users as $user): ?>
                            <tr>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user['role'] == 'Super Admin' ? 'danger' : ($user['role'] == 'Manager' ? 'primary' : ($user['role'] == 'Technician' ? 'success' : 'secondary')); ?>">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                        <a href="admin_dashboard.php?delete_id=<?php echo $user['user_id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 12px;">You (Active)</span>
                                    <?php endif; ?>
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