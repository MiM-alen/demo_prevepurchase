<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Maintenance System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

<div class="card shadow-lg" style="width: 400px;">
    <div class="card-body p-5">
        <h3 class="card-title text-center mb-4">System Login</h3>
        
<form action="login_process.php" method="POST" autocomplete="off"> 
    <div class="mb-3">
       <label class="form-label">Email Address</label>
       <input type="email" name="email" class="form-control" value="" autocomplete="off" required>
    </div>
    
    <div class="mb-3">
       <label class="form-label">Password</label>
       <input type="password" name="password" class="form-control" value="" autocomplete="new-password" required>
    </div>
    
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
    </div>
</form>
        
    </div>
</div>

<script>
function clearFormOnBack() {
    // Clear all form fields when the user navigates back to this page
    var forms = document.getElementsByTagName('form');
    for (var i = 0; i < forms.length; i++) {
        forms[i].reset();
    }
}

//the following code ensures that when the user navigates back to this page, the form is cleared and the page is reloaded to prevent cached data from being displayed.
window.addEventListener('pageshow', function(event) {
    clearFormOnBack();
    // Check if the page is loaded from cache (bfcache) or if the navigation type is 'back_forward' (type 2)
    if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
        window.location.reload();
    }
});

// the following code ensures that when the user navigates away from this page, the form is cleared
window.addEventListener('pagehide', clearFormOnBack);
</script>
</body>
</html>