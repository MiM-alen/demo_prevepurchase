<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register New User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

<div class="card shadow" style="width: 450px;">
    <div class="card-body p-4">
        <h4 class="card-title text-center mb-4">Create New Account</h4>
        <form action="register_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">System Role</label>
                <select name="role" class="form-select" required>
                    <option value="Staff">Staff (ሰራተኛ)</option>
                    <option value="Manager">Manager (ሃላፊ)</option>
                    <option value="Technician">Technician (ቴክኒሻን)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Register User</button>
        </form>
    </div>
</div>

</body>
</html>